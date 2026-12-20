<?php

namespace App\Jobs;

use App\Models\Lesson;
use App\Models\Transcript;
use App\Services\ApifyYoutubeTranscriptClient;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ScrapeYoutubeBatchJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Enough attempts to wait for long Apify runs.
     */
    public int $tries = 40;

    public int $timeout = 120;

    /**
     * @param  array<int, string>  $urls  YouTube URLs (prefer batches of 3)
     */
    public function __construct(
        public array $urls,
        public ?string $runId = null,
        public ?string $datasetId = null,
        public int $pollCount = 0,
    ) {}

    public function handle(): void
    {
        $this->urls = array_values(array_filter(array_map(function ($url) {
            return is_string($url) ? trim($url) : null;
        }, $this->urls)));

        if ($this->urls === []) {
            return;
        }

        $client = ApifyYoutubeTranscriptClient::make();

        if ($client->token() === '') {
            $this->markLessonsError('Apify token is missing (services.apify.token / APIFY_TOKEN).');

            return;
        }

        try {
            if (! $this->runId) {
                $run = $client->startBatch($this->urls);
                $runId = $run['id'] ?? null;
                $datasetId = $run['defaultDatasetId'] ?? null;

                if (! $runId || ! $datasetId) {
                    $this->markLessonsError('Failed to start Apify run or missing datasetId.');

                    return;
                }

                // Dispatch a new job with run IDs (do not use release(); released jobs keep old payload).
                self::dispatch($this->urls, $runId, $datasetId, $this->pollCount + 1)
                    ->delay(now()->addSeconds(15))
                    ->onQueue($this->queue ?? 'default');

                return;
            }

            if ($this->pollCount > 60) {
                $this->markLessonsError('Apify transcript polling timed out.');

                return;
            }

            $run = $client->getRun($this->runId);
            $status = (string) ($run['status'] ?? 'UNKNOWN');
            $datasetId = $this->datasetId ?: ($run['defaultDatasetId'] ?? null);

            if (in_array($status, ['READY', 'RUNNING'], true)) {
                self::dispatch($this->urls, $this->runId, $datasetId, $this->pollCount + 1)
                    ->delay(now()->addSeconds(15))
                    ->onQueue($this->queue ?? 'default');

                return;
            }

            if ($status !== 'SUCCEEDED') {
                $message = "Apify run did not succeed (status: {$status}).";
                $this->markLessonsError($message);
                Log::warning('Apify batch did not succeed', [
                    'run_id' => $this->runId,
                    'status' => $status,
                    'urls' => $this->urls,
                ]);

                return;
            }

            if (! $datasetId) {
                $this->markLessonsError('Apify run succeeded but datasetId is missing.');

                return;
            }

            $result = $client->getDatasetResult($datasetId, $this->urls);
        } catch (\Throwable $e) {
            Log::warning('Apify transcript batch failed', [
                'run_id' => $this->runId,
                'urls' => $this->urls,
                'error' => $e->getMessage(),
            ]);

            $this->markLessonsError('Apify transcript fetch failed: '.$e->getMessage());

            return;
        }

        $saved = 0;
        foreach ($result['with_transcript'] as $item) {
            $saved += $this->storeTranscriptItem($item) ? 1 : 0;
        }

        foreach (($result['without_transcript'] ?? []) as $item) {
            if (! is_array($item)) {
                continue;
            }

            $url = $item['videoUrl'] ?? $item['inputUrl'] ?? $item['url'] ?? $item['_matched_url'] ?? null;
            if (! is_string($url) || trim($url) === '') {
                continue;
            }

            $lesson = $this->findLessonByUrl($url);
            if (! $lesson || $lesson->has_transcript) {
                continue;
            }

            $error = $item['error'] ?? $item['errorMessage'] ?? null;
            $message = is_string($error) && trim($error) !== ''
                ? 'Apify: '.mb_substr(trim($error), 0, 1000)
                : 'Transcript not available from Apify for this video.';

            $lesson->update([
                'error_transcript' => $message,
            ]);
        }

        foreach (($result['missing_urls'] ?? []) as $url) {
            if (! is_string($url) || trim($url) === '') {
                continue;
            }

            $lesson = $this->findLessonByUrl($url);
            if (! $lesson || $lesson->has_transcript) {
                continue;
            }

            $lesson->update([
                'error_transcript' => 'Apify did not return a result for this video URL.',
            ]);
        }

        Log::info('Apify batch finished', [
            'run_id' => $this->runId,
            'dataset_id' => $this->datasetId,
            'saved' => $saved,
            'with_transcript_count' => count($result['with_transcript']),
            'without_transcript_count' => count($result['without_transcript']),
            'missing_urls' => $result['missing_urls'] ?? [],
        ]);
    }

    /**
     * @param  array<string, mixed>  $item
     */
    protected function storeTranscriptItem(array $item): bool
    {
        $url = $item['videoUrl'] ?? $item['inputUrl'] ?? $item['url'] ?? null;
        if (! is_string($url) || trim($url) === '') {
            return false;
        }

        $lesson = $this->findLessonByUrl($url);
        if (! $lesson) {
            return false;
        }

        $segments = $item['_normalized_transcript'] ?? [];
        if (! is_array($segments) || $segments === []) {
            $lesson->update([
                'error_transcript' => 'Apify returned an empty transcript.',
            ]);

            return false;
        }

        // Compressed JSON: [{"s":seconds,"e":seconds,"t":"..."}, ...]
        $content = array_values(array_map(function ($row) {
            return [
                's' => round((float) ($row['s'] ?? 0), 3),
                'e' => round((float) ($row['e'] ?? 0), 3),
                't' => trim((string) ($row['t'] ?? '')),
            ];
        }, $segments));

        $content = array_values(array_filter($content, fn ($row) => $row['t'] !== ''));

        if ($content === []) {
            $lesson->update([
                'error_transcript' => 'Apify returned an empty transcript.',
            ]);

            return false;
        }

        Transcript::updateOrCreate(
            ['lesson_id' => $lesson->id],
            [
                // Stored as JSON by Eloquent array cast (compressed keys: s/e/t).
                'content' => $content,
                'lang' => $this->detectLang($item),
            ]
        );

        // Keep legacy body in sync for existing frontend code.
        $lesson->update([
            'body' => $this->toBodyLines($content),
            'has_transcript' => true,
            'error_transcript' => null,
        ]);

        return true;
    }

    /**
     * @param  array<int, array{s: float, e: float, t: string}>  $content
     * @return array<int, array{index: int, start: string, end: string, text: string}>
     */
    protected function toBodyLines(array $content): array
    {
        $lines = [];
        foreach (array_values($content) as $i => $row) {
            $lines[] = [
                'index' => $i + 1,
                'start' => $this->formatTime((float) ($row['s'] ?? 0)),
                'end' => $this->formatTime((float) ($row['e'] ?? 0)),
                'text' => (string) ($row['t'] ?? ''),
            ];
        }

        return $lines;
    }

    protected function formatTime(float $seconds): string
    {
        $seconds = max(0.0, $seconds);
        $hours = (int) floor($seconds / 3600);
        $minutes = (int) floor(($seconds % 3600) / 60);
        $secs = $seconds - ($hours * 3600) - ($minutes * 60);

        if ($hours > 0) {
            return sprintf('%d:%02d:%06.3f', $hours, $minutes, $secs);
        }

        return sprintf('%02d:%06.3f', $minutes, $secs);
    }

    /**
     * @param  array<string, mixed>  $item
     */
    protected function detectLang(array $item): string
    {
        $lang = $item['languageCode'] ?? $item['language'] ?? $item['lang'] ?? $item['transcriptLanguage'] ?? 'en';

        return is_string($lang) && $lang !== '' ? substr($lang, 0, 10) : 'en';
    }

    protected function markLessonsError(string $message): void
    {
        foreach ($this->urls as $url) {
            $lesson = $this->findLessonByUrl($url);
            if (! $lesson || $lesson->has_transcript) {
                continue;
            }

            $lesson->update(['error_transcript' => $message]);
        }
    }

    protected function findLessonByUrl(string $url): ?Lesson
    {
        $url = trim($url);
        if ($url === '') {
            return null;
        }

        $lesson = Lesson::query()->where('youtube_url', $url)->first();
        if ($lesson) {
            return $lesson;
        }

        // Try matching by video ID (handles URL variants).
        if (preg_match('/(?:v=|youtu\.be\/|embed\/|shorts\/)([a-zA-Z0-9_-]{11})/', $url, $m)) {
            $id = $m[1];

            return Lesson::query()
                ->where('youtube_url', 'like', "%{$id}%")
                ->first();
        }

        return null;
    }
}

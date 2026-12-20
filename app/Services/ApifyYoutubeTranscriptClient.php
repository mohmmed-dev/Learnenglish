<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class ApifyYoutubeTranscriptClient
{
    private string $baseUrl = 'https://api.apify.com/v2';

    public function __construct(
        private readonly string $token,
        private readonly string $actorId = 'vKlQCAJRI72MdyK1u',
    ) {}

    public static function make(): self
    {
        return new self(
            token: (string) config('services.apify.token', env('APIFY_TOKEN', '')),
            actorId: (string) config('services.apify.youtube_actor_id', env('APIFY_YOUTUBE_ACTOR_ID', 'vKlQCAJRI72MdyK1u')),
        );
    }

    public function token(): string
    {
        return $this->token;
    }

    /**
     * 1) Start a batch run (preferably 3 URLs).
     */
    public function startBatch(array $urls): array
    {
        $payload = [
            'urls' => array_map(fn(string $url) => ['url' => $url], array_values($urls)),
            'searchKeywords' => [],
            'scrapeShorts' => false,
            'outputFormat' => 'json',
        ];

        return $this->client()
            ->post("/actors/{$this->actorId}/runs", $payload)
            ->throw()
            ->json('data', []);
    }

    /**
     * 2) Check run status.
     */
    public function getRun(string $runId): array
    {
        return $this->client()
            ->get("/actor-runs/{$runId}")
            ->throw()
            ->json('data', []);
    }

    /**
     * 3) Fetch dataset results and classify them.
     *
     * @param  array<int, string>  $requestedUrls
     * @return array{with_transcript: array<int, array<string,mixed>>, without_transcript: array<int, array<string,mixed>>, missing_urls: array<int, string>}
     */
    public function getDatasetResult(string $datasetId, array $requestedUrls = []): array
    {
        $items = $this->client()
            ->get("/datasets/{$datasetId}/items", ['clean' => 'true'])
            ->throw()
            ->json();

        $items = is_array($items) ? $items : [];

        $withTranscript = [];
        $withoutTranscript = [];
        $returnedUrls = [];

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $url = $item['videoUrl'] ?? $item['inputUrl'] ?? $item['url'] ?? null;
            if (is_string($url) && $url !== '') {
                $returnedUrls[] = $url;
            }

            $transcript = $this->extractTranscriptItems($item);
            if ($transcript !== []) {
                $item['_normalized_transcript'] = $transcript;
                $item['_matched_url'] = $url;
                $withTranscript[] = $item;
            } else {
                $item['_matched_url'] = $url;
                $withoutTranscript[] = $item;
            }
        }

        $missingUrls = array_values(array_diff($requestedUrls, $returnedUrls));

        return [
            'with_transcript' => $withTranscript,
            'without_transcript' => $withoutTranscript,
            'missing_urls' => $missingUrls,
        ];
    }

    /**
     * Normalize transcript items from Apify payload.
     *
     * @param  array<string, mixed>  $item
     * @return array<int, array{s: float, e: float, t: string}>
     */
    public function extractTranscriptItems(array $item): array
    {
        $raw = $item['transcript'] ?? $item['subtitles'] ?? $item['captions'] ?? null;

        // Some actors return transcript as JSON string.
        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            $raw = is_array($decoded) ? $decoded : null;
        }

        if (! is_array($raw)) {
            return [];
        }

        $normalized = [];

        foreach (array_values($raw) as $row) {
            if (is_string($row)) {
                $row = ['text' => $row];
            }

            if (! is_array($row)) {
                continue;
            }

            $text = trim((string) ($row['text'] ?? $row['content'] ?? $row['t'] ?? ''));
            if ($text === '') {
                continue;
            }

            $start = $this->toSeconds($row['start'] ?? $row['startMs'] ?? $row['offset'] ?? $row['s'] ?? $row['from'] ?? 0);
            $duration = $this->toSeconds($row['dur'] ?? $row['duration'] ?? $row['durationMs'] ?? $row['d'] ?? 0);
            $end = $this->toSeconds($row['end'] ?? $row['endMs'] ?? $row['to'] ?? $row['e'] ?? 0);

            // If start/duration were given in milliseconds via *Ms keys, convert.
            if (isset($row['startMs']) && ! isset($row['start'])) {
                $start = ((float) $row['startMs']) / 1000;
            }
            if (isset($row['durationMs']) && ! isset($row['dur']) && ! isset($row['duration'])) {
                $duration = ((float) $row['durationMs']) / 1000;
            }
            if (isset($row['endMs']) && ! isset($row['end'])) {
                $end = ((float) $row['endMs']) / 1000;
            }

            if ($end <= 0.0 && $duration > 0.0) {
                $end = $start + $duration;
            }

            if ($end < $start) {
                $end = $start;
            }

            $normalized[] = [
                's' => round($start, 3),
                'e' => round($end, 3),
                't' => $text,
            ];
        }

        return $normalized;
    }

    private function toSeconds(mixed $value): float
    {
        if (is_int($value) || is_float($value)) {
            return max(0.0, (float) $value);
        }

        if (! is_string($value)) {
            return 0.0;
        }

        $value = trim($value);
        if ($value === '') {
            return 0.0;
        }

        // "HH:MM:SS.mmm" or "MM:SS.mmm"
        if (str_contains($value, ':')) {
            $parts = array_map('floatval', explode(':', $value));
            $count = count($parts);
            if ($count === 3) {
                return max(0.0, ($parts[0] * 3600) + ($parts[1] * 60) + $parts[2]);
            }
            if ($count === 2) {
                return max(0.0, ($parts[0] * 60) + $parts[1]);
            }
        }

        return max(0.0, (float) $value);
    }

    private function client(): PendingRequest
    {
        return Http::baseUrl($this->baseUrl)
            ->withToken($this->token)
            ->acceptJson()
            ->asJson()
            ->timeout(90)
            ->retry(2, 1000);
    }
}

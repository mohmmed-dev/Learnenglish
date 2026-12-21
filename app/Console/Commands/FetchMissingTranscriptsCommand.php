<?php

namespace App\Console\Commands;

use App\Jobs\ScrapeYoutubeBatchJob;
use App\Models\Lesson;
use Illuminate\Console\Command;

class FetchMissingTranscriptsCommand extends Command
{
    protected $signature = 'transcripts:fetch-missing
        {--playlist_id= : Only lessons from this playlist}
        {--limit=0 : Max lessons to dispatch (0 = no limit)}
        {--batch=3 : URLs per Apify batch}
        {--delay=5 : Seconds delay between batches}
        {--retry-errors : Include lessons that already have error_transcript}
        {--dry-run : Show what would be dispatched without dispatching jobs}';

    protected $description = 'Dispatch Apify transcript jobs for lessons missing transcripts';

    public function handle(): int
    {
        $playlistId = $this->option('playlist_id') ? (int) $this->option('playlist_id') : null;
        $limit = max(0, (int) $this->option('limit'));
        $batchSize = max(1, (int) $this->option('batch'));
        $delaySeconds = max(0, (int) $this->option('delay'));
        $retryErrors = (bool) $this->option('retry-errors');
        $dryRun = (bool) $this->option('dry-run');

        $query = Lesson::query()
            ->where('is_public', true)
            ->where('has_transcript', false)
            ->whereNotNull('youtube_url')
            ->where('youtube_url', '!=', '');

        if ($playlistId) {
            $query->where('playlist_id', $playlistId);
        }

        if (! $retryErrors) {
            $query->where(function ($q): void {
                $q->whereNull('error_transcript')
                    ->orWhere('error_transcript', '');
            });
        }

        $query->orderBy('playlist_id')->orderBy('order')->orderBy('id');

        if ($limit > 0) {
            $query->limit($limit);
        }

        $lessons = $query->get(['id', 'youtube_url']);

        if ($lessons->isEmpty()) {
            $this->info('No lessons need transcript fetching.');

            return self::SUCCESS;
        }

        $urls = $lessons->pluck('youtube_url')
            ->filter(fn ($url) => is_string($url) && trim($url) !== '')
            ->unique()
            ->values()
            ->all();

        $batches = array_chunk($urls, $batchSize);

        if (! $dryRun && $retryErrors) {
            // Clear stale errors in one query (much faster than per-batch updates).
            Lesson::query()
                ->whereIn('id', $lessons->pluck('id')->all())
                ->where('has_transcript', false)
                ->update(['error_transcript' => null]);
        }

        $dispatched = 0;
        foreach ($batches as $index => $batchUrls) {
            if ($dryRun) {
                $this->line('[dry-run] Transcript batch #'.($index + 1).' ('.count($batchUrls).' URLs)');
            } else {
                $job = ScrapeYoutubeBatchJob::dispatch($batchUrls);
                if ($delaySeconds > 0) {
                    $job->delay(now()->addSeconds($index * $delaySeconds));
                }
            }

            $dispatched++;

            if ($dispatched % 100 === 0) {
                $this->line("Dispatched {$dispatched}/".count($batches).' batches...');
            }
        }

        $this->info("Done. Lessons matched: {$lessons->count()}, URL batches: ".count($batches).", dispatched: {$dispatched}.");

        return self::SUCCESS;
    }
}

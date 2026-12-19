<?php

namespace App\Console\Commands;

use App\Jobs\GenerateYoutubePlaylistContentJob;
use App\Jobs\TranslateContentJob;
use App\Models\Lesson;
use App\Models\Playlist;
use Illuminate\Console\Command;

class ReviewContentAiStatusCommand extends Command
{
    /**
     * Reviews all playlists and lessons: if AI work or translation is missing (false),
     * dispatches the needed jobs.
     */
    protected $signature = 'content:review-ai {--playlist_id= : Review only one playlist} {--dry-run : Show what would be dispatched without dispatching jobs}';

    protected $description = 'Review playlists/lessons AI + translation flags and dispatch missing jobs';

    public function handle(): int
    {
        $playlistId = $this->option('playlist_id') ? (int) $this->option('playlist_id') : null;
        $dryRun = (bool) $this->option('dry-run');

        $query = Playlist::query()->with('lessons');
        if ($playlistId) {
            $query->whereKey($playlistId);
        }

        $aiDispatched = 0;
        $translationDispatched = 0;
        $skipped = 0;

        $query->orderBy('id')->chunkById(50, function ($playlists) use (&$aiDispatched, &$translationDispatched, &$skipped, $dryRun): void {
            foreach ($playlists as $playlist) {
                $lessons = $playlist->lessons;

                // Playlist description AI: only when playlist is_ai_work is false.
                $playlistDescAiNeeded = ! $playlist->is_ai_work || trim((string) $playlist->description) === '';

                // Lesson AI: only lessons that are not AI-processed yet.
                $lessonsNeedingAi = $lessons->filter(fn (Lesson $lesson) => ! $lesson->is_ai_work || trim((string) $lesson->description) === '');
                $aiNeeded = $playlistDescAiNeeded || $lessonsNeedingAi->isNotEmpty();

                // Translation: playlist or any lesson missing translations / flag.
                $playlistNeedsTranslation = ! $playlist->is_transliterate || $this->needsTranslation($playlist);
                $lessonsNeedTranslation = $lessons->contains(fn (Lesson $lesson) => ! $lesson->is_transliterate || $this->needsTranslation($lesson));
                $translationNeeded = $playlistNeedsTranslation || $lessonsNeedTranslation;

                if (! $aiNeeded && ! $translationNeeded) {
                    $skipped++;

                    continue;
                }

                if ($aiNeeded) {
                    // One job handles missing AI work (playlist desc only if needed, pending lessons only) + missing translations.
                    $this->line(($dryRun ? '[dry-run] ' : '')
                        ."AI job -> playlist #{$playlist->id} ({$playlist->name})"
                        .' [playlist_desc_ai='.($playlistDescAiNeeded ? 'yes' : 'no')
                        .", lessons_ai={$lessonsNeedingAi->count()}]"
                        .($translationNeeded ? ' + translation' : ''));

                    if (! $dryRun) {
                        GenerateYoutubePlaylistContentJob::dispatch(existingPlaylistId: $playlist->id);
                    }
                    $aiDispatched++;

                    continue;
                }

                // Playlist/lessons AI already done; only translation is missing.
                $this->line(($dryRun ? '[dry-run] ' : '')."Translate job -> playlist #{$playlist->id} ({$playlist->name})");
                if (! $dryRun) {
                    TranslateContentJob::dispatch(['ar', 'es', 'pt'], $playlist->id);
                }
                $translationDispatched++;
            }
        });

        $this->info("Done. AI jobs: {$aiDispatched}, translation-only jobs: {$translationDispatched}, already complete: {$skipped}.");

        return self::SUCCESS;
    }

    protected function needsTranslation(Playlist|Lesson $model): bool
    {
        $title = $model instanceof Playlist ? $model->name : $model->title;
        $titleTranslations = $model->title_translations ?? [];
        $descTranslations = $model->description_translations ?? [];

        foreach (['ar', 'es', 'pt'] as $locale) {
            if ($title && empty($titleTranslations[$locale])) {
                return true;
            }

            if (! empty($model->description) && empty($descTranslations[$locale])) {
                return true;
            }
        }

        return false;
    }
}

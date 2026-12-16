<?php

namespace App\Jobs;

use App\Models\Lesson;
use App\Models\Playlist;
use App\Services\TranslationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class TranslateContentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 3600;

    /**
     * @param  array<int, string>  $locales
     */
    public function __construct(
        public array $locales = ['ar', 'es', 'pt'],
    ) {}

    public function handle(TranslationService $translator): void
    {
        $this->translatePlaylists($translator);
        $this->translateLessons($translator);
    }

    protected function translatePlaylists(TranslationService $translator): void
    {
        Playlist::query()->chunkById(50, function ($playlists) use ($translator) {
            foreach ($playlists as $playlist) {
                $titleTranslations = $playlist->title_translations ?? [];
                $descTranslations = $playlist->description_translations ?? [];

                foreach ($this->locales as $locale) {
                    if (empty($titleTranslations[$locale]) && ! empty($playlist->name)) {
                        $titleTranslations[$locale] = $translator->translate($playlist->name, $locale, 'en');
                    }

                    if (empty($descTranslations[$locale]) && ! empty($playlist->description)) {
                        // Note: TranslationService truncates to 500 chars; long SEO descriptions may need chunking.
                        $descTranslations[$locale] = $translator->translate($playlist->description, $locale, 'en');
                    }
                }

                $playlist->update([
                    'title_translations' => $titleTranslations,
                    'description_translations' => $descTranslations,
                ]);
            }
        });
    }

    protected function translateLessons(TranslationService $translator): void
    {
        Lesson::query()->chunkById(50, function ($lessons) use ($translator) {
            foreach ($lessons as $lesson) {
                $titleTranslations = $lesson->title_translations ?? [];
                $descTranslations = $lesson->description_translations ?? [];

                foreach ($this->locales as $locale) {
                    if (empty($titleTranslations[$locale]) && ! empty($lesson->title)) {
                        $titleTranslations[$locale] = $translator->translate($lesson->title, $locale, 'en');
                    }

                    if (empty($descTranslations[$locale]) && ! empty($lesson->description)) {
                        $descTranslations[$locale] = $translator->translate($lesson->description, $locale, 'en');
                    }
                }

                $lesson->update([
                    'title_translations' => $titleTranslations,
                    'description_translations' => $descTranslations,
                ]);
            }
        });
    }
}

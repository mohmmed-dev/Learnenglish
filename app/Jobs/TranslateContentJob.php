<?php

namespace App\Jobs;

use App\Models\Lesson;
use App\Models\Playlist;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

use function Laravel\Ai\agent;

class TranslateContentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 3600;

    // Use DeepSeek for translations.
    protected string $aiProvider = 'deepseek';

    protected string $aiModel = 'deepseek-chat';

    /**
     * @param  array<int, string>  $locales
     */
    public function __construct(
        public array $locales = ['ar', 'es', 'pt'],
        public ?int $playlistId = null,
    ) {}

    public function handle(): void
    {
        $this->translatePlaylists();
        $this->translateLessons();
    }

    protected function translatePlaylists(): void
    {
        $query = Playlist::query();
        if ($this->playlistId) {
            $query->whereKey($this->playlistId);
        }

        $query->where(function ($q): void {
            $q->where('is_transliterate', false)
                ->orWhereNull('title_translations')
                ->orWhereNull('description_translations');
        });

        $query->chunkById(20, function ($playlists): void {
            foreach ($playlists as $playlist) {
                $titleTranslations = $playlist->title_translations ?? [];
                $descTranslations = $playlist->description_translations ?? [];
                $changed = false;

                foreach ($this->locales as $locale) {
                    $localeName = $this->localeName($locale);

                    if (empty($titleTranslations[$locale]) && ! empty($playlist->name)) {
                        $translated = $this->translateText((string) $playlist->name, $localeName, 'title');
                        if ($translated !== null) {
                            $titleTranslations[$locale] = $translated;
                            $changed = true;
                        }
                    }

                    if (empty($descTranslations[$locale]) && ! empty($playlist->description)) {
                        $translated = $this->translateText((string) $playlist->description, $localeName, 'description');
                        if ($translated !== null) {
                            $descTranslations[$locale] = $translated;
                            $changed = true;
                        }
                    }
                }

                if ($changed) {
                    $playlist->update([
                        'title_translations' => $titleTranslations,
                        'description_translations' => $descTranslations,
                    ]);
                }

                if ($this->allTranslationsComplete($playlist)) {
                    $playlist->update(['is_transliterate' => true]);
                }
            }
        });
    }

    protected function translateLessons(): void
    {
        $query = Lesson::query();
        if ($this->playlistId) {
            $query->where('playlist_id', $this->playlistId);
        }

        // Skip lessons already marked as fully translated (saves token/API calls).
        $query->where(function ($q): void {
            $q->where('is_transliterate', false)
                ->orWhereNull('title_translations')
                ->orWhereNull('description_translations');
        });

        $query->chunkById(20, function ($lessons): void {
            foreach ($lessons as $lesson) {
                $titleTranslations = $lesson->title_translations ?? [];
                $descTranslations = $lesson->description_translations ?? [];
                $changed = false;

                foreach ($this->locales as $locale) {
                    $localeName = $this->localeName($locale);

                    if (empty($titleTranslations[$locale]) && ! empty($lesson->title)) {
                        $translated = $this->translateText((string) $lesson->title, $localeName, 'title');
                        if ($translated !== null) {
                            $titleTranslations[$locale] = $translated;
                            $changed = true;
                        }
                    }

                    if (empty($descTranslations[$locale]) && ! empty($lesson->description)) {
                        $translated = $this->translateText((string) $lesson->description, $localeName, 'description');
                        if ($translated !== null) {
                            $descTranslations[$locale] = $translated;
                            $changed = true;
                        }
                    }
                }

                if ($changed) {
                    $lesson->update([
                        'title_translations' => $titleTranslations,
                        'description_translations' => $descTranslations,
                    ]);
                }

                if ($this->allTranslationsComplete($lesson)) {
                    $lesson->update(['is_transliterate' => true]);
                }
            }
        });
    }

    /**
     * Mark as translated only when every requested locale is present for all non-empty source fields.
     */
    protected function allTranslationsComplete(Playlist|Lesson $model): bool
    {
        $title = $model instanceof Playlist ? $model->name : $model->title;
        $titleTranslations = $model->title_translations ?? [];
        $descTranslations = $model->description_translations ?? [];

        foreach ($this->locales as $locale) {
            if (! empty($title) && empty($titleTranslations[$locale])) {
                return false;
            }

            if (! empty($model->description) && empty($descTranslations[$locale])) {
                return false;
            }
        }

        return true;
    }

    protected function translateText(string $text, string $targetLanguage, string $type): ?string
    {
        $text = trim($text);
        if ($text === '') {
            return null;
        }

        try {
            $prompt = "Translate the following {$type} to {$targetLanguage}.\n"
                ."Rules:\n"
                ."- Keep meaning natural and clear for language learners.\n"
                ."- Do not add explanations or quotes.\n"
                ."- Keep names/brands/YouTube channel names in English when appropriate.\n"
                ."- If the text contains HTML tags (<p>, <strong>, <ul>, <li>, etc.), preserve the HTML structure/tags exactly and translate only the visible text.\n"
                ."- Return only the translated text/HTML.\n\n"
                ."TEXT:\n{$text}";

            $response = agent('You are a professional translator. Return only the translation.')->prompt(
                $prompt,
                provider: $this->aiProvider,
                model: $this->aiModel,
            );

            $translated = trim((string) ($response->text ?? $response));

            return $translated !== '' ? $translated : null;
        } catch (\Throwable $e) {
            Log::warning('TranslateContentJob: translation failed', [
                'target' => $targetLanguage,
                'type' => $type,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    protected function localeName(string $locale): string
    {
        return match ($locale) {
            'ar' => 'Arabic',
            'es' => 'Spanish',
            'pt' => 'Portuguese',
            'en' => 'English',
            default => $locale,
        };
    }
}

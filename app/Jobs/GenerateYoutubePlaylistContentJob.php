<?php

namespace App\Jobs;

use App\Helpers\Slug;
use App\Models\Lesson;
use App\Models\Playlist;
use App\Models\Tag;
use App\Services\YouTubeService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

use function Laravel\Ai\agent;

class GenerateYoutubePlaylistContentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 1800;

    // Use DeepSeek for content generation.
    protected string $aiProvider = 'deepseek';

    protected string $aiModel = 'deepseek-chat';

    public function __construct(
        public ?string $youtubePlaylistUrl = null,
        public ?int $categoryId = null,
        public array $tagIds = [],
        public bool $isPublic = true,
        public ?int $existingPlaylistId = null,
        public bool $onlyMissing = true,
    ) {}

    public function handle(YouTubeService $youtube): void
    {
        if ($this->existingPlaylistId) {
            $playlist = Playlist::find($this->existingPlaylistId);

            if (! $playlist) {
                Log::warning('GenerateYoutubePlaylistContentJob: playlist not found', ['id' => $this->existingPlaylistId]);

                return;
            }

            $this->processExistingPlaylist($playlist);

            return;
        }

        if (! $this->youtubePlaylistUrl) {
            return;
        }

        $playlistData = $youtube->getPlaylistVideos($this->youtubePlaylistUrl);

        if (! $playlistData || empty($playlistData['items'])) {
            Log::warning('GenerateYoutubePlaylistContentJob: could not fetch playlist', [
                'url' => $this->youtubePlaylistUrl,
            ]);

            return;
        }

        $playlistTitle = $playlistData['title'] ?: 'Untitled Playlist';
        $playlistSlug = Slug::uniqueSlug($playlistTitle, 'playlists');
        $playlistChannelId = (string) ($playlistData['youtube_channel_id'] ?? '');

        // Create playlist (do not change title/slug from YouTube source intent)
        $playlist = Playlist::create([
            'category_id' => $this->categoryId,
            'name' => $playlistTitle,
            'slug' => $playlistSlug,
            'description' => $playlistData['description'] ?: '',
            'language' => 'en',
            'type' => 'video',
            'level' => null,
            'youtube_channel_id' => $playlistChannelId,
            'order' => 0,
            'time' => 0,
            'is_ai_work' => false,
            'is_transliterate' => false,
        ]);

        // Generate playlist-level AI description (400-600 words) from video titles
        $videoTitles = collect($playlistData['items'])->pluck('title')->filter()->values()->all();
        $aiPlaylistDescription = $this->generatePlaylistDescription($playlistTitle, $videoTitles);
        if ($aiPlaylistDescription) {
            $playlist->update([
                'description' => $aiPlaylistDescription,
                'description_translations' => [],
                'is_transliterate' => false,
            ]);
        }

        // Import lessons from playlist videos
        $firstChannelId = $playlistChannelId !== '' ? $playlistChannelId : null;
        $totalTime = 0;

        foreach (array_values($playlistData['items']) as $index => $item) {
            $youtubeUrl = $item['youtube_url'] ?? null;
            $title = trim((string) ($item['title'] ?? ''));

            if (! is_string($youtubeUrl) || $youtubeUrl === '' || $title === '') {
                continue;
            }

            // Skip videos longer than 50 minutes.
            if ((int) ($item['duration_seconds'] ?? 0) > 3000) {
                continue;
            }

            if (! $firstChannelId && ! empty($item['youtube_channel_id'])) {
                $firstChannelId = $item['youtube_channel_id'];
            }

            $lesson = Lesson::firstOrNew(['youtube_url' => $youtubeUrl]);
            $lesson->fill([
                'category_id' => $this->categoryId,
                'playlist_id' => $playlist->id,
                'title' => $title,
                'description' => (string) ($item['description'] ?? ''),
                'image_url' => $item['thumbnail'] ?? null,
                'youtube_url' => $youtubeUrl,
                'is_public' => $this->isPublic,
                'language' => 'en',
                'type' => 'video',
                'level' => $playlist->level,
                'youtube_channel_id' => (string) ($item['youtube_channel_id'] ?? ''),
                'order' => $index + 1,
                'time' => (int) ($item['duration_seconds'] ?? 0),
                'is_ai_work' => false,
                'is_transliterate' => false,
            ]);

            if (! $lesson->exists || ! $lesson->slug) {
                $lesson->slug = Slug::uniqueSlug($title, 'lessons');
            }

            if (! $lesson->exists) {
                $lesson->body = [];
            }

            $lesson->save();
            $totalTime += (int) ($item['duration_seconds'] ?? 0);

            if ($this->tagIds !== []) {
                $lesson->tags()->syncWithoutDetaching($this->tagIds);
            }
        }

        $playlist->update([
            'youtube_channel_id' => $firstChannelId ?: $playlist->youtube_channel_id,
            'time' => $totalTime,
        ]);

        // Improve only lessons that still need AI work and assign 5 shared tags.
        $pendingLessons = $playlist->lessons()->where('is_ai_work', false)->orderBy('order')->get();
        $this->enrichPlaylistLessons($playlist, $pendingLessons, $aiPlaylistDescription !== null);

        // Translate only missing locales/fields.
        (new TranslateContentJob(['ar', 'es', 'pt'], $playlist->id))->handle();
    }

    /**
     * Process an existing playlist with minimal token usage:
     * - generate playlist description only when is_ai_work is false
     * - generate lesson descriptions only for lessons where is_ai_work is false
     * - translate only missing locales/fields
     */
    protected function processExistingPlaylist(Playlist $playlist): void
    {
        $lessons = $playlist->lessons()->orderBy('order')->get();

        // 1) Playlist description: only when AI work is not done yet.
        $playlistDescriptionGenerated = false;
        if (! $playlist->is_ai_work) {
            $videoTitles = $lessons->pluck('title')->filter()->values()->take(80)->all();
            $aiPlaylistDescription = $this->generatePlaylistDescription($playlist->name, $videoTitles);
            if ($aiPlaylistDescription) {
                $playlist->update([
                    'description' => $aiPlaylistDescription,
                    // Description changed -> translations must be regenerated.
                    'description_translations' => [],
                    'is_transliterate' => false,
                ]);
                $playlistDescriptionGenerated = true;
            }
        }

        // 2) Lessons: only those that still need AI work (or missing description).
        $lessonsNeedingAi = $lessons->filter(function (Lesson $lesson): bool {
            if (! $this->onlyMissing) {
                return true;
            }

            return ! $lesson->is_ai_work || trim((string) $lesson->description) === '';
        })->values();

        $this->enrichPlaylistLessons($playlist, $lessonsNeedingAi, $playlistDescriptionGenerated);

        // 3) Translations: only missing locales/fields (TranslateContentJob skips existing values).
        $playlist->refresh();
        $needsTranslation = ! $playlist->is_transliterate || $this->modelNeedsTranslation($playlist);
        $lessonsNeedTranslation = $playlist->lessons()->get()->contains(function (Lesson $lesson): bool {
            return ! $lesson->is_transliterate || $this->modelNeedsTranslation($lesson);
        });

        if ($needsTranslation || $lessonsNeedTranslation) {
            (new TranslateContentJob(['ar', 'es', 'pt'], $playlist->id))->handle();
        }
    }

    protected function modelNeedsTranslation(Playlist|Lesson $model): bool
    {
        $title = $model instanceof Playlist ? $model->name : $model->title;
        $titleTranslations = $model->title_translations ?? [];
        $descTranslations = $model->description_translations ?? [];

        foreach (['ar', 'es', 'pt'] as $locale) {
            if (! empty($title) && empty($titleTranslations[$locale])) {
                return true;
            }
            if (! empty($model->description) && empty($descTranslations[$locale])) {
                return true;
            }
        }

        return false;
    }

    /**
     * Generate playlist description (400-600 words) from video titles using AI.
     */
    protected function generatePlaylistDescription(string $playlistTitle, array $videoTitles): ?string
    {
        try {
            $titlesList = implode("\n- ", array_slice(array_values($videoTitles), 0, 80));
            $prompt = "The playlist title is: \"{$playlistTitle}\". "
                . "The playlist contains lessons/videos with these titles:\n- {$titlesList}\n\n"
                . 'Write a detailed, helpful playlist description in English (300-600 words). '
                . "Requirements:\n"
                . "- Use clean HTML formatting only: <p>, <strong>, <ul>, <li> (no markdown, no code fences).\n"
                . "- Make it easy to read and safe to store/display directly in a website/database.\n"
                . "- Integrate common SEO keywords naturally (e.g. learn English, English listening, vocabulary, pronunciation, ESL lessons) without keyword stuffing.\n"
                . "- Use an attractive, motivating style for English learners.\n"
                . "- Do NOT include the title as a heading; start directly with the description.\n"
                . '- Return only the HTML description.';

            $response = agent('You are an SEO content writer for an English learning website.')->prompt(
                $prompt,
                provider: $this->aiProvider,
                model: $this->aiModel,
            );
            $text = (string) ($response->text ?? $response);

            return trim($text) !== '' ? trim($text) : null;
        } catch (\Throwable $e) {
            Log::warning('GenerateYoutubePlaylistContentJob: AI playlist description failed', [
                'playlist_title' => $playlistTitle,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Generate improved descriptions only for pending lessons and assign 5 shared tags.
     *
     * @param  Collection<int, Lesson>  $lessonsNeedingAi
     */
    protected function enrichPlaylistLessons(Playlist $playlist, $lessonsNeedingAi, bool $playlistDescriptionGenerated = false): void
    {
        $allLessons = $playlist->lessons()->with('tags:id')->orderBy('order')->get();

        if ($allLessons->isEmpty()) {
            $playlist->update(['is_ai_work' => true]);

            return;
        }

        // 1) Reuse existing playlist tags when possible (saves one AI call).
        $tagIds = $this->resolvePlaylistTagIds($playlist, $allLessons);

        $enrichedCount = 0;

        // 2) Generate descriptions only for lessons that still need AI work.
        foreach ($lessonsNeedingAi->chunk(5) as $chunk) {
            $payload = $chunk->map(fn(Lesson $l) => [
                'id' => $l->id,
                'title' => $l->title,
                'description' => (string) ($l->description ?? ''),
            ])->all();

            $descriptions = $this->generateLessonDescriptions($payload, count($chunk));

            foreach ($payload as $index => $item) {
                $lesson = Lesson::find($item['id']);
                if (! $lesson) {
                    continue;
                }

                $lessonChanged = false;

                $newDescription = $descriptions[$index] ?? null;
                if (
                    is_string($newDescription)
                    && trim($newDescription) !== ''
                    && trim($newDescription) !== trim((string) ($item['description'] ?? ''))
                ) {
                    $lesson->description = trim($newDescription);
                    // The English text changed -> old translations are stale.
                    $lesson->description_translations = [];
                    $lesson->is_transliterate = false;
                    $lessonChanged = true;
                    $enrichedCount++;
                }

                // Mark as AI-processed even if model returned same/fallback text,
                // so we don't keep retrying and burning tokens.
                if (! $lesson->is_ai_work) {
                    $lesson->is_ai_work = true;
                    $lessonChanged = true;
                }

                if ($tagIds !== []) {
                    $lesson->tags()->syncWithoutDetaching($tagIds);
                }

                if ($lessonChanged) {
                    $lesson->save();
                }
            }
        }

        // Ensure existing lessons get the shared tags too (no AI call).
        if ($tagIds !== []) {
            $allLessons->each(function (Lesson $lesson) use ($tagIds): void {
                $lesson->tags()->syncWithoutDetaching($tagIds);
            });
        }

        // Mark playlist AI as done when playlist description was generated or
        // there are no lessons left needing AI work.
        $remainingAi = $playlist->lessons()->where('is_ai_work', false)->exists();
        if ($playlistDescriptionGenerated || ! $remainingAi) {
            $playlist->update(['is_ai_work' => true]);
        }
    }

    /**
     * @param  Collection<int, Lesson>  $allLessons
     * @return array<int, int>
     */
    protected function resolvePlaylistTagIds(Playlist $playlist, $allLessons): array
    {
        $existingTagIds = $allLessons
            ->flatMap(fn(Lesson $lesson) => $lesson->tags->pluck('id'))
            ->filter()
            ->unique()
            ->take(5)
            ->values()
            ->all();

        if (count($existingTagIds) >= 5) {
            return $existingTagIds;
        }

        // Fall back to tags explicitly passed by admin/import.
        if ($this->tagIds !== []) {
            return collect($this->tagIds)->map(fn($id) => (int) $id)->filter()->unique()->values()->all();
        }

        $videoTitles = $allLessons->pluck('title')->filter()->values()->take(40)->all();
        $tagNames = $this->generatePlaylistTags($playlist->name, $videoTitles);

        $tagIds = [];
        foreach ($tagNames as $tagName) {
            $tagName = trim((string) $tagName);
            if ($tagName === '') {
                continue;
            }
            $tag = Tag::firstOrCreate(
                ['slug' => Str::slug($tagName)],
                ['name' => $tagName]
            );
            $tagIds[] = $tag->id;
        }

        return array_slice($tagIds, 0, 5);
    }

    /**
     * Ask AI for exactly 5 short lowercase tags for the playlist.
     *
     * @return array<int, string>
     */
    protected function generatePlaylistTags(string $playlistTitle, array $videoTitles): array
    {
        $titlesList = implode("\n- ", $videoTitles);
        $prompt = "Playlist title: \"{$playlistTitle}\".\nVideo titles:\n- {$titlesList}\n\n"
            . 'Suggest exactly 5 short, simple, lowercase tags (1-2 words each) that describe this playlist for an English learning website. '
            . 'Return STRICT JSON only: {"tags":["tag1","tag2","tag3","tag4","tag5"]}. No extra text.';

        $data = $this->askAiJson(
            'You are an SEO tagging assistant. Return only the requested JSON.',
            $prompt,
            ['tags' => []]
        );

        $tags = $data['tags'] ?? [];
        if (! is_array($tags)) {
            return [];
        }

        $tags = array_values(array_filter(array_map(
            fn($tag) => trim((string) $tag),
            $tags
        )));

        return array_slice($tags, 0, 5);
    }

    /**
     * Ask AI for improved 300 word descriptions for one batch of lessons.
     * Falls back to the original YouTube description when AI output is missing.
     *
     * @param  array<int, array{id: int, title: string, description: string}>  $payload
     * @return array<int, string>
     */
    protected function generateLessonDescriptions(array $payload, int $expectedCount): array
    {
        $lines = [];
        foreach ($payload as $i => $item) {
            $lines[] = ($i + 1) . ". Title: {$item['title']}\n   Original description: " . mb_substr($item['description'], 0, 600);
        }

        $prompt = 'Write an improved English lesson description (180-260 words) for each lesson below. '
            . 'Base it on the title + original description. '
            . "Rules: HTML only (<p>,<strong>,<ul>,<li>), no markdown/fences; SEO keywords naturally (learn English, vocabulary, listening, pronunciation, ESL); clear and motivating for learners. Do not invent facts.\n"
            . "Lessons:\n" . implode("\n\n", $lines) . "\n\n"
            . 'Return STRICT JSON only: {"descriptions":["<p>...</p>"]} with exactly ' . $expectedCount . ' HTML strings in same order.';

        $data = $this->askAiJson(
            'You are an expert English-learning content writer. Return only the requested JSON.',
            $prompt,
            ['descriptions' => []]
        );

        $descriptions = $data['descriptions'] ?? [];
        if (! is_array($descriptions)) {
            return [];
        }

        $result = [];
        foreach ($payload as $index => $item) {
            $value = $descriptions[$index] ?? ($item['description'] ?? '');
            $result[$index] = is_string($value) ? trim($value) : (string) ($item['description'] ?? '');
        }

        return $result;
    }

    /**
     * Call DeepSeek and robustly decode its JSON response (with up to 2 retries).
     *
     * @param  array<string, mixed>  $fallback
     * @return array<string, mixed>
     */
    protected function askAiJson(string $instructions, string $prompt, array $fallback): array
    {
        for ($attempt = 0; $attempt < 3; $attempt++) {
            try {
                $response = agent($instructions)->prompt(
                    $prompt . ($attempt > 0 ? "\n\nIMPORTANT: Your previous response was invalid. Return valid JSON only." : ''),
                    provider: $this->aiProvider,
                    model: $this->aiModel,
                );

                $text = trim((string) ($response->text ?? $response));
                $decoded = $this->decodeJsonResponse($text);
                if (is_array($decoded)) {
                    return $decoded;
                }
            } catch (\Throwable $e) {
                Log::warning('GenerateYoutubePlaylistContentJob: AI JSON request failed', [
                    'attempt' => $attempt + 1,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $fallback;
    }

    /**
     * Extract and decode JSON from a possibly fenced / noisy AI response.
     *
     * @return array<string, mixed>|null
     */
    protected function decodeJsonResponse(string $text): ?array
    {
        $text = trim($text);
        if (preg_match('/```(?:json)?\s*([\s\S]*?)```/i', $text, $m)) {
            $text = trim($m[1]);
        } elseif (preg_match('/(\{[\s\S]*\})/', $text, $m)) {
            $text = $m[1];
        }

        $data = json_decode($text, true);
        if (is_array($data)) {
            return $data;
        }

        // Last resort: capture balanced braces manually.
        $start = strpos($text, '{');
        $end = strrpos($text, '}');
        if ($start !== false && $end !== false && $end > $start) {
            $data = json_decode(substr($text, $start, $end - $start + 1), true);
            if (is_array($data)) {
                return $data;
            }
        }

        return null;
    }
}

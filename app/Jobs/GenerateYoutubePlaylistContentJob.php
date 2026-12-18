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
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

use function Laravel\Ai\agent;

class GenerateYoutubePlaylistContentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 600;

    // Use DeepSeek for content generation.
    protected string $aiProvider = 'deepseek';

    protected string $aiModel = 'deepseek-chat';

    public function __construct(
        public ?string $youtubePlaylistUrl = null,
        public ?int $categoryId = null,
        public array $tagIds = [],
        public bool $isPublic = true,
        public ?int $existingPlaylistId = null,
    ) {}

    public function handle(YouTubeService $youtube): void
    {
        if ($this->existingPlaylistId) {
            $playlist = Playlist::find($this->existingPlaylistId);

            if (! $playlist) {
                Log::warning('GenerateYoutubePlaylistContentJob: playlist not found', ['id' => $this->existingPlaylistId]);

                return;
            }

            $videoTitles = $playlist->lessons()->orderBy('order')->pluck('title')->filter()->values()->all();
            $aiPlaylistDescription = $this->generatePlaylistDescription($playlist->name, $videoTitles);
            if ($aiPlaylistDescription) {
                $playlist->update([
                    'description' => $aiPlaylistDescription,
                    'description_translations' => [],
                    'is_transliterate' => false,
                ]);
            }

            $this->enrichPlaylistLessons($playlist, $videoTitles, $aiPlaylistDescription !== null);

            TranslateContentJob::dispatch(['ar', 'es', 'pt'], $playlist->id);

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

        // Generate playlist-level AI description (500-700 words) from video titles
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

        // Improve all lesson descriptions and assign 5 shared tags to the whole playlist.
        $this->enrichPlaylistLessons($playlist, $videoTitles, $aiPlaylistDescription !== null);

        // Translate playlist and its lessons to AR/ES/PT using DeepSeek.
        TranslateContentJob::dispatch(['ar', 'es', 'pt'], $playlist->id);
    }

    /**
     * Generate playlist description (500-700 words) from video titles using AI.
     */
    protected function generatePlaylistDescription(string $playlistTitle, array $videoTitles): ?string
    {
        try {
            $titlesList = implode("\n- ", $videoTitles);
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
     * Generate one improved description per lesson and 5 shared tags for the entire playlist.
     */
    protected function enrichPlaylistLessons(Playlist $playlist, array $videoTitles, bool $playlistDescriptionGenerated = false): void
    {
        $lessons = $playlist->lessons()->orderBy('order')->get();

        if ($lessons->isEmpty()) {
            $playlist->update(['is_ai_work' => true]);

            return;
        }

        $enrichedCount = 0;

        // 1) Generate exactly 5 tags once for the whole playlist.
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

        // 2) Generate improved descriptions in batches of 5 from video title + original description.
        foreach ($lessons->chunk(5) as $chunk) {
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

                if ($tagIds !== []) {
                    $lesson->tags()->sync($tagIds);
                    $lessonChanged = true;
                }

                if ($lessonChanged) {
                    $lesson->is_ai_work = true;
                }

                $lesson->save();
            }
        }

        // Only mark the playlist as processed when AI actually changed something.
        if ($enrichedCount > 0 || $playlistDescriptionGenerated) {
            $playlist->update(['is_ai_work' => true]);
        }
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
     * Ask AI for improved 300-500 word descriptions for one batch of lessons.
     * Falls back to the original YouTube description when AI output is missing.
     *
     * @param  array<int, array{id: int, title: string, description: string}>  $payload
     * @return array<int, string>
     */
    protected function generateLessonDescriptions(array $payload, int $expectedCount): array
    {
        $lines = [];
        foreach ($payload as $i => $item) {
            $lines[] = ($i + 1) . ". Title: {$item['title']}\n   Original description: " . mb_substr($item['description'], 0, 1200);
        }

        $prompt = 'For each lesson below, write an improved English description of about 200-300 words. '
            . 'It must be based on the video title and its original description: explain what the learner will learn, '
            . 'make it clear, engaging, SEO-friendly and useful for English learners. Do NOT change the title. '
            . "Requirements for each description:\n"
            . "- Use clean HTML formatting only: <p>, <strong>, <ul>, <li> (no markdown, no code fences).\n"
            . "- Make it easy to read and safe to store/display directly in a website/database.\n"
            . "- Integrate common SEO keywords naturally (learn English, English lesson, vocabulary, listening practice, pronunciation, ESL) without keyword stuffing.\n"
            . "Lessons:\n" . implode("\n\n", $lines) . "\n\n"
            . 'Return STRICT JSON only: {"descriptions":["<p>...</p>","<p>...</p>"]} '
            . 'with exactly ' . $expectedCount . ' strings in the same order. Each description must be HTML.';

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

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
                $playlist->update(['description' => $aiPlaylistDescription]);
            }

            $this->enrichLessonsInBatches($playlist);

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

        // Create playlist (do not change title/slug from YouTube source intent)
        $playlist = Playlist::create([
            'category_id' => $this->categoryId,
            'name' => $playlistTitle,
            'slug' => $playlistSlug,
            'description' => $playlistData['description'] ?: '',
            'language' => 'en',
            'type' => 'video',
            'level' => null,
            'youtube_channel_id' => '',
            'order' => 0,
            'time' => 0,
        ]);

        // Generate playlist-level AI description (500-700 words) from video titles
        $videoTitles = collect($playlistData['items'])->pluck('title')->filter()->values()->all();
        $aiPlaylistDescription = $this->generatePlaylistDescription($playlistTitle, $videoTitles);
        if ($aiPlaylistDescription) {
            $playlist->update(['description' => $aiPlaylistDescription]);
        }

        // Import lessons from playlist videos
        $firstChannelId = null;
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

        // Batch lessons in groups of 5 to generate tags (and optionally improved descriptions)
        $this->enrichLessonsInBatches($playlist);
    }

    /**
     * Generate playlist description (500-700 words) from video titles using AI.
     */
    protected function generatePlaylistDescription(string $playlistTitle, array $videoTitles): ?string
    {
        try {
            $titlesList = implode("\n- ", $videoTitles);
            $prompt = "The playlist title is: \"{$playlistTitle}\". "
                ."The playlist contains lessons/videos with these titles:\n- {$titlesList}\n\n"
                .'Write a detailed, helpful playlist description in English (500-700 words). '
                .'Requirements: clear engaging English for learners, SEO-friendly, useful for readers. '
                .'Do NOT include the title as a heading; start directly with the description. '
                .'Return only the description text (no markdown code fences).';

            $response = agent('You are an SEO content writer for an English learning website.')->prompt($prompt);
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
     * Send lessons in batches of 5 to AI to get improved descriptions (300-500 words) and tags.
     */
    protected function enrichLessonsInBatches(Playlist $playlist): void
    {
        $lessons = $playlist->lessons()->orderBy('order')->get();

        $chunks = $lessons->chunk(5);

        foreach ($chunks as $chunk) {
            $payload = $chunk->map(fn (Lesson $l) => [
                'id' => $l->id,
                'title' => $l->title,
                'description' => (string) ($l->description ?? ''),
            ])->all();

            try {
                $lines = [];
                foreach ($payload as $i => $item) {
                    $lines[] = ($i + 1).". Title: {$item['title']}\n   Current description: ".mb_substr($item['description'], 0, 800);
                }
                $prompt = "For each of the following 5 lessons, write an improved lesson description in English of about 300-500 words (clear, helpful for learners, SEO-friendly). Also suggest 3-6 short tags (lowercase, simple words) for each lesson.\n\n"
                    ."Lessons:\n".implode("\n\n", $lines)."\n\n"
                    .'Return a JSON array only, no extra text. Each element must be: {"index": 1, "description": "...", "tags": ["tag1", "tag2"]}. Use the same order (index 1..N).';

                $response = agent('You are helping create English learning lesson content. Return strict JSON only.')->prompt($prompt);
                $text = trim((string) ($response->text ?? $response));
                if (preg_match('/\[[\s\S]*\]/', $text, $m)) {
                    $text = $m[0];
                }
                $data = json_decode($text, true);

                if (! is_array($data)) {
                    Log::warning('GenerateYoutubePlaylistContentJob: AI batch returned invalid JSON', ['playlist_id' => $playlist->id]);

                    continue;
                }

                foreach ($data as $entry) {
                    $idx = ((int) ($entry['index'] ?? 0)) - 1;
                    if ($idx < 0 || ! isset($payload[$idx])) {
                        continue;
                    }
                    $lesson = Lesson::find($payload[$idx]['id']);
                    if (! $lesson) {
                        continue;
                    }

                    if (! empty($entry['description']) && is_string($entry['description'])) {
                        $lesson->description = trim($entry['description']);
                        $lesson->save();
                    }

                    if (! empty($entry['tags']) && is_array($entry['tags'])) {
                        foreach ($entry['tags'] as $tagName) {
                            $tagName = trim((string) $tagName);
                            if ($tagName === '') {
                                continue;
                            }
                            $tag = Tag::firstOrCreate(
                                ['slug' => Str::slug($tagName)],
                                ['name' => $tagName]
                            );
                            $lesson->tags()->syncWithoutDetaching([$tag->id]);
                        }
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('GenerateYoutubePlaylistContentJob: AI batch enrichment failed', [
                    'playlist_id' => $playlist->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }
}

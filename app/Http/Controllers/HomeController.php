<?php

namespace App\Http\Controllers;

use App\Helpers\Seo;
use App\Models\Category;
use App\Models\Lesson;
use App\Models\Playlist;
use App\Models\Tag;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * CEFR levels shown as color-coded chips in the top filter bar.
     */
    private const CEFR_LEVELS = ['a1', 'a2', 'b1', 'b2', 'c1', 'c2'];

    public function __invoke(Request $request)
    {
        $channelUrl = 'https://www.youtube.com/@learn_english_audio';
        $selectedCategory = $request->get('category');
        $filterType = $request->get('type'); // 'audio', 'transcript'
        $selectedLevel = strtolower((string) $request->get('level'));
        $selectedLevel = in_array($selectedLevel, self::CEFR_LEVELS, true) ? $selectedLevel : null;

        // Categories for the top filter chips bar (only fields needed by UI).
        $categories = Category::query()
            ->select(['id', 'name', 'slug'])
            ->withCount(['lessons' => fn($q) => $q->where('is_public', true)])
            ->orderByDesc('lessons_count')
            ->get();

        // Match a CEFR level against tags like "a1", "a1-a2", "a2-b1-english", etc.
        // This lets existing multi-level tags work with the new A1-C2 color chips.
        $levelTagIds = [];
        if ($selectedLevel) {
            $levelTagIds = Tag::query()
                ->select(['id', 'slug'])
                ->get()
                ->filter(function ($tag) use ($selectedLevel) {
                    return (bool) preg_match('/(?:^|[^a-z0-9])' . preg_quote($selectedLevel, '/') . '(?:[^a-z0-9]|$)/i', $tag->slug);
                })
                ->pluck('id')
                ->all();
        }

        // Home lessons: 25 random items per request so every filter/search refreshes the feed.
        $lessonsQuery = Lesson::query()
            ->where('is_public', true)
            ->select([
                'id', 'category_id', 'playlist_id', 'title', 'slug',
                'image_url', 'youtube_url', 'audio_url', 'time', 'has_transcript',
                'title_translations',
            ])
            ->with(['category:id,name,slug', 'playlist:id,name,slug,title_translations', 'tags:id,name,slug'])
            ->withExists('transcript');

        if (!empty($selectedCategory)) {
            $lessonsQuery->whereHas('category', function ($q) use ($selectedCategory) {
                $q->where('slug', $selectedCategory);
            });
        }

        if ($selectedLevel) {
            // No matching tag exists yet -> show empty state instead of unfiltered results.
            if (empty($levelTagIds)) {
                $lessonsQuery->whereRaw('1 = 0');
            } else {
                $lessonsQuery->whereHas('tags', fn($q) => $q->whereIn('tags.id', $levelTagIds));
            }
        }

        if ($filterType === 'audio') {
            $lessonsQuery->whereNotNull('audio_url');
        } elseif ($filterType === 'transcript') {
            $lessonsQuery->where(function ($q) {
                $q->where('has_transcript', true)
                    ->orWhereHas('transcript');
            });
        }

        $lessons = $lessonsQuery->inRandomOrder()->take(25)->get();

        // Playlists: only 8 random items, with first lesson image used as cover.
        $playlistsQuery = Playlist::query()
            ->select(['id', 'category_id', 'name', 'slug', 'title_translations'])
            ->with([
                'category:id,name,slug',
                'lessons' => fn($q) => $q->where('is_public', true)
                    ->select(['lessons.id', 'lessons.playlist_id', 'lessons.image_url', 'lessons.youtube_url'])
                    ->orderBy('lessons.id')
                    ->limit(1),
            ])
            ->withCount(['lessons' => fn($q) => $q->where('is_public', true)])
            ->whereHas('lessons', fn($q) => $q->where('is_public', true));

        // Keep active filters consistent across both shelves.
        if (!empty($selectedCategory)) {
            $playlistsQuery->whereHas('category', fn($q) => $q->where('slug', $selectedCategory));
        }

        if ($selectedLevel) {
            if (empty($levelTagIds)) {
                $playlistsQuery->whereRaw('1 = 0');
            } else {
                $playlistsQuery->whereHas('lessons.tags', fn($q) => $q->whereIn('tags.id', $levelTagIds));
            }
        }

        $playlists = (clone $playlistsQuery)->inRandomOrder()->take(8)->get();

        // Fallback if no playlists with public lessons exist.
        if ($playlists->isEmpty() && empty($selectedCategory) && empty($selectedLevel)) {
            $playlists = Playlist::query()
                ->select(['id', 'category_id', 'name', 'slug', 'title_translations'])
                ->with(['category:id,name,slug'])
                ->withCount(['lessons' => fn($q) => $q->where('is_public', true)])
                ->latest('id')
                ->take(8)
                ->get();
        }

        // Featured spotlight lesson (first lesson)
        $featured = $lessons->first();

        // SEO Data
        $seoData = Seo::metaTags(
            title: __('LearnEnglish Audio | Real YouTube Lessons & Transcripts'),
            description: __('Browse and watch authentic YouTube English lessons with line-by-line audio transcripts and shadowing practice.'),
            type: 'website',
            image: $featured?->image_url ?: asset('logo.png'),
            extra: [
                'carousel' => $lessons->map(fn($l) => [
                    'name' => $l->title,
                    'url' => route('lessons.show', $l->slug),
                    'image' => $l->image_url,
                ])->toArray(),
            ]
        );

        return view('home', compact(
            'lessons',
            'playlists',
            'categories',
            'featured',
            'channelUrl',
            'selectedCategory',
            'filterType',
            'selectedLevel',
            'seoData'
        ));
    }
}

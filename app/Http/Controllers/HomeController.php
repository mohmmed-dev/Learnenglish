<?php

namespace App\Http\Controllers;

use App\Helpers\Seo;
use App\Models\Category;
use App\Models\Lesson;
use App\Models\Playlist;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke(Request $request)
    {
        $channelUrl = 'https://www.youtube.com/@learn_english_audio';
        $selectedCategory = $request->get('category');
        $filterType = $request->get('type'); // 'audio', 'transcript'

        // Categories for the top filter chips bar (only fields needed by UI).
        $categories = Category::query()
            ->select(['id', 'name', 'slug'])
            ->withCount(['lessons' => fn($q) => $q->where('is_public', true)])
            ->orderByDesc('lessons_count')
            ->get();

        // Home lessons: random selection for discovery (20 items), with only required columns.
        $lessonsQuery = Lesson::query()
            ->where('is_public', true)
            ->select([
                'id', 'category_id', 'playlist_id', 'title', 'slug',
                'image_url', 'youtube_url', 'audio_url', 'time', 'has_transcript',
                'title_translations',
            ])
            ->with(['category:id,name,slug', 'playlist:id,name,slug,title_translations'])
            ->withExists('transcript');

        if (!empty($selectedCategory)) {
            $lessonsQuery->whereHas('category', function ($q) use ($selectedCategory) {
                $q->where('slug', $selectedCategory);
            });
        }

        if ($filterType === 'audio') {
            $lessonsQuery->whereNotNull('audio_url');
        } elseif ($filterType === 'transcript') {
            $lessonsQuery->where(function ($q) {
                $q->where('has_transcript', true)
                    ->orWhereHas('transcript');
            });
        }

        // Random lessons for home feed (requested UX: fresh/discoverable content).
        $lessons = $lessonsQuery->inRandomOrder()->take(20)->get();

        // Playlists: 10 items. Eager-load first lesson image for playlist cover (requested).
        $playlists = Playlist::query()
            ->select(['id', 'category_id', 'name', 'slug', 'title_translations'])
            ->with([
                'category:id,name,slug',
                // First public lesson image used as playlist cover fallback/primary.
                'lessons' => fn($q) => $q->where('is_public', true)
                    ->select(['lessons.id', 'lessons.playlist_id', 'lessons.image_url', 'lessons.youtube_url'])
                    ->orderBy('lessons.id')
                    ->limit(1),
            ])
            ->withCount(['lessons' => fn($q) => $q->where('is_public', true)])
            ->whereHas('lessons', fn($q) => $q->where('is_public', true))
            ->inRandomOrder()
            ->take(10)
            ->get();

        // Fallback if no playlists with public lessons exist.
        if ($playlists->isEmpty()) {
            $playlists = Playlist::query()
                ->select(['id', 'category_id', 'name', 'slug', 'title_translations'])
                ->with(['category:id,name,slug'])
                ->withCount(['lessons' => fn($q) => $q->where('is_public', true)])
                ->latest('id')
                ->take(10)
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
            'seoData'
        ));
    }
}

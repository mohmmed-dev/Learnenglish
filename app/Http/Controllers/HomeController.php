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

        // Categories for the top YouTube-style chips bar
        $categories = Category::query()
            ->select(['id', 'name', 'slug'])
            ->withCount(['lessons' => fn($q) => $q->where('is_public', true)])
            ->orderByDesc('lessons_count')
            ->get();

        // Main Lessons query (select only required columns and eager-load relations)
        $lessonsQuery = Lesson::query()
            ->where('is_public', true)
            ->select([
                'id', 'category_id', 'playlist_id', 'title', 'slug', 'description',
                'image_url', 'youtube_url', 'audio_url', 'time', 'has_transcript',
                'title_translations', 'description_translations', 'created_at',
            ])
            ->with(['category:id,name,slug', 'playlist:id,name,slug,title_translations', 'tags:id,name,slug'])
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
                    ->orWhereNotNull('body')
                    ->orWhereHas('transcript');
            });
        }

        $lessons = $lessonsQuery->latest('id')->take(12)->get();

        // Curated playlists for the Playlists shelf
        $playlists = Playlist::query()
            ->select(['id', 'category_id', 'name', 'slug', 'description', 'title_translations', 'description_translations'])
            ->with('category:id,name,slug')
            ->withCount(['lessons' => fn($q) => $q->where('is_public', true)])
            ->whereHas('lessons', fn($q) => $q->where('is_public', true))
            ->latest('id')
            ->take(4)
            ->get();

        // If no playlists with lessons yet, take latest
        if ($playlists->isEmpty()) {
            $playlists = Playlist::query()
                ->select(['id', 'category_id', 'name', 'slug', 'description', 'title_translations', 'description_translations'])
                ->with('category:id,name,slug')
                ->withCount(['lessons' => fn($q) => $q->where('is_public', true)])
                ->latest('id')
                ->take(4)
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

<?php

namespace App\Http\Controllers;

use App\Helpers\Seo;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories.
     */
    public function index(Request $request)
    {
        $categories = Category::select(['id', 'name', 'slug', 'description'])
            ->withCount([
                'lessons' => fn($q) => $q->where('is_public', true),
                'playlists',
            ])
            ->orderByDesc('lessons_count')
            ->take(25)
            ->get();

        $title = __('English Categories & Topics | LearnEnglish Audio');
        $description = __('Explore organized English learning topics: Everyday Conversations, Pronunciation, Business English, Listening Practice, and Idioms.');

        $seoData = Seo::metaTags(
            title: $title,
            description: $description,
            type: 'category',
            extra: [
                'breadcrumbs' => [
                    ['name' => __('Home'), 'url' => route('home')],
                    ['name' => __('Categories'), 'url' => route('categories.index')],
                ],
            ]
        );

        return view('categories.index', compact('categories', 'seoData'));
    }

    /**
     * Display the specified category.
     */
    public function show(Request $request, ?string $locale = null, ?string $slug = null)
    {
        $slug = $request->route('slug') ?? $slug ?? $locale;

        $category = Category::where('slug', $slug)
            ->withCount([
                'lessons' => fn($q) => $q->where('is_public', true),
                'playlists',
            ])
            ->firstOrFail();

        // No pagination: 25 random lessons per request (consistent with other pages).
        $lessons = $category->lessons()
            ->where('is_public', true)
            ->select([
                'id', 'category_id', 'playlist_id', 'title', 'slug', 'description',
                'image_url', 'youtube_url', 'audio_url', 'time', 'has_transcript',
                'title_translations', 'description_translations',
            ])
            ->with(['playlist:id,name,slug,title_translations'])
            ->withExists('transcript')
            ->inRandomOrder()
            ->take(25)
            ->get();

        // Only 8 random playlists, using first lesson image as cover in UI.
        $playlists = $category->playlists()
            ->select(['id', 'category_id', 'name', 'slug', 'description', 'title_translations', 'description_translations'])
            ->with([
                'category:id,name,slug',
                'lessons' => fn($q) => $q->where('is_public', true)
                    ->select(['lessons.id', 'lessons.playlist_id', 'lessons.image_url', 'lessons.youtube_url'])
                    ->orderBy('lessons.id')
                    ->limit(1),
            ])
            ->withCount(['lessons' => fn($q) => $q->where('is_public', true)])
            ->inRandomOrder()
            ->take(8)
            ->get();

        $seoTitle = $category->name . ' - ' . __('Category') . ' | LearnEnglish Audio';
        $seoDesc = Str::limit(strip_tags($category->description), 160) ?: __('Browse lessons and playlists in the :name category.', ['name' => $category->name]);

        $seoData = Seo::metaTags(
            title: $seoTitle,
            description: $seoDesc,
            type: 'category',
            extra: [
                'breadcrumbs' => [
                    ['name' => __('Home'), 'url' => route('home')],
                    ['name' => __('Categories'), 'url' => route('categories.index')],
                    ['name' => $category->name, 'url' => route('categories.show', $category->slug)],
                ],
            ]
        );

        return view('categories.show', compact('category', 'lessons', 'playlists', 'seoData'));
    }
}

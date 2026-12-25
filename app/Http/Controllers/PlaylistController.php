<?php

namespace App\Http\Controllers;

use App\Helpers\Seo;
use App\Models\Category;
use App\Models\Playlist;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PlaylistController extends Controller
{
    /**
     * Display a listing of playlists.
     */
    public function index(Request $request)
    {
        $search = trim($request->get('q', ''));
        $categorySlug = $request->get('category');

        $query = Playlist::select(['id', 'category_id', 'name', 'slug', 'description', 'title_translations', 'description_translations'])
            ->with([
                'category:id,name,slug',
                // First lesson image is used as playlist cover in UI.
                'lessons' => fn ($q) => $q->where('is_public', true)
                    ->select(['lessons.id', 'lessons.playlist_id', 'lessons.image_url', 'lessons.youtube_url'])
                    ->orderBy('lessons.id')
                    ->limit(1),
            ])
            ->withCount(['lessons' => fn ($q) => $q->where('is_public', true)]);

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (! empty($categorySlug)) {
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        // No pagination: show a fresh random set of 25 playlists on every load/filter/search.
        $playlists = $query->inRandomOrder()->take(25)->get();

        $categories = Category::select(['id', 'name', 'slug'])
            ->withCount(['playlists', 'lessons' => fn ($q) => $q->where('is_public', true)])
            ->orderBy('name')
            ->get();

        $title = __('Curated English Playlists | LearnEnglish Audio');
        $description = __('Follow clear learning journeys with our curated English video playlists. Master conversations, pronunciation, and listening step-by-step.');

        $seoData = Seo::metaTags(
            title: $title,
            description: $description,
            type: 'playlist',
            extra: [
                'breadcrumbs' => [
                    ['name' => __('Home'), 'url' => route('home')],
                    ['name' => __('Playlists'), 'url' => route('playlists.index')],
                ],
            ]
        );

        return view('playlist.index', compact(
            'playlists',
            'categories',
            'search',
            'categorySlug',
            'seoData'
        ));
    }

    /**
     * Display the specified playlist.
     */
    public function show(Request $request, ?string $locale = null, ?string $slug = null)
    {
        $slug = $request->route('slug') ?? $slug ?? $locale;

        $playlist = Playlist::where('slug', $slug)
            ->select(['id', 'category_id', 'name', 'slug', 'description', 'title_translations', 'description_translations'])
            ->with('category:id,name,slug')
            ->withCount(['lessons' => fn ($q) => $q->where('is_public', true)])
            ->firstOrFail();

        $totalLessons = (int) $playlist->lessons_count;

        // Learner-chosen lesson range: "from" lesson X, show up to 50 lessons at once.
        $from = max(1, (int) $request->get('from', 1));
        if ($from > max(1, $totalLessons)) {
            $from = 1;
        }
        $limit = max(1, min(50, (int) $request->get('limit', 25)));
        $limit = $totalLessons > 0 ? min($limit, $totalLessons - $from + 1) : $limit;

        $playlist->setRelation(
            'lessons',
            $playlist->lessons()
                ->where('is_public', true)
                ->select([
                    'id', 'playlist_id', 'title', 'slug', 'description',
                    'image_url', 'youtube_url', 'audio_url', 'time', 'has_transcript',
                    'title_translations', 'description_translations', 'order',
                ])
                ->withExists('transcript')
                ->orderBy('order')
                ->orderBy('id')
                ->offset($from - 1)
                ->limit($limit)
                ->get()
        );

        $maxLimit = min(50, $totalLessons);

        $seoTitle = $playlist->localized_name.' - '.__('Playlist').' | LearnEnglish Audio';
        $seoDesc = Str::limit(strip_tags($playlist->localized_description), 160) ?: __('Watch and practice all lessons in the :name playlist.', ['name' => $playlist->localized_name]);

        $firstLessonImage = $playlist->lessons->first()?->image_url;

        $seoData = Seo::metaTags(
            title: $seoTitle,
            description: $seoDesc,
            type: 'playlist',
            image: $firstLessonImage ?: asset('logo.png'),
            extra: [
                'breadcrumbs' => [
                    ['name' => __('Home'), 'url' => route('home')],
                    ['name' => __('Playlists'), 'url' => route('playlists.index')],
                    ['name' => $playlist->localized_name, 'url' => route('playlists.show', $playlist->slug)],
                ],
                'carousel' => $playlist->lessons->map(fn ($l) => [
                    'name' => $l->localized_title,
                    'url' => route('lessons.show', $l->slug),
                    'image' => $l->image_url,
                ])->toArray(),
            ]
        );

        return view('playlist.show', compact('playlist', 'seoData', 'from', 'limit', 'totalLessons', 'maxLimit'));
    }
}

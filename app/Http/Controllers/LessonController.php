<?php

namespace App\Http\Controllers;

use App\Helpers\Seo;
use App\Models\Category;
use App\Services\TranscriptQuizGenerator;
use App\Models\Lesson;
use App\Models\Playlist;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LessonController extends Controller
{
    /**
     * Display a listing of lessons.
     */
    public function index(Request $request)
    {
        $search = trim($request->get('q', ''));
        $categorySlug = $request->get('category');
        $tagSlug = $request->get('tag');
        $playlistSlug = $request->get('playlist');

        $query = Lesson::where('is_public', true)
            ->select([
                'id', 'category_id', 'playlist_id', 'title', 'slug', 'description',
                'image_url', 'youtube_url', 'audio_url', 'time', 'has_transcript',
                'title_translations', 'description_translations', 'created_at',
            ])
            ->with(['category:id,name,slug', 'playlist:id,name,slug,title_translations', 'tags:id,name,slug'])
            ->withExists('transcript');

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (! empty($categorySlug)) {
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        if (! empty($tagSlug)) {
            $query->whereHas('tags', function ($q) use ($tagSlug) {
                $q->where('slug', $tagSlug);
            });
        }

        if (! empty($playlistSlug)) {
            $query->whereHas('playlist', function ($q) use ($playlistSlug) {
                $q->where('slug', $playlistSlug);
            });
        }

        // No pagination: show a fresh random set of 25 lessons on every load/filter/search.
        $lessons = $query->inRandomOrder()->take(25)->get();

        $categories = Category::select(['id', 'name', 'slug', 'description'])
            ->withCount(['lessons' => fn($q) => $q->where('is_public', true)])
            ->orderBy('name')
            ->get();

        $tags = Tag::select(['id', 'name', 'slug'])->withCount('lessons')->orderBy('name')->get();

        // SEO metadata
        $title = __('English Lessons & Videos | LearnEnglish Audio');
        $description = __('Browse our collection of real YouTube-powered English lessons. Listen, practice with audio transcripts, and improve your English step by step.');

        if (! empty($categorySlug)) {
            $cat = $categories->firstWhere('slug', $categorySlug);
            if ($cat) {
                $title = $cat->name . ' - ' . __('Lessons') . ' | LearnEnglish Audio';
                $description = $cat->description ?: $description;
            }
        }

        $seoData = Seo::metaTags(
            title: $title,
            description: $description,
            type: 'website',
            extra: [
                'breadcrumbs' => [
                    ['name' => __('Home'), 'url' => route('home')],
                    ['name' => __('Lessons'), 'url' => route('lessons.index')],
                ],
            ]
        );

        return view('lessons.index', compact(
            'lessons',
            'categories',
            'tags',
            'search',
            'categorySlug',
            'tagSlug',
            'playlistSlug',
            'seoData'
        ));
    }

    /**
     * Display the specified lesson.
     */
    public function show(Request $request, ?string $locale = null, ?string $slug = null)
    {
        $slug = $request->route('slug') ?? $slug ?? $locale;

        $lesson = Lesson::where('slug', $slug)
            ->where('is_public', true)
            ->with([
                'category:id,name,slug',
                'playlist:id,name,slug,title_translations',
                // Load playlist lessons for prev/next navigation and playlist queue.
                'playlist.lessons' => fn ($q) => $q->where('is_public', true)
                    ->select(['id', 'playlist_id', 'title', 'slug', 'title_translations', 'order', 'image_url'])
                    ->orderBy('order')
                    ->orderBy('id'),
                'tags:id,name,slug',
                'transcript:id,lesson_id,lang,content',
            ])
            ->firstOrFail();

        // Prev/next lesson navigation (playlist context first, then global fallback).
        $previousLesson = null;
        $nextLesson = null;
        if ($lesson->playlist && $lesson->playlist->lessons->isNotEmpty()) {
            $playlistLessons = $lesson->playlist->lessons->values();
            $currentIndex = $playlistLessons->search(fn ($item) => $item->id === $lesson->id);
            if ($currentIndex !== false) {
                $previousLesson = $currentIndex > 0 ? $playlistLessons[$currentIndex - 1] : null;
                $nextLesson = $currentIndex < ($playlistLessons->count() - 1) ? $playlistLessons[$currentIndex + 1] : null;
            }
        }

        // Extract YouTube video ID
        $youtubeId = null;
        if (! empty($lesson->youtube_url)) {
            if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $lesson->youtube_url, $matches)) {
                $youtubeId = $matches[1];
            }
        }

        // Related lessons
        $relatedQuery = Lesson::where('is_public', true)
            ->where('id', '!=', $lesson->id)
            ->select([
                'id', 'category_id', 'playlist_id', 'title', 'slug', 'description',
                'image_url', 'youtube_url', 'audio_url', 'time', 'has_transcript',
                'title_translations', 'description_translations', 'created_at',
            ])
            ->with(['category:id,name,slug', 'playlist:id,name,slug,title_translations', 'tags:id,name,slug'])
            ->withExists('transcript');

        if ($lesson->playlist_id) {
            $relatedLessons = (clone $relatedQuery)
                ->where('playlist_id', $lesson->playlist_id)
                ->latest()
                ->take(4)
                ->get();
        } elseif ($lesson->category_id) {
            $relatedLessons = (clone $relatedQuery)
                ->where('category_id', $lesson->category_id)
                ->latest()
                ->take(4)
                ->get();
        } else {
            $relatedLessons = $relatedQuery->latest()->take(4)->get();
        }

        // Fallback if playlist had no other lessons
        if ($relatedLessons->isEmpty()) {
            $relatedLessons = Lesson::where('is_public', true)
                ->where('id', '!=', $lesson->id)
                ->select([
                    'id', 'category_id', 'playlist_id', 'title', 'slug', 'description',
                    'image_url', 'youtube_url', 'audio_url', 'time', 'has_transcript',
                    'title_translations', 'description_translations', 'created_at',
                ])
                ->with(['category:id,name,slug', 'playlist:id,name,slug,title_translations', 'tags:id,name,slug'])
                ->withExists('transcript')
                ->latest()
                ->take(4)
                ->get();
        }

        // Transcript lines: prefer transcripts table (compressed JSON), fallback to legacy body.
        $transcriptLines = $lesson->transcriptLines();
        // Exact numeric timings + decoded clean text for transcript rendering and quiz generation.
        $transcriptSegments = TranscriptQuizGenerator::normalizeTranscript($transcriptLines);

        // Initial strict JSON quiz embedded in the page (random mode pool of up to 10 questions).
        $initialQuiz = TranscriptQuizGenerator::generate([
            'mode' => 'random',
            'target_items' => 10,
            'transcript' => $transcriptSegments,
            'allowed_types' => ['mcq', 'scramble', 'cloze'],
            'learner_level' => 'beginner',
        ]);
        $initialQuizJson = json_encode(
            $initialQuiz,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION | JSON_HEX_TAG | JSON_HEX_AMP
        ) ?: '{}';
        $quizUrl = route('lessons.quiz', $lesson->slug);

        // SEO metadata (localized with English fallback)
        $seoTitle = $lesson->localized_title . ' | LearnEnglish Audio';
        $seoDesc = Str::limit(strip_tags($lesson->localized_description), 160) ?: __('Watch and listen to this English lesson with real synchronized audio transcripts.');

        $breadcrumbs = [
            ['name' => __('Home'), 'url' => route('home')],
            ['name' => __('Lessons'), 'url' => route('lessons.index')],
        ];

        if ($lesson->category) {
            $breadcrumbs[] = [
                'name' => $lesson->category->name,
                'url' => route('categories.show', $lesson->category->slug),
            ];
        }

        $breadcrumbs[] = [
            'name' => $lesson->localized_title,
            'url' => route('lessons.show', $lesson->slug),
        ];

        $seoData = Seo::metaTags(
            title: $seoTitle,
            description: $seoDesc,
            type: 'lesson',
            image: $lesson->image_url ?: ($youtubeId ? "https://i.ytimg.com/vi/{$youtubeId}/hqdefault.jpg" : asset('logo.png')),
            extra: [
                'video_url' => $lesson->youtube_url,
                'youtube_url' => $lesson->youtube_url,
                'embed_url' => $youtubeId ? "https://www.youtube.com/embed/{$youtubeId}" : null,
                'published_time' => $lesson->created_at,
                'breadcrumbs' => $breadcrumbs,
                'tags' => $lesson->tags->pluck('name')->toArray(),
            ]
        );

        return view('lessons.show', compact(
            'lesson',
            'youtubeId',
            'transcriptLines',
            'transcriptSegments',
            'initialQuizJson',
            'quizUrl',
            'relatedLessons',
            'previousLesson',
            'nextLesson',
            'seoData'
        ));
    }

    /**
     * Strict JSON-only quiz endpoint driven solely by this lesson's transcript.
     */
    public function quiz(Request $request, ?string $locale = null, ?string $slug = null)
    {
        $slug = $request->route('slug') ?? $slug ?? $locale;

        $lesson = Lesson::where('slug', $slug)
            ->where('is_public', true)
            ->with('transcript:id,lesson_id,lang,content')
            ->firstOrFail();

        $segments = TranscriptQuizGenerator::normalizeTranscript($lesson->transcriptLines());

        $mode = $request->get('mode') === 'select' ? 'select' : 'random';
        $allowedTypes = $request->get('allowed_types', ['mcq', 'scramble', 'cloze']);
        if (! is_array($allowedTypes)) {
            $allowedTypes = array_filter(array_map('trim', explode(',', (string) $allowedTypes)));
        }
        $learnerLevel = $request->get('learner_level') === 'intermediate' ? 'intermediate' : 'beginner';

        $quiz = TranscriptQuizGenerator::generate([
            'mode' => $mode,
            'target_items' => $request->get('target_items', $mode === 'select' ? [] : 5),
            'transcript' => $segments,
            'allowed_types' => $allowedTypes,
            'learner_level' => $learnerLevel,
        ]);

        return response()->json(
            $quiz,
            200,
            ['Content-Type' => 'application/json; charset=UTF-8'],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION
        );
    }
}

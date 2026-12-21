<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Lesson;
use App\Models\Playlist;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\SitemapIndex;
use Spatie\Sitemap\Tags\Url;

class SitemapController extends Controller
{
    /**
     * Supported locales for localized URLs.
     */
    protected array $locales = ['en', 'ar', 'es', 'pt'];

    /**
     * Lessons per sitemap file (x4 locales = URLs per file).
     */
    protected int $lessonsPerSitemap = 400;

    /**
     * Sitemap index (splits large content into multiple sitemap files).
     */
    public function index(Request $request): Response
    {
        $this->maybeClearCache($request);

        $xml = Cache::remember('site_sitemap_index_xml', now()->addHours(12), function () {
            $index = SitemapIndex::create();

            $index->add(route('sitemap.static'));
            $index->add(route('sitemap.categories'));
            $index->add(route('sitemap.playlists'));

            $lessonCount = Lesson::query()->where('is_public', true)->whereNotNull('slug')->where('slug', '!=', '')->count();
            $pages = max(1, (int) ceil($lessonCount / $this->lessonsPerSitemap));

            for ($page = 1; $page <= $pages; $page++) {
                $index->add(route('sitemap.lessons', ['page' => $page]));
            }

            return $index->render();
        });

        return $this->xmlResponse($xml);
    }

    public function static(Request $request): Response
    {
        $this->maybeClearCache($request);

        $xml = Cache::remember('site_sitemap_static_xml', now()->addHours(12), function () {
            $sitemap = Sitemap::create();

            $staticRoutes = [
                'home' => ['priority' => 1.0, 'freq' => Url::CHANGE_FREQUENCY_DAILY],
                'lessons.index' => ['priority' => 0.9, 'freq' => Url::CHANGE_FREQUENCY_DAILY],
                'playlists.index' => ['priority' => 0.8, 'freq' => Url::CHANGE_FREQUENCY_WEEKLY],
                'categories.index' => ['priority' => 0.8, 'freq' => Url::CHANGE_FREQUENCY_WEEKLY],
            ];

            foreach ($staticRoutes as $routeName => $config) {
                foreach ($this->locales as $locale) {
                    try {
                        $url = Url::create(route($routeName, ['locale' => $locale]))
                            ->setPriority($config['priority'])
                            ->setChangeFrequency($config['freq'])
                            ->setLastModificationDate(now());

                        foreach ($this->locales as $altLocale) {
                            $url->addAlternate(route($routeName, ['locale' => $altLocale]), $altLocale);
                        }

                        $sitemap->add($url);
                    } catch (\Throwable $e) {
                        // Skip route if error.
                    }
                }
            }

            return $sitemap->render();
        });

        return $this->xmlResponse($xml);
    }

    public function lessons(Request $request, int $page = 1): Response
    {
        $this->maybeClearCache($request);
        $page = max(1, $page);

        $cacheKey = "site_sitemap_lessons_{$page}_xml";

        $xml = Cache::remember($cacheKey, now()->addHours(12), function () use ($page) {
            $sitemap = Sitemap::create();

            Lesson::query()
                ->where('is_public', true)
                ->whereNotNull('slug')
                ->where('slug', '!=', '')
                ->select(['id', 'slug', 'title', 'image_url', 'updated_at'])
                ->orderBy('id')
                ->forPage($page, $this->lessonsPerSitemap)
                ->get()
                ->each(function (Lesson $lesson) use ($sitemap): void {
                    foreach ($this->locales as $locale) {
                        try {
                            $targetUrl = route('lessons.show', ['locale' => $locale, 'slug' => $lesson->slug]);

                            $url = Url::create($targetUrl)
                                ->setPriority(0.8)
                                ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                                ->setLastModificationDate($lesson->updated_at ?? now());

                            foreach ($this->locales as $altLocale) {
                                $url->addAlternate(
                                    route('lessons.show', ['locale' => $altLocale, 'slug' => $lesson->slug]),
                                    $altLocale
                                );
                            }

                            if (! empty($lesson->image_url)) {
                                $imgUrl = str_starts_with($lesson->image_url, 'http')
                                    ? $lesson->image_url
                                    : url($lesson->image_url);

                                $url->addImage($imgUrl, $lesson->title ?? 'English Lesson Preview');
                            }

                            $sitemap->add($url);
                        } catch (\Throwable $e) {
                            // Skip on error.
                        }
                    }
                });

            return $sitemap->render();
        });

        return $this->xmlResponse($xml);
    }

    public function playlists(Request $request): Response
    {
        $this->maybeClearCache($request);

        $xml = Cache::remember('site_sitemap_playlists_xml', now()->addHours(12), function () {
            $sitemap = Sitemap::create();

            Playlist::query()
                ->whereNotNull('slug')
                ->where('slug', '!=', '')
                ->select(['id', 'slug', 'name', 'updated_at'])
                ->orderBy('id')
                ->chunkById(200, function ($playlists) use ($sitemap): void {
                    foreach ($playlists as $playlist) {
                        foreach ($this->locales as $locale) {
                            try {
                                $url = Url::create(route('playlists.show', ['locale' => $locale, 'slug' => $playlist->slug]))
                                    ->setPriority(0.7)
                                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                                    ->setLastModificationDate($playlist->updated_at ?? now());

                                foreach ($this->locales as $altLocale) {
                                    $url->addAlternate(
                                        route('playlists.show', ['locale' => $altLocale, 'slug' => $playlist->slug]),
                                        $altLocale
                                    );
                                }

                                $sitemap->add($url);
                            } catch (\Throwable $e) {
                                // Skip on error.
                            }
                        }
                    }
                });

            return $sitemap->render();
        });

        return $this->xmlResponse($xml);
    }

    public function categories(Request $request): Response
    {
        $this->maybeClearCache($request);

        $xml = Cache::remember('site_sitemap_categories_xml', now()->addHours(12), function () {
            $sitemap = Sitemap::create();

            Category::query()
                ->whereNotNull('slug')
                ->where('slug', '!=', '')
                ->select(['id', 'slug', 'name', 'updated_at'])
                ->orderBy('id')
                ->chunkById(200, function ($categories) use ($sitemap): void {
                    foreach ($categories as $category) {
                        foreach ($this->locales as $locale) {
                            try {
                                $url = Url::create(route('categories.show', ['locale' => $locale, 'slug' => $category->slug]))
                                    ->setPriority(0.7)
                                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                                    ->setLastModificationDate($category->updated_at ?? now());

                                foreach ($this->locales as $altLocale) {
                                    $url->addAlternate(
                                        route('categories.show', ['locale' => $altLocale, 'slug' => $category->slug]),
                                        $altLocale
                                    );
                                }

                                $sitemap->add($url);
                            } catch (\Throwable $e) {
                                // Skip on error.
                            }
                        }
                    }
                });

            return $sitemap->render();
        });

        return $this->xmlResponse($xml);
    }

    protected function maybeClearCache(Request $request): void
    {
        if ($request->has('refresh') || $request->has('fresh') || app()->isLocal()) {
            Cache::forget('site_sitemap_index_xml');
            Cache::forget('site_sitemap_static_xml');
            Cache::forget('site_sitemap_playlists_xml');
            Cache::forget('site_sitemap_categories_xml');

            $lessonCount = Lesson::query()->where('is_public', true)->count();
            $pages = max(1, (int) ceil($lessonCount / $this->lessonsPerSitemap));
            for ($page = 1; $page <= $pages + 5; $page++) {
                Cache::forget("site_sitemap_lessons_{$page}_xml");
            }
        }
    }

    protected function xmlResponse(string $xml): Response
    {
        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
            'X-Robots-Tag' => 'noindex',
        ]);
    }
}

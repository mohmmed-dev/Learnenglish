<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Lesson;
use App\Models\Playlist;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapController extends Controller
{
    /**
     * Supported locales for localized URLs.
     */
    protected array $locales = ['en', 'ar', 'es', 'pt'];

    /**
     * Handle the incoming request to generate sitemap.xml.
     */
    public function __invoke(Request $request): Response
    {
        // Allow forced refresh in development or via query parameter
        if ($request->has('refresh') || $request->has('fresh') || app()->isLocal()) {
            Cache::forget('site_sitemap_xml');
        }

        // Cache the rendered sitemap for 12 hours for peak performance
        $xml = Cache::remember('site_sitemap_xml', now()->addHours(12), function () {
            $sitemap = Sitemap::create();

            $this->addStaticRoutes($sitemap);
            $this->addLessonRoutes($sitemap);
            $this->addPlaylistRoutes($sitemap);
            $this->addCategoryRoutes($sitemap);

            return $sitemap->render();
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
            'X-Robots-Tag' => 'noindex', // Sitemap itself should not be indexed as a search result, but followed
        ]);
    }

    /**
     * Add static index and hub pages in all supported languages.
     */
    protected function addStaticRoutes(Sitemap $sitemap): void
    {
        $staticRoutes = [
            'home'             => ['priority' => 1.0, 'freq' => Url::CHANGE_FREQUENCY_DAILY],
            'lessons.index'    => ['priority' => 0.9, 'freq' => Url::CHANGE_FREQUENCY_DAILY],
            'playlists.index'  => ['priority' => 0.8, 'freq' => Url::CHANGE_FREQUENCY_WEEKLY],
            'categories.index' => ['priority' => 0.8, 'freq' => Url::CHANGE_FREQUENCY_WEEKLY],
        ];

        foreach ($staticRoutes as $routeName => $config) {
            foreach ($this->locales as $locale) {
                try {
                    $url = Url::create(route($routeName, ['locale' => $locale]))
                        ->setPriority($config['priority'])
                        ->setChangeFrequency($config['freq'])
                        ->setLastModificationDate(now());

                    // Add multilingual alternate links (Google hreflang)
                    foreach ($this->locales as $altLocale) {
                        $url->addAlternate(route($routeName, ['locale' => $altLocale]), $altLocale);
                    }

                    $sitemap->add($url);
                } catch (\Throwable $e) {
                    // Skip route if error
                }
            }
        }
    }

    /**
     * Add published lessons to the sitemap.
     */
    protected function addLessonRoutes(Sitemap $sitemap): void
    {
        Lesson::query()
            ->where('is_public', true)
            ->select(['id', 'slug', 'title', 'image_url', 'updated_at'])
            ->chunk(100, function ($lessons) use ($sitemap) {
                foreach ($lessons as $lesson) {
                    if (empty($lesson->slug)) {
                        continue;
                    }

                    foreach ($this->locales as $locale) {
                        try {
                            $targetUrl = route('lessons.show', ['locale' => $locale, 'slug' => $lesson->slug]);

                            $url = Url::create($targetUrl)
                                ->setPriority(0.8)
                                ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                                ->setLastModificationDate($lesson->updated_at ?? now());

                            // Alternate language links
                            foreach ($this->locales as $altLocale) {
                                $url->addAlternate(
                                    route('lessons.show', ['locale' => $altLocale, 'slug' => $lesson->slug]),
                                    $altLocale
                                );
                            }

                            // Include image for Google Images search
                            if (!empty($lesson->image_url)) {
                                $imgUrl = str_starts_with($lesson->image_url, 'http')
                                    ? $lesson->image_url
                                    : url($lesson->image_url);

                                $url->addImage($imgUrl, $lesson->title ?? 'English Lesson Preview');
                            }

                            $sitemap->add($url);
                        } catch (\Throwable $e) {
                            // Skip on error
                        }
                    }
                }
            });
    }

    /**
     * Add playlists to the sitemap.
     */
    protected function addPlaylistRoutes(Sitemap $sitemap): void
    {
        Playlist::query()
            ->select(['id', 'slug', 'name', 'updated_at'])
            ->chunk(50, function ($playlists) use ($sitemap) {
                foreach ($playlists as $playlist) {
                    if (empty($playlist->slug)) {
                        continue;
                    }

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
                            // Skip on error
                        }
                    }
                }
            });
    }

    /**
     * Add categories to the sitemap.
     */
    protected function addCategoryRoutes(Sitemap $sitemap): void
    {
        Category::query()
            ->select(['id', 'slug', 'name', 'updated_at'])
            ->chunk(50, function ($categories) use ($sitemap) {
                foreach ($categories as $category) {
                    if (empty($category->slug)) {
                        continue;
                    }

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
                            // Skip on error
                        }
                    }
                }
            });
    }
}

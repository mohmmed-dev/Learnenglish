<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function __invoke(Request $request, string $locale)
    {
        $supportedLocales = array_keys(config('app.available_locales', [
            'ar' => [],
            'en' => [],
            'es' => [],
            'pt' => [],
        ]));

        if (!in_array($locale, $supportedLocales, true)) {
            abort(404);
        }

        app()->setLocale($locale);

        $previousUrl = url()->previous();
        $parsedUrl = parse_url($previousUrl);

        $path = $parsedUrl['path'] ?? '/';
        $pathSegments = explode('/', ltrim($path, '/'));

        // Check if the first segment is an allowed locale
        if (in_array($pathSegments[0], $supportedLocales, true)) {
            $pathSegments[0] = $locale;
            $newPath = '/' . implode('/', $pathSegments);

            $newUrl = url($newPath);
            if (isset($parsedUrl['query'])) {
                $newUrl .= '?' . $parsedUrl['query'];
            }

            return redirect($newUrl)->withCookie(cookie()->forever('locale', $locale));
        }

        if (empty($previousUrl) || str_starts_with(ltrim($path, '/'), 'set-locale')) {
            return redirect()->to("/{$locale}")->withCookie(cookie()->forever('locale', $locale));
        }

        return redirect()->back()->withCookie(cookie()->forever('locale', $locale));
    }
}

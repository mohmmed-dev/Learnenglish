<?php

namespace App\Http\Controllers;

use App\Helpers\Seo;

class InstallController extends Controller
{
    /**
     * Show PWA installation guide for Android and iOS,
     * plus the "Play Store coming soon" notice.
     */
    public function show()
    {
        $seoData = Seo::metaTags(
            title: __('Install App') . ' - LearnEnglish Audio',
            description: __('Install the LearnEnglish Audio app on Android or iPhone/iPad for quick access and offline lessons.'),
            type: 'website',
        );

        return view('install', compact('seoData'));
    }
}

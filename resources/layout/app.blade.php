<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" data-theme="light">
<head>
    @PwaHead
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- apple-mobile-web-app-status-bar-style is emitted once by @PwaHead as "default" (opaque).
         Do NOT override with black-translucent: on iOS standalone it places the status bar over
         the navbar and can hide it completely. --}}
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent"><meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <link rel="apple-touch-icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
     <!-- iOS Splash Screens: Modern iPhones -->
    <link rel="apple-touch-startup-image" media="screen and (device-width: 440px) and (device-height: 956px) and (-webkit-device-pixel-ratio: 3) and (orientation: landscape)" href="{{ asset('splash_screens/iPhone_18_Pro_Max__iPhone_17_Pro_Max__iPhone_16_Pro_Max_landscape.png') }}">
    <link rel="apple-touch-startup-image" media="screen and (device-width: 402px) and (device-height: 874px) and (-webkit-device-pixel-ratio: 3) and (orientation: landscape)" href="{{ asset('splash_screens/iPhone_18_Pro__iPhone_17_Pro__iPhone_17__iPhone_16_Pro_landscape.png') }}">
    <link rel="apple-touch-startup-image" media="screen and (device-width: 430px) and (device-height: 932px) and (-webkit-device-pixel-ratio: 3) and (orientation: landscape)" href="{{ asset('splash_screens/iPhone_16_Plus__iPhone_15_Pro_Max__iPhone_15_Plus__iPhone_14_Pro_Max_landscape.png') }}">
    <link rel="apple-touch-startup-image" media="screen and (device-width: 393px) and (device-height: 852px) and (-webkit-device-pixel-ratio: 3) and (orientation: landscape)" href="{{ asset('splash_screens/iPhone_16__iPhone_15_Pro__iPhone_15__iPhone_14_Pro_landscape.png') }}">
    <link rel="apple-touch-startup-image" media="screen and (device-width: 390px) and (device-height: 844px) and (-webkit-device-pixel-ratio: 3) and (orientation: landscape)" href="{{ asset('splash_screens/iPhone_17e__iPhone_16e__iPhone_14__iPhone_13_Pro__iPhone_13__iPhone_12_Pro__iPhone_12_landscape.png') }}">

    <!-- iOS Splash Screens: Key iPads -->
    <link rel="apple-touch-startup-image" media="screen and (device-width: 1032px) and (device-height: 1376px) and (-webkit-device-pixel-ratio: 2) and (orientation: landscape)" href="{{ asset('splash_screens/13__iPad_Pro_M4_landscape.png') }}">
    <link rel="apple-touch-startup-image" media="screen and (device-width: 834px) and (device-height: 1210px) and (-webkit-device-pixel-ratio: 2) and (orientation: landscape)" href="{{ asset('splash_screens/11__iPad_Pro_M4_landscape.png') }}">
    <link rel="apple-touch-startup-image" media="screen and (device-width: 820px) and (device-height: 1180px) and (-webkit-device-pixel-ratio: 2) and (orientation: landscape)" href="{{ asset('splash_screens/10.9__iPad_Air_landscape.png') }}">

    @if(isset($seoData))
        {!! seo($seoData) !!}
    @else
        {!! seo() !!}
    @endif

    @php
        $supportedLocales = array_keys(config('app.available_locales', ['en' => [], 'ar' => [], 'es' => [], 'pt' => []]));
        $localeRegex = '#/(?:' . implode('|', $supportedLocales) . ')(/|$)#';
        $currentUrl = url()->current();
        $localeUrls = [];
        foreach ($supportedLocales as $loc) {
            $localeUrls[$loc] = preg_replace($localeRegex, '/' . $loc . '$1', $currentUrl);
        }
    @endphp
    @foreach($localeUrls as $loc => $altUrl)
        <link rel="alternate" hreflang="{{ $loc }}" href="{{ $altUrl }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ $localeUrls['en'] ?? $currentUrl }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=PT+Sans:wght@400;700&family=PT+Serif+Caption:ital@0;1&family=Source+Code+Pro:wght@500;600&display=swap" rel="stylesheet">

    {{--
        Early theme bootstrap (must stay inline in <head>)
        Prevents flash of wrong theme before app.js loads.
        The full theme logic (system/light/dark + listeners) lives in resources/js/app.js.
    --}}
    <script>
        (function () {
            var stored = localStorage.getItem('theme-preference');
            if (!stored) {
                var legacy = localStorage.getItem('theme');
                stored = (legacy === 'dark' || legacy === 'light') ? legacy : 'system';
            }
            var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            var resolved = stored === 'system' ? (prefersDark ? 'dark' : 'light') : stored;
            document.documentElement.setAttribute('data-theme', resolved);
            document.documentElement.setAttribute('data-theme-preference', stored);
            document.documentElement.classList.toggle('dark', resolved === 'dark');
        })();
    </script>

    <style>
        [x-cloak] { display: none !important; }
        /* Define layout metrics inline so they are active before Vite CSS / SW cache loads. */
        :root {
            --navbar-height: 4.25rem;
            --navbar-safe-top: env(safe-area-inset-top, 0px);
            --navbar-offset: calc(var(--navbar-height) + var(--navbar-safe-top));
        }
        /* PWA standalone: hide ONLY the footer and the "Install App" CTA (already installed),
           never the top navbar itself. */
        @media (display-mode: standalone) {
            footer[data-hide-in-pwa],
            [data-install-app-cta] { display: none !important; }
            /* Hard guard for iOS WebKit standalone: navbar can never be hidden or shifted away. */
            .app-navbar {
                display: block !important;
                visibility: visible !important;
                opacity: 1 !important;
                transform: none !important;
            }
        }
        .is-pwa footer[data-hide-in-pwa],
        .is-pwa [data-install-app-cta] { display: none !important; }
        /* Top navbar in normal document flow (relative, never fixed/sticky):
           immune to WebKit fixed/sticky + safe-area bugs on iOS PWA standalone.
           padding-top keeps its content below the iOS status bar / notch when needed. */
        .app-navbar {
            position: relative !important;
            z-index: 50;
            padding-top: var(--navbar-safe-top, env(safe-area-inset-top, 0px));
            overflow: visible;
            transform: none;
            contain: none;
            -webkit-backdrop-filter: none;
            backdrop-filter: none;
        }
        /* No top padding needed on #main: the relative navbar takes its own space. */
        /* Global loading bar: visible just under the iOS status bar, above the navbar */
        #app-loading-bar {
            position: fixed;
            top: var(--navbar-safe-top, env(safe-area-inset-top, 0px));
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, #155EEF, #60a5fa);
            z-index: 9999;
            opacity: 0;
            transition: width .12s ease-out, opacity .12s ease-out;
            box-shadow: 0 0 10px rgba(21,94,239,.45);
            pointer-events: none;
        }
        #app-loading-bar.active { opacity: 1; }
        .font-display { font-family: 'PT Serif Caption', Georgia, serif; }
        .font-mono-ui { font-family: 'Source Code Pro', ui-monospace, SFMono-Regular, monospace; }
        /* Fast opacity-only page entrance: no transform on #main (WebKit sticky/compositing safe) */
        @keyframes pageEnter {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        #main { animation: pageEnter .18s ease-out both; }
        /* Instant tap feedback for nav links / back button (mobile UX) */
        .nav-tap {
            transition: transform .09s ease-out, opacity .09s ease-out, background-color .09s ease-out;
            -webkit-tap-highlight-color: transparent;
            touch-action: manipulation;
        }
        .nav-tap-active {
            transform: scale(.9);
            opacity: .65;
            background-color: rgba(21, 94, 239, .14) !important;
        }
        /* Flip the back arrow in RTL layouts */
        [dir="rtl"] .back-arrow { transform: scaleX(-1); }
        /* Logo visibility is controlled in Blade (logo everywhere, back only on lesson/playlist);
           no PWA/display-mode rule hides the brand or the navbar. */
        /* Mobile bottom nav spacing */
        @media (max-width: 1023px) {
            .has-mobile-nav main { padding-bottom: 5.5rem; }
        }
        @media (prefers-reduced-motion: reduce) {
            #main { animation: none; }
            .nav-tap { transition: none; }
        }
    </style>

    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-PVR9637L"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
@php($isLessonShowPage = request()->routeIs('lessons.show', 'lesson.show'))
<body class="min-h-screen flex flex-col bg-base-100 text-base-content antialiased selection:bg-[#155EEF] selection:text-white transition-colors duration-300 {{ $isLessonShowPage ? '' : 'has-mobile-nav' }}" style="font-family:'PT Sans',ui-sans-serif,system-ui,-apple-system,sans-serif;">
    {{-- Global loading indicator (controlled by resources/js/app.js) --}}
    {{-- <div id="app-loading-bar" aria-hidden="true"></div> --}}


    {{-- Network status banner: below the navbar so it can never cover it --}}
    <div id="network-status" class="hidden fixed inset-x-0 z-[9998] px-4 pt-2 top-[var(--navbar-offset)]" style="top: var(--navbar-offset, calc(4.25rem + env(safe-area-inset-top, 0px)));">
        <div id="network-status-inner" class="mx-auto max-w-md rounded-2xl px-4 py-3 text-sm font-semibold shadow-lg backdrop-blur text-center"></div>
    </div>
    <div class="min-h-screen bg-base-100 {{ $isLessonShowPage ? 'pb-24' : 'pb-20 md:pb-0' }}">
        @include('layout.navber')

        <main id="main" class="flex-grow">
            {{ $slot ?? '' }}
            @yield('content')
        </main>

        {{-- Footer hidden in PWA standalone mode only (scoped to footer; navbar is never hidden) --}}
        <footer data-hide-in-pwa>
            @include('layout.footer')
        </footer>
    </div>



    {{-- Mobile bottom navigation (small screens only; omitted on lesson show — top navbar is enough) --}}
    @unless($isLessonShowPage)
        @include('layout.mobile-nav')
    @endunless

    {{--
        App config for resources/js/app.js
        Keeps translations in Blade (so __() works) while logic stays in app.js.
    --}}
    <script>
        window.AppConfig = {
            appName: @json(config('app.name', 'Learn English Audio')),
            messages: {
                offline: @json(__('You are offline. Some saved pages may still work.')),
                online: @json(__('Back online.')),
                notifications_unsupported: @json(__('Notifications not supported')),
                notifications_enabled: @json(__('Notifications enabled')),
                notifications_blocked: @json(__('Notifications blocked')),
                notifications_enable: @json(__('Enable notifications')),
                notifications_enabled_body: @json(__('Notifications are enabled. We will let you know about new lessons.'))
            }
        };
    </script>

    @stack('scripts')
    @RegisterServiceWorkerScript
</body>
</html>

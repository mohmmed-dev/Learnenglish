<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" data-theme="light">
<head>
    @PwaHead <!-- Add this directive to include the PWA meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="apple-touch-icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        (function () {
            const savedTheme = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const theme = savedTheme ? savedTheme : (prefersDark ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', theme);
            document.documentElement.classList.toggle('dark', theme === 'dark');
        })();
    </script>

    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-PVR9637L"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-base-100 text-base-content font-sans antialiased selection:bg-[#0066E6] selection:text-white transition-colors duration-300">

    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-xl focus:bg-[#0066E6] focus:px-4 focus:py-2 focus:text-white">
        {{ __('Skip to content') }}
    </a>

    @include('layout.navber')

    <main id="main" class="flex-grow">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    @include('layout.footer')

    <script>
        function toggleTheme() {
            const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            document.documentElement.classList.toggle('dark', newTheme === 'dark');

            document.querySelectorAll('.theme-controller').forEach((controller) => {
                controller.checked = newTheme === 'dark';
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
            document.querySelectorAll('.theme-controller').forEach((controller) => {
                controller.checked = currentTheme === 'dark';
            });
        });
    </script>

    @stack('scripts')
    <script>
        (function () {
            var buttons = function () { return document.querySelectorAll('[data-notification-toggle]'); };
            var supported = 'Notification' in window && 'serviceWorker' in navigator;

            function labelForPermission(permission) {
                if (!supported) return @json(__('Notifications not supported'));
                if (permission === 'granted') return @json(__('Notifications enabled'));
                if (permission === 'denied') return @json(__('Notifications blocked'));
                return @json(__('Enable notifications'));
            }

            function refresh() {
                var text = labelForPermission(supported ? Notification.permission : 'unsupported');
                buttons().forEach(function (btn) {
                    btn.textContent = text;
                    btn.disabled = !supported || Notification.permission === 'denied';
                    btn.classList.toggle('opacity-50', btn.disabled);
                    btn.classList.toggle('cursor-not-allowed', btn.disabled);
                });
            }

            async function enableNotifications() {
                if (!supported) return;

                var permission = await Notification.requestPermission();
                refresh();

                if (permission !== 'granted') return;

                var registration = await navigator.serviceWorker.ready;
                if (registration && registration.showNotification) {
                    await registration.showNotification(@json(config('app.name', 'Learn English Audio')), {
                        body: @json(__('Notifications are enabled. We will let you know about new lessons.')),
                        icon: '/logo.png',
                        badge: '/logo.png',
                        tag: 'notifications-enabled'
                    });
                }
            }

            document.addEventListener('click', function (event) {
                var btn = event.target.closest('[data-notification-toggle]');
                if (!btn) return;
                event.preventDefault();
                enableNotifications();
            });

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', refresh);
            } else {
                refresh();
            }
        })();
    </script>
     @RegisterServiceWorkerScript
</body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="{{ config('pwa.manifest.theme_color', '#6777ef') }}">
    <title>{{ __('Offline') }} | {{ config('app.name', 'Learn English Audio') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <script>
        (function () {
            const savedTheme = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const theme = savedTheme ? savedTheme : (prefersDark ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', theme);
            document.documentElement.classList.toggle('dark', theme === 'dark');
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-base-100 text-base-content font-sans antialiased">
    <main class="min-h-screen flex items-center justify-center px-4 py-16">
        <div class="w-full max-w-lg text-center">
            <div class="mx-auto mb-8 flex h-24 w-24 items-center justify-center rounded-3xl bg-[#0066E6]/10 text-[#0066E6]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M8.111 8.111A5.5 5.5 0 0012 17.5c1.35 0 2.587-.487 3.546-1.296M9.88 5.09A5.478 5.478 0 0112 4.5c3.038 0 5.5 2.462 5.5 5.5 0 .735-.144 1.436-.406 2.078M3 12h1m16 0h1M12 3v1m0 16v1" />
                </svg>
            </div>

            <p class="mb-3 inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-sm font-medium text-amber-800 dark:bg-amber-900/30 dark:text-amber-300">
                {{ __('You are offline') }}
            </p>

            <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-base-content sm:text-4xl">
                {{ __('No internet connection') }}
            </h1>

            <p class="mt-4 text-base leading-7 text-base-content/70">
                {{ __('This page is not available right now. Check your connection and try again. Pages you visited before may still be available.') }}
            </p>

            <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                <button type="button" onclick="window.location.reload()" class="inline-flex items-center justify-center rounded-xl bg-[#0066E6] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#0052b8] focus:outline-none focus:ring-2 focus:ring-[#0066E6] focus:ring-offset-2">
                    {{ __('Try again') }}
                </button>
                <a href="{{ url('/') }}" class="inline-flex items-center justify-center rounded-xl border border-base-300 px-6 py-3 text-sm font-semibold text-base-content transition hover:bg-base-200 focus:outline-none focus:ring-2 focus:ring-[#0066E6] focus:ring-offset-2">
                    {{ __('Go to home') }}
                </a>
            </div>

            <p id="offline-status" class="mt-8 text-sm text-base-content/50" aria-live="polite"></p>
        </div>
    </main>

    <script>
        (function () {
            var status = document.getElementById('offline-status');
            function update() {
                if (!status) return;
                status.textContent = navigator.onLine
                    ? @json(__('Connection restored. You can reload the page.'))
                    : @json(__('Waiting for connection...'));
            }
            window.addEventListener('online', update);
            window.addEventListener('offline', update);
            update();
            window.addEventListener('online', function () { window.location.reload(); });
        })();
    </script>
</body>
</html>

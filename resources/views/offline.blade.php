{{--
    View: Offline Fallback Page
    Displayed by the Service Worker when the user is offline and the requested page is not cached.
    Respects `theme-preference` (system/light/dark) and uses daisyUI 5 components.
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0066E6">
    <title>{{ __('Offline') }} | {{ config('app.name', 'Learn English Audio') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <script>
        (function () {
            var stored = localStorage.getItem('theme-preference') || localStorage.getItem('theme') || 'system';
            var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            var resolved = stored === 'system' ? (prefersDark ? 'dark' : 'light') : stored;
            document.documentElement.setAttribute('data-theme', resolved);
            document.documentElement.classList.toggle('dark', resolved === 'dark');
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-base-100 text-base-content font-sans antialiased">
    <main class="min-h-screen flex items-center justify-center px-4 py-16">
        <div class="card bg-base-100 border border-base-300 shadow-sm w-full max-w-lg text-center p-8">
            <div class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-3xl bg-primary/10 text-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M8.111 8.111A5.5 5.5 0 0012 17.5c1.35 0 2.587-.487 3.546-1.296M9.88 5.09A5.478 5.478 0 0112 4.5c3.038 0 5.5 2.462 5.5 5.5 0 .735-.144 1.436-.406 2.078M3 12h1m16 0h1M12 3v1m0 16v1" />
                </svg>
            </div>

            <div class="flex justify-center">
                <span class="badge badge-soft badge-warning font-semibold px-3 py-3">
                    {{ __('You are offline') }}
                </span>
            </div>

            <h1 class="mt-4 text-2xl sm:text-3xl font-extrabold tracking-tight text-base-content">
                {{ __('No internet connection') }}
            </h1>

            <p class="mt-3 text-sm sm:text-base leading-relaxed text-base-content/70">
                {{ __('This page is not available right now. Check your connection and try again. Pages you visited before may still be available.') }}
            </p>

            <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                <button type="button" onclick="window.location.reload()" class="btn btn-primary rounded-xl px-6 w-full sm:w-auto">
                    {{ __('Try again') }}
                </button>
                <a href="{{ url('/') }}" class="btn btn-outline rounded-xl px-6 w-full sm:w-auto">
                    {{ __('Go to home') }}
                </a>
            </div>

            <p id="offline-status" class="mt-6 text-xs text-base-content/55" aria-live="polite"></p>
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

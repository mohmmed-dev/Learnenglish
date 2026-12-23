{{--
    Main Application Layout
    Provides:
    - RTL/LTR direction & SEO hreflang tags
    - Early theme resolution (System / Light / Dark) to prevent FOUC
    - Global top loading progress bar & offline/online status banner
    - Navbar, Main Content, Footer (automatically hidden in PWA standalone mode), and Mobile Dock
    - PWA Service Worker, Install prompt, and Notification helpers
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" data-theme="light">
<head>
    @PwaHead
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0066E6">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="apple-touch-icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

    {{-- SEO Meta Tags --}}
    @if(isset($seoData))
        {!! seo($seoData) !!}
    @else
        {!! seo() !!}
    @endif

    {{-- Hreflang Alternate Links for All Supported Locales --}}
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

    {{-- Google Fonts: PT Serif Caption (Display), PT Sans (UI & Transcript), Source Code Pro (Timestamps) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=PT+Sans:wght@400;700&family=PT+Serif+Caption:ital@0;1&family=Source+Code+Pro:wght@500;600&display=swap" rel="stylesheet">

    {{-- Early Theme Bootstrap (prevents flash of wrong theme) --}}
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

    {{-- Core Utility Styles: PWA Footer Hiding, Loading Bar, Editorial Fonts --}}
    <style>
        [x-cloak] { display: none !important; }
        @media (display-mode: standalone) {
            [data-hide-in-pwa] { display: none !important; }
        }
        .is-pwa [data-hide-in-pwa] { display: none !important; }
        #app-loading-bar {
            position: fixed;
            top: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, #0066E6, #60a5fa);
            z-index: 9999;
            opacity: 0;
            transition: width .25s ease, opacity .2s ease;
            box-shadow: 0 0 10px rgba(0, 102, 230, .45);
        }
        #app-loading-bar.active { opacity: 1; }
        .font-display { font-family: 'PT Serif Caption', Georgia, serif; }
        .font-mono-ui { font-family: 'Source Code Pro', ui-monospace, SFMono-Regular, monospace; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>

    {{-- Analytics --}}
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-PVR9637L"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-base-100 text-base-content antialiased selection:bg-primary selection:text-primary-content transition-colors duration-300" style="font-family:'PT Sans',ui-sans-serif,system-ui,-apple-system,sans-serif;">
    {{-- Global Top Loading Progress Bar --}}
    <div id="app-loading-bar" aria-hidden="true"></div>

    {{-- Accessibility Skip Link --}}
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] btn btn-primary btn-sm rounded-xl">
        {{ __('Skip to content') }}
    </a>

    {{-- Offline / Online Network Status Banner --}}
    <div id="network-status" class="hidden fixed inset-x-0 top-0 z-[9998] px-4 pt-[calc(env(safe-area-inset-top)+.5rem)]" role="status" aria-live="polite">
        <div id="network-status-inner" class="mx-auto max-w-md rounded-2xl px-4 py-3 text-sm font-semibold shadow-lg backdrop-blur text-center"></div>
    </div>

    {{-- Top Navigation Header --}}
    @include('layout.navber')

    {{-- Main Page Content (extra bottom padding on mobile for dock) --}}
    <main id="main" class="flex-grow pb-20 lg:pb-0">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    {{-- Site Footer (Automatically hidden when running as an installed PWA) --}}
    <div data-hide-in-pwa>
        @include('layout.footer')
    </div>

    {{-- Mobile Bottom Dock Navigation --}}
    <x-mobile-dock />

    {{-- Theme & PWA Standalone Detection Script --}}
    <script>
        (function () {
            function isStandalone() {
                return window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
            }
            function syncPwaClass() {
                document.documentElement.classList.toggle('is-pwa', isStandalone());
            }
            syncPwaClass();
            window.matchMedia('(display-mode: standalone)').addEventListener?.('change', syncPwaClass);

            function resolveTheme(preference) {
                var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                return preference === 'system' ? (prefersDark ? 'dark' : 'light') : preference;
            }

            window.applyThemePreference = function (preference) {
                var next = (preference === 'dark' || preference === 'light' || preference === 'system') ? preference : 'system';
                var resolved = resolveTheme(next);
                localStorage.setItem('theme-preference', next);
                localStorage.setItem('theme', resolved);
                document.documentElement.setAttribute('data-theme-preference', next);
                document.documentElement.setAttribute('data-theme', resolved);
                document.documentElement.classList.toggle('dark', resolved === 'dark');
                document.querySelectorAll('[data-theme-choice]').forEach(function (el) {
                    var active = el.getAttribute('data-theme-choice') === next;
                    el.classList.toggle('btn-primary', active);
                    el.classList.toggle('btn-outline', !active);
                    el.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                document.querySelectorAll('.theme-controller').forEach(function (controller) {
                    controller.checked = resolved === 'dark';
                });
            };

            window.toggleTheme = function () {
                var current = localStorage.getItem('theme-preference') || 'system';
                var resolved = resolveTheme(current);
                window.applyThemePreference(resolved === 'dark' ? 'light' : 'dark');
            };

            window.matchMedia('(prefers-color-scheme: dark)').addEventListener?.('change', function () {
                if ((localStorage.getItem('theme-preference') || 'system') === 'system') {
                    window.applyThemePreference('system');
                }
            });

            document.addEventListener('DOMContentLoaded', function () {
                window.applyThemePreference(localStorage.getItem('theme-preference') || 'system');
            });
        })();
    </script>

    {{-- Global Loading Bar & Submit Feedback Script --}}
    <script>
        (function () {
            var bar = document.getElementById('app-loading-bar');
            var timer;
            function start() {
                if (!bar) return;
                clearTimeout(timer);
                bar.style.width = '18%';
                bar.classList.add('active');
                requestAnimationFrame(function () { bar.style.width = '75%'; });
            }
            function done() {
                if (!bar) return;
                bar.style.width = '100%';
                timer = setTimeout(function () {
                    bar.classList.remove('active');
                    bar.style.width = '0';
                }, 220);
            }
            window.addEventListener('beforeunload', start);
            window.addEventListener('pageshow', done);

            // Trigger loading bar on internal navigation links
            document.addEventListener('click', function (e) {
                var link = e.target.closest('a[href]');
                if (!link) return;
                if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
                var href = link.getAttribute('href');
                if (!href || href.startsWith('#') || href.startsWith('javascript:') || link.target === '_blank' || link.hasAttribute('download')) return;
                try {
                    var url = new URL(link.href, window.location.origin);
                    if (url.origin === window.location.origin && url.href !== window.location.href) {
                        start();
                    }
                } catch (_) {}
            });

            document.addEventListener('livewire:init', function () {
                if (!window.Livewire || !Livewire.hook) return;
                Livewire.hook('request', function ({ respond, fail }) {
                    start();
                    respond(function () { done(); });
                    fail(function () { done(); });
                });
                Livewire.hook('navigate', function ({ succeed, fail }) {
                    start();
                    succeed(function () { done(); });
                    fail(function () { done(); });
                });
            });

            document.addEventListener('submit', function (e) {
                if (e.target && e.target.target === '_blank') return;
                start();
                var submitBtn = e.target.querySelector('button[type="submit"][data-loading-text]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="loading loading-spinner loading-xs"></span> ' + submitBtn.getAttribute('data-loading-text');
                }
            }, true);
        })();
    </script>

    {{-- Offline / Online Detection Banner Script --}}
    <script>
        (function () {
            var wrap = document.getElementById('network-status');
            var inner = document.getElementById('network-status-inner');
            var hideTimer;

            function show(message, online) {
                if (!wrap || !inner) return;
                clearTimeout(hideTimer);
                inner.textContent = message;
                inner.className = 'mx-auto max-w-md rounded-2xl px-4 py-3 text-sm font-semibold shadow-lg backdrop-blur text-center ' +
                    (online ? 'bg-success text-success-content' : 'bg-warning text-warning-content');
                wrap.classList.remove('hidden');
                if (online) {
                    hideTimer = setTimeout(function () { wrap.classList.add('hidden'); }, 2200);
                }
            }

            window.addEventListener('offline', function () {
                show(@json(__('You are offline. Some saved pages may still work.')), false);
            });
            window.addEventListener('online', function () {
                show(@json(__('Back online.')), true);
            });

            if (!navigator.onLine) {
                show(@json(__('You are offline. Some saved pages may still work.')), false);
            }
        })();
    </script>

    {{-- PWA Install Prompt & Push Notifications Helper --}}
    <script>
        (function () {
            var deferredPrompt = null;

            function updateInstallButtons() {
                var standalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
                document.querySelectorAll('[data-pwa-install-btn]').forEach(function (btn) {
                    btn.classList.toggle('hidden', standalone || !deferredPrompt);
                });
            }

            window.addEventListener('beforeinstallprompt', function (e) {
                e.preventDefault();
                deferredPrompt = e;
                updateInstallButtons();
            });

            window.addEventListener('appinstalled', function () {
                deferredPrompt = null;
                updateInstallButtons();
            });

            window.installPwaApp = async function () {
                if (!deferredPrompt) return;
                deferredPrompt.prompt();
                await deferredPrompt.userChoice;
                deferredPrompt = null;
                updateInstallButtons();
            };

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
                updateInstallButtons();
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
                if (btn) {
                    event.preventDefault();
                    enableNotifications();
                }
            });

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', refresh);
            } else {
                refresh();
            }
        })();
    </script>

    @stack('scripts')
    @RegisterServiceWorkerScript
</body>
</html>

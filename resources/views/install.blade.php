{{--
    View: Install App (PWA Guide)
    - Explains how to install LearnEnglish Audio on Android and iPhone/iPad.
    - Shows a native install button when the browser supports beforeinstallprompt.
    - Includes a "Play Store coming soon" notice.
    - Uses the shared layout (fixed/relative navbar, mobile bottom nav, theme, Vite).
--}}
@extends('layout.app')

@section('content')
<div class="pb-10 sm:pb-14">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 pt-4 sm:pt-8 space-y-6 sm:space-y-8">

        {{-- Compact header --}}
        <div class="space-y-3">
            <div class="breadcrumbs text-xs font-semibold text-base-content/55 overflow-x-auto">
                <ul>
                    <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors">{{ __('Home') }}</a></li>
                    <li class="text-base-content/80 font-bold">{{ __('Install App') }}</li>
                </ul>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <h1 class="font-display text-2xl sm:text-3xl font-normal text-base-content">{{ __('Install App') }}</h1>
                <span class="badge badge-soft badge-success font-bold text-xs">{{ __('Offline ready') }}</span>
            </div>

            <p class="text-sm sm:text-base leading-relaxed text-base-content/70 max-w-2xl">
                {{ __('Get the app on your phone for faster access and offline lessons.') }}
            </p>

            {{-- Native install button (shown only on browsers that support beforeinstallprompt, e.g. Android Chrome) --}}
            <div id="native-install-wrap" class="hidden pt-1">
                <button type="button" id="native-install-btn" class="btn btn-primary rounded-xl px-6 font-bold gap-2 nav-tap">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    <span>{{ __('Install now') }}</span>
                </button>
            </div>

            {{-- Shown when already running as an installed PWA --}}
            <div id="already-installed" class="hidden badge badge-success badge-soft font-bold px-4 py-3">
                {{ __('Already installed') }}
            </div>
        </div>

        {{-- Platform guides --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">

            {{-- Android --}}
            <section class="card rounded-3xl border border-base-300 bg-base-100 p-5 sm:p-7 shadow-sm space-y-5" aria-labelledby="install-android-heading">
                <div class="flex items-center gap-3">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#155EEF]/10 text-[#155EEF]">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                        </svg>
                    </span>
                    <div>
                        <h2 id="install-android-heading" class="text-lg sm:text-xl font-bold text-base-content">{{ __('Android') }}</h2>
                        <p class="text-xs font-semibold text-base-content/55">{{ __('Install via Chrome or Edge') }}</p>
                    </div>
                </div>

                <ol class="space-y-3.5 text-sm leading-relaxed text-base-content/80">
                    <li class="flex gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary text-primary-content text-xs font-bold tabular-nums">1</span>
                        <span>{{ __('Open this website in Chrome or Edge on your Android phone.') }}</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary text-primary-content text-xs font-bold tabular-nums">2</span>
                        <span>{{ __('Tap the three-dot menu in the top-right corner.') }}</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary text-primary-content text-xs font-bold tabular-nums">3</span>
                        <span>{{ __('Select "Add to Home screen" or "Install app".') }}</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary text-primary-content text-xs font-bold tabular-nums">4</span>
                        <span>{{ __('Tap "Install" to confirm.') }}</span>
                    </li>
                </ol>
            </section>

            {{-- iOS --}}
            <section class="card rounded-3xl border border-base-300 bg-base-100 p-5 sm:p-7 shadow-sm space-y-5" aria-labelledby="install-ios-heading">
                <div class="flex items-center gap-3">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#155EEF]/10 text-[#155EEF]">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3Z" />
                        </svg>
                    </span>
                    <div>
                        <h2 id="install-ios-heading" class="text-lg sm:text-xl font-bold text-base-content">{{ __('iPhone & iPad') }}</h2>
                        <p class="text-xs font-semibold text-base-content/55">{{ __('Install via Safari') }}</p>
                    </div>
                </div>

                <ol class="space-y-3.5 text-sm leading-relaxed text-base-content/80">
                    <li class="flex gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary text-primary-content text-xs font-bold tabular-nums">1</span>
                        <span>{{ __('Open this website in Safari on your iPhone or iPad.') }}</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary text-primary-content text-xs font-bold tabular-nums">2</span>
                        <span>{{ __('Tap the Share button (square with an upward arrow).') }}</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary text-primary-content text-xs font-bold tabular-nums">3</span>
                        <span>{{ __('Scroll down and tap "Add to Home Screen".') }}</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary text-primary-content text-xs font-bold tabular-nums">4</span>
                        <span>{{ __('Tap "Add" — the app will appear on your home screen.') }}</span>
                    </li>
                </ol>
            </section>
        </div>

        {{-- Play Store Coming Soon --}}
        <section class="card rounded-3xl border border-dashed border-base-300 bg-base-200/40 p-5 sm:p-7 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4" aria-labelledby="playstore-heading">
            <div class="flex items-center gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-base-100 text-base-content/70">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3v18h13.5l-6.75-9 6.75-9H2.25zm13.5 9L21 7.5v9L15.75 12zm-7.5 0L8.25 21l9-9-9-9L8.25 12z" />
                    </svg>
                </span>
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 id="playstore-heading" class="text-base sm:text-lg font-bold text-base-content">{{ __('Google Play Store') }}</h2>
                        <span class="badge badge-soft badge-warning font-bold text-[11px] uppercase">{{ __('Coming soon') }}</span>
                    </div>
                    <p class="text-xs sm:text-sm text-base-content/65 max-w-xl">
                        {{ __('The app will soon be available on Google Play Store. Until then, install it directly from your browser using the steps above.') }}
                    </p>
                </div>
            </div>
            <button type="button" disabled class="btn btn-disabled rounded-xl px-5 font-bold shrink-0">
                {{ __('Play Store coming soon') }}
            </button>
        </section>

    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var wrap = document.getElementById('native-install-wrap');
        var btn = document.getElementById('native-install-btn');
        var installed = document.getElementById('already-installed');
        var deferredPrompt = null;

        if (window.AppConfig && document.documentElement.classList.contains('is-pwa') && installed) {
            installed.classList.remove('hidden');
        }

        window.addEventListener('beforeinstallprompt', function (e) {
            e.preventDefault();
            deferredPrompt = e;
            if (wrap) wrap.classList.remove('hidden');
        });

        if (btn) {
            btn.addEventListener('click', async function () {
                if (!deferredPrompt) return;
                deferredPrompt.prompt();
                try { await deferredPrompt.userChoice; } catch (_) {}
                deferredPrompt = null;
                wrap.classList.add('hidden');
            });
        }

        window.addEventListener('appinstalled', function () {
            deferredPrompt = null;
            if (wrap) wrap.classList.add('hidden');
            if (installed) installed.classList.remove('hidden');
        });
    })();
</script>
@endpush

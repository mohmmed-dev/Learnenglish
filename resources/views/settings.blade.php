{{--
    View: Settings Page
    Sections:
    1. Appearance (System / Light / Dark)
    2. Language Switcher (EN / AR / ES / PT)
    3. Account Management (Update Name & Delete Account Modal)
    4. App, PWA Install & Notifications
--}}
@extends('layout.app')

@section('content')
<div class="min-h-screen pb-16">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 pt-8 sm:pt-10">
        {{-- Page Header --}}
        <div class="mb-8">
            <span class="badge badge-soft badge-primary px-3 py-3 text-xs font-bold uppercase tracking-[0.16em]">
                {{ __('Settings') }}
            </span>
            <h1 class="font-display mt-4 text-3xl sm:text-4xl font-normal tracking-tight text-base-content">
                {{ __('Make the app yours') }}
            </h1>
            <p class="mt-3 max-w-2xl text-sm sm:text-base leading-7 text-base-content/65">
                {{ __('Manage your account, language, appearance, and app preferences.') }}
            </p>
        </div>

        {{-- Status & Validation Alerts --}}
        @if (session('status'))
            <div role="alert" class="alert alert-success alert-soft mb-6 rounded-2xl">
                <span class="font-medium">{{ session('status') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="alert alert-error alert-soft mb-6 rounded-2xl">
                <div>
                    @foreach ($errors->all() as $error)
                        <p class="font-medium">{{ $error }}</p>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="grid gap-6">
            {{-- 1. Appearance (System / Light / Dark) --}}
            <section class="card rounded-3xl border border-base-300 bg-base-100 p-5 sm:p-6 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-base-content">{{ __('Appearance') }}</h2>
                        <p class="mt-1 text-sm text-base-content/65">{{ __('Choose how LearnEnglishAudio looks on this device.') }}</p>
                    </div>
                    <div class="hidden sm:flex h-11 w-11 items-center justify-center rounded-2xl bg-base-200 text-base-content/70">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/>
                        </svg>
                    </div>
                </div>

                <div class="mt-5 grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <button type="button" data-theme-choice="system" onclick="applyThemePreference('system')" class="btn btn-outline rounded-2xl justify-start gap-3 h-auto min-h-14 py-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-base-200 text-base-content">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25A2.25 2.25 0 015.25 3h13.5A2.25 2.25 0 0121 5.25z"/>
                            </svg>
                        </span>
                        <span class="text-start">
                            <span class="block text-sm font-bold">{{ __('System') }}</span>
                            <span class="block text-[11px] font-medium opacity-65">{{ __('Match device setting') }}</span>
                        </span>
                    </button>

                    <button type="button" data-theme-choice="light" onclick="applyThemePreference('light')" class="btn btn-outline rounded-2xl justify-start gap-3 h-auto min-h-14 py-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/>
                            </svg>
                        </span>
                        <span class="text-start">
                            <span class="block text-sm font-bold">{{ __('Light') }}</span>
                            <span class="block text-[11px] font-medium opacity-65">{{ __('Bright and clear') }}</span>
                        </span>
                    </button>

                    <button type="button" data-theme-choice="dark" onclick="applyThemePreference('dark')" class="btn btn-outline rounded-2xl justify-start gap-3 h-auto min-h-14 py-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-800 text-slate-100">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/>
                            </svg>
                        </span>
                        <span class="text-start">
                            <span class="block text-sm font-bold">{{ __('Dark') }}</span>
                            <span class="block text-[11px] font-medium opacity-65">{{ __('Easy on the eyes') }}</span>
                        </span>
                    </button>
                </div>
            </section>

            {{-- 2. Language Switcher --}}
            <section class="card rounded-3xl border border-base-300 bg-base-100 p-5 sm:p-6 shadow-sm">
                <div>
                    <h2 class="text-lg font-bold text-base-content">{{ __('Language') }}</h2>
                    <p class="mt-1 text-sm text-base-content/65">{{ __('Choose the language for the app interface.') }}</p>
                </div>

                <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach(config('app.available_locales', []) as $code => $langInfo)
                        <a href="{{ route('set.locale', $code) }}" class="flex items-center justify-between rounded-2xl border px-4 py-3.5 transition-all {{ app()->getLocale() === $code ? 'border-primary bg-primary/5 ring-1 ring-primary/20' : 'border-base-300 hover:border-primary/40 hover:bg-base-200/50' }}">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-base-200 text-xs font-extrabold text-base-content/80">{{ $langInfo['short'] }}</span>
                                <div>
                                    <p class="text-sm font-bold text-base-content">{{ $langInfo['native'] }}</p>
                                    <p class="text-[11px] text-base-content/55">{{ strtoupper($code) }}</p>
                                </div>
                            </div>
                            @if(app()->getLocale() === $code)
                                <span class="badge badge-sm badge-primary font-bold">{{ __('Active') }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </section>

            {{-- 3. Account Management (Edit Name & Delete Account) --}}
            <section class="card rounded-3xl border border-base-300 bg-base-100 p-5 sm:p-6 shadow-sm">
                <div>
                    <h2 class="text-lg font-bold text-base-content">{{ __('Account') }}</h2>
                    <p class="mt-1 text-sm text-base-content/65">{{ __('Update your profile information or manage your account.') }}</p>
                </div>

                @auth
                    <form method="POST" action="{{ route('settings.profile.update') }}" class="mt-5 space-y-4">
                        @csrf
                        @method('PATCH')

                        <fieldset class="fieldset">
                            <legend class="fieldset-legend font-semibold text-base-content/80">{{ __('Name') }}</legend>
                            <input id="name" name="name" type="text" value="{{ old('name', $user?->name) }}" maxlength="255" required class="input input-bordered w-full rounded-2xl bg-base-100 focus:border-primary focus:outline-none" placeholder="{{ __('Your name') }}" />
                        </fieldset>

                        <fieldset class="fieldset">
                            <legend class="fieldset-legend font-semibold text-base-content/80">{{ __('Email') }}</legend>
                            <input type="email" value="{{ $user?->email }}" disabled class="input input-bordered w-full rounded-2xl bg-base-200/60 text-base-content/70" />
                        </fieldset>

                        <div class="flex justify-end">
                            <button type="submit" data-loading-text="{{ __('Saving...') }}" class="btn btn-primary rounded-2xl px-6">
                                {{ __('Save changes') }}
                            </button>
                        </div>
                    </form>

                    <div class="divider my-6"></div>

                    {{-- Danger Zone --}}
                    <div class="rounded-2xl border border-error/30 bg-error/5 p-4 sm:p-5">
                        <h3 class="text-sm font-bold text-error">{{ __('Danger zone') }}</h3>
                        <p class="mt-1 text-sm text-base-content/75">{{ __('Deleting your account will remove your saved flashcards and profile data. This action cannot be undone.') }}</p>
                        <button type="button" onclick="document.getElementById('delete-account-modal').showModal()" class="btn btn-outline btn-error rounded-2xl mt-4">
                            {{ __('Delete account') }}
                        </button>
                    </div>

                    {{-- Delete Account Confirmation Modal --}}
                    <dialog id="delete-account-modal" class="modal">
                        <div class="modal-box rounded-3xl">
                            <h3 class="text-lg font-bold text-error">{{ __('Delete account') }}</h3>
                            <p class="py-4 text-sm text-base-content/75">
                                {{ __('Are you sure you want to delete your account? This action cannot be undone.') }}
                            </p>
                            <div class="modal-action">
                                <form method="dialog">
                                    <button class="btn btn-ghost rounded-xl">{{ __('Cancel') }}</button>
                                </form>
                                <form method="POST" action="{{ route('settings.account.destroy') }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" data-loading-text="{{ __('Deleting...') }}" class="btn btn-error rounded-xl">
                                        {{ __('Confirm delete') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                        <form method="dialog" class="modal-backdrop">
                            <button>{{ __('Close') }}</button>
                        </form>
                    </dialog>
                @else
                    <div class="mt-5 rounded-2xl border border-base-300 bg-base-200/40 p-5">
                        <p class="text-sm text-base-content/70">{{ __('Sign in to edit your name or delete your account.') }}</p>
                        <a href="{{ route('provider.redirect', 'google') }}" class="btn btn-primary mt-4 rounded-2xl">
                            {{ __('Sign in with Google') }}
                        </a>
                    </div>
                @endauth
            </section>

            {{-- 4. App, PWA & Notifications --}}
            <section class="card rounded-3xl border border-base-300 bg-base-100 p-5 sm:p-6 shadow-sm">
                <div>
                    <h2 class="text-lg font-bold text-base-content">{{ __('App & notifications') }}</h2>
                    <p class="mt-1 text-sm text-base-content/65">{{ __('Manage PWA and notification preferences.') }}</p>
                </div>

                <div class="mt-5 space-y-4">
                    {{-- Notifications Row --}}
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 rounded-2xl border border-base-300 p-4">
                        <div>
                            <p class="text-sm font-bold text-base-content">{{ __('Notifications') }}</p>
                            <p class="text-xs text-base-content/60 mt-1">{{ __('Get notified about new lessons and updates.') }}</p>
                        </div>
                        <button type="button" data-notification-toggle class="btn btn-sm rounded-xl btn-outline">
                            {{ __('Enable notifications') }}
                        </button>
                    </div>

                    {{-- Offline & PWA Status Row --}}
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 rounded-2xl border border-base-300 p-4">
                        <div>
                            <p class="text-sm font-bold text-base-content">{{ __('Offline mode') }}</p>
                            <p class="text-xs text-base-content/60 mt-1">{{ __('Visited pages and app assets are saved for offline use when possible.') }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" data-pwa-install-btn onclick="installPwaApp()" class="hidden btn btn-sm btn-primary rounded-xl">
                                {{ __('Install App') }}
                            </button>
                            <span id="pwa-install-state" class="badge badge-outline rounded-xl py-3 px-3 text-xs font-semibold">{{ __('Available') }}</span>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.applyThemePreference) {
            window.applyThemePreference(localStorage.getItem('theme-preference') || 'system');
        }
        var pwaState = document.getElementById('pwa-install-state');
        if (pwaState) {
            var standalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
            pwaState.textContent = standalone ? @json(__('Installed as app')) : (navigator.onLine ? @json(__('Browser mode')) : @json(__('Offline')));
        }
    });
</script>
@endsection

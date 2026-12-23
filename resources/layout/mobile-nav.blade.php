{{--
    Mobile Bottom Navigation
    ------------------------
    Shown on small screens only (lg:hidden). Hidden in PWA? No - footer is hidden in PWA, but bottom nav is useful in app mode.
    Provides quick thumb-friendly navigation (Fitts's law / mobile UX).
--}}
<nav class="lg:hidden fixed bottom-0 inset-x-0 z-50 border-t border-base-200/90 bg-base-100/95 backdrop-blur-xl dark:border-base-content/10" aria-label="{{ __('Primary mobile navigation') }}" style="padding-bottom: env(safe-area-inset-bottom);">
    <div class="mx-auto max-w-7xl px-2">
        <div class="grid grid-cols-5 gap-1 py-2">
            <a href="{{ route('home') }}" class="flex flex-col items-center justify-center gap-1 rounded-2xl py-2 text-[11px] font-semibold transition-colors {{ request()->routeIs('home') ? 'text-[#155EEF] bg-[#155EEF]/8' : 'text-base-content/65 hover:text-[#155EEF]' }}">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
                <span>{{ __('Home') }}</span>
            </a>

            <a href="{{ route('lessons.index') }}" class="flex flex-col items-center justify-center gap-1 rounded-2xl py-2 text-[11px] font-semibold transition-colors {{ request()->routeIs('lessons.*') ? 'text-[#155EEF] bg-[#155EEF]/8' : 'text-base-content/65 hover:text-[#155EEF]' }}">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.348a1.125 1.125 0 010 1.971l-11.54 6.347a1.125 1.125 0 01-1.667-.985V5.653z" />
                </svg>
                <span>{{ __('Lessons') }}</span>
            </a>

            <a href="{{ route('playlists.index') }}" class="flex flex-col items-center justify-center gap-1 rounded-2xl py-2 text-[11px] font-semibold transition-colors {{ request()->routeIs('playlists.*') ? 'text-[#155EEF] bg-[#155EEF]/8' : 'text-base-content/65 hover:text-[#155EEF]' }}">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z" />
                </svg>
                <span>{{ __('Playlists') }}</span>
            </a>

            <a href="{{ route('categories.index') }}" class="flex flex-col items-center justify-center gap-1 rounded-2xl py-2 text-[11px] font-semibold transition-colors {{ request()->routeIs('categories.*') ? 'text-[#155EEF] bg-[#155EEF]/8' : 'text-base-content/65 hover:text-[#155EEF]' }}">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                </svg>
                <span>{{ __('Categories') }}</span>
            </a>

            <a href="{{ route('settings.show') }}" class="flex flex-col items-center justify-center gap-1 rounded-2xl py-2 text-[11px] font-semibold transition-colors {{ request()->routeIs('settings.*') ? 'text-[#155EEF] bg-[#155EEF]/8' : 'text-base-content/65 hover:text-[#155EEF]' }}">
                @auth
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#155EEF] text-white text-[9px] font-bold">
                        {{ strtoupper(substr(auth()->user()->name ?? auth()->user()->email, 0, 1)) }}
                    </span>
                @else
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                @endauth
                <span>{{ auth()->check() ? __('Profile') : __('Settings') }}</span>
            </a>
        </div>
    </div>
</nav>

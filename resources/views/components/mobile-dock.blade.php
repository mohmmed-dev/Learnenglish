{{--
    Component: Mobile Bottom Dock Navigation
    Uses daisyUI 5 `dock` component for thumb-friendly mobile navigation.
    Hidden on desktop (`lg:hidden`) and respects iOS safe-area insets.
--}}
<nav class="dock dock-md lg:hidden z-50 border-t border-base-300 bg-base-100/95 backdrop-blur-xl pb-[env(safe-area-inset-bottom)]" aria-label="{{ __('Mobile navigation') }}">
    {{-- Home --}}
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'dock-active text-primary' : 'text-base-content/70' }}">
        <svg class="size-[1.25em]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>
        </svg>
        <span class="dock-label font-semibold">{{ __('Home') }}</span>
    </a>

    {{-- Lessons --}}
    <a href="{{ route('lessons.index') }}" class="{{ request()->routeIs('lessons.*') ? 'dock-active text-primary' : 'text-base-content/70' }}">
        <svg class="size-[1.25em]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polygon points="6 4 20 12 6 20 6 4"></polygon>
        </svg>
        <span class="dock-label font-semibold">{{ __('Lessons') }}</span>
    </a>

    {{-- Playlists --}}
    <a href="{{ route('playlists.index') }}" class="{{ request()->routeIs('playlists.*') ? 'dock-active text-primary' : 'text-base-content/70' }}">
        <svg class="size-[1.25em]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M4 6h16M4 12h16M4 18h10"/>
        </svg>
        <span class="dock-label font-semibold">{{ __('Playlists') }}</span>
    </a>

    {{-- Categories --}}
    <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'dock-active text-primary' : 'text-base-content/70' }}">
        <svg class="size-[1.25em]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="3" width="7" height="7" rx="1.5"/>
            <rect x="14" y="3" width="7" height="7" rx="1.5"/>
            <rect x="3" y="14" width="7" height="7" rx="1.5"/>
            <rect x="14" y="14" width="7" height="7" rx="1.5"/>
        </svg>
        <span class="dock-label font-semibold">{{ __('Categories') }}</span>
    </a>

    {{-- Settings --}}
    <a href="{{ route('settings.show') }}" class="{{ request()->routeIs('settings.*') ? 'dock-active text-primary' : 'text-base-content/70' }}">
        <svg class="size-[1.25em]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="3"/>
            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
        </svg>
        <span class="dock-label font-semibold">{{ __('Settings') }}</span>
    </a>
</nav>

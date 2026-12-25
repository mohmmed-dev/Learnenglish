{{--
    Main Navbar
    -----------
    UX rules applied:
    - Desktop: brand + full navigation links visible (recognition over recall).
    - Mobile / PWA sub-pages: brand icon is replaced by an in-app Back button
      (visible at the top in PWA standalone where there is no browser back bar).
    - Guest: prominent Sign in CTA + search + settings.
    - Logged in: profile avatar opens menu (settings inside menu, not duplicated in top bar).
    - All nav controls use `nav-tap` + `data-nav-link` for instant press feedback.
--}}
@php
    $isHomePage = request()->routeIs('home');
    $homeUrl = route('home');
    $previousUrl = url()->previous();
    // Only allow same-site previous URL to avoid external redirects or self-loops.
    $backUrl = (!empty($previousUrl) && str_starts_with($previousUrl, url('/')) && $previousUrl !== url()->current())
        ? $previousUrl
        : $homeUrl;
@endphp

<header class="w-full navbar  backdrop-blur-xl sticky justify-between shadow-sm inset-x-0 top-0 z-50 border-b border-base-200/80 bg-base-100 transition-colors duration-300 dark:border-base-content/10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="navbar min-h-[4.25rem] justify-between items-center p-0 gap-3">

            {{-- Left: Brand on desktop / home; Back button on mobile + PWA sub-pages --}}
            <div class="navbar-start w-auto gap-2 lg:w-1/3">
                {{-- Desktop brand --}}
                <a
                    href="{{ $homeUrl }}"
                    data-brand-icon
                    data-nav-link
                    class="hidden lg:flex items-center gap-2.5 group min-w-0 nav-tap"
                    aria-label="{{ __('LearnEnglish Audio home') }}"
                >
                    <span class="flex h-9 w-9 sm:h-10 sm:w-10 shrink-0 items-center justify-center rounded-xl bg-linear-to-br from-[#155EEF] to-[#3b82f6] text-white shadow-md shadow-[#155EEF]/25 transition-transform duration-300 group-hover:scale-105">
                        <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H18a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3H6.5A2.5 2.5 0 0 1 4 18.5v-13Zm5 2.2v8.6L15 12 9 7.7Z"></path>
                        </svg>
                    </span>
                </a>

                {{-- Mobile / PWA: Back button instead of brand icon on sub-pages --}}
                @unless($isHomePage)
                    <a
                        href="{{ $backUrl }}"
                        data-back-button
                        data-back-fallback="{{ $homeUrl }}"
                        data-nav-link
                        class="lg:hidden btn btn-ghost btn-circle btn-sm nav-tap text-base-content hover:bg-base-200 hover:text-[#155EEF]"
                        aria-label="{{ __('Back') }}"
                        title="{{ __('Back') }}"
                    >
                        <svg class="back-arrow h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                        </svg>
                    </a>
                @endunless

                {{-- Mobile home: brand icon --}}
                @if($isHomePage)
                    <a
                        href="{{ $homeUrl }}"
                        data-brand-icon
                        data-nav-link
                        class="lg:hidden flex items-center gap-2.5 group nav-tap"
                        aria-label="{{ __('LearnEnglish Audio home') }}"
                    >
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-linear-to-br from-[#155EEF] to-[#3b82f6] text-white shadow-md shadow-[#155EEF]/25">
                            <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H18a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3H6.5A2.5 2.5 0 0 1 4 18.5v-13Zm5 2.2v8.6L15 12 9 7.7Z"></path>
                            </svg>
                        </span>
                    </a>
                @endif
            </div>

            {{-- Center: Desktop navigation only --}}
            <div class="navbar-center hidden lg:flex">
                <ul class="menu menu-horizontal gap-1 px-1 text-sm font-semibold">
                    <li><a href="{{ route('home') }}" data-nav-link class="nav-tap rounded-xl px-3.5 py-2 transition-colors {{ request()->routeIs('home') ? 'bg-[#155EEF]/10 text-[#155EEF]' : 'hover:bg-base-200 hover:text-[#155EEF]' }}">{{ __('Home') }}</a></li>
                    <li><a href="{{ route('lessons.index') }}" data-nav-link class="nav-tap rounded-xl px-3.5 py-2 transition-colors {{ request()->routeIs('lessons.*') ? 'bg-[#155EEF]/10 text-[#155EEF]' : 'hover:bg-base-200 hover:text-[#155EEF]' }}">{{ __('Lessons') }}</a></li>
                    <li><a href="{{ route('playlists.index') }}" data-nav-link class="nav-tap rounded-xl px-3.5 py-2 transition-colors {{ request()->routeIs('playlists.*') ? 'bg-[#155EEF]/10 text-[#155EEF]' : 'hover:bg-base-200 hover:text-[#155EEF]' }}">{{ __('Playlists') }}</a></li>
                    <li><a href="{{ route('categories.index') }}" data-nav-link class="nav-tap rounded-xl px-3.5 py-2 transition-colors {{ request()->routeIs('categories.*') ? 'bg-[#155EEF]/10 text-[#155EEF]' : 'hover:bg-base-200 hover:text-[#155EEF]' }}">{{ __('Categories') }}</a></li>
                </ul>
            </div>

            {{-- Right: actions --}}
            <div class="navbar-end gap-1.5 sm:gap-2 items-center">

                {{-- Search icon (always visible) --}}
                <a href="{{ route('lessons.index') }}" data-nav-link class="btn btn-ghost btn-circle btn-sm nav-tap text-base-content/75 hover:bg-base-200 hover:text-[#155EEF]" title="{{ __('Search') }}" aria-label="{{ __('Search lessons') }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </a>

                @guest
                    {{-- Guest: settings icon + clear sign-in CTA --}}
                    <a href="{{ route('settings.show') }}" data-nav-link class="btn btn-ghost btn-circle btn-sm nav-tap text-base-content/75 hover:bg-base-200 hover:text-[#155EEF]" title="{{ __('Settings') }}" aria-label="{{ __('Settings') }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </a>

                    <a href="{{ route('provider.redirect', 'google') }}" data-nav-link class="btn btn-sm nav-tap rounded-xl bg-[#155EEF] hover:bg-[#0f4fd1] text-white border-0 shadow-sm px-3 sm:px-4 gap-2" title="{{ __('Sign in with Google') }}">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#fff" fill-opacity=".9" d="M12 2a10 10 0 100 20 10 10 0 000-20zm.2 4.2c1.7 0 2.9.7 3.8 1.6l-1.5 1.5c-.6-.6-1.3-1-2.3-1-1.9 0-3.5 1.6-3.5 3.7s1.6 3.7 3.5 3.7c1.2 0 2-.5 2.5-1 .4-.4.7-1 .8-1.8H12v-2.1h5.5c.1.3.1.7.1 1.2 0 1.2-.3 2.7-1.4 3.8-1 1.1-2.4 1.8-4 1.8-3.2 0-5.8-2.6-5.8-5.8s2.6-5.6 5.8-5.6z"/>
                        </svg>
                        <span class="text-xs font-bold">{{ __('Sign in') }}</span>
                    </a>
                @endguest

                @auth
                    {{-- Logged in: profile avatar opens menu (settings lives inside menu) --}}
                    <div class="dropdown dropdown-end">
                        <label tabindex="0" class="btn btn-ghost btn-circle avatar btn-sm nav-tap ring-1 ring-base-300 dark:ring-base-content/10">
                            <div class="h-8 w-8 rounded-full bg-linear-to-br from-[#155EEF] to-[#3b82f6] text-white flex items-center justify-center font-bold text-xs">
                                {{ strtoupper(substr(auth()->user()->name ?? auth()->user()->email, 0, 1)) }}
                            </div>
                        </label>
                        <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-[60] w-56 rounded-2xl border border-base-200 bg-base-100 p-2 shadow-xl dark:border-base-content/10">
                            <li class="menu-title px-3 py-2 text-xs font-bold text-base-content/70 truncate">{{ auth()->user()->name ?? auth()->user()->email }}</li>
                            <li><a href="{{ route('settings.show') }}" data-nav-link class="nav-tap font-semibold">{{ __('Settings') }}</a></li>
                            <li><a href="{{ route('carts.index') }}" data-nav-link class="nav-tap font-semibold">{{ __('My Flashcards') }}</a></li>
                            @if(auth()->user()->is_adman)
                                <li><a href="{{ route('admin.lessons') }}" data-nav-link class="nav-tap font-semibold text-indigo-600 dark:text-indigo-400">{{ __('Admin Panel') }}</a></li>
                            @endif
                            <div class="my-1 border-t border-base-200 dark:border-base-content/10"></div>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="nav-tap w-full text-left font-semibold text-red-500">{{ __('Logout') }}</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</header>

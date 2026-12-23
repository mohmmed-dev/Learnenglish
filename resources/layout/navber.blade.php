{{--
    Component: Top Navigation Header
    Uses daisyUI 5 `navbar`, `dropdown`, `menu`, `btn`, and `avatar`.
    Supports responsive mobile menu, language switcher, theme toggle, settings link, and Google auth.
--}}
<header class="sticky top-0 z-50 border-b border-base-300/70 bg-base-100/90 backdrop-blur-xl transition-colors duration-300">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="navbar min-h-[4.25rem] justify-between items-center p-0 gap-2">
            {{-- Start: Mobile Drawer Menu + Brand Logo --}}
            <div class="navbar-start w-auto gap-1 lg:w-1/3">
                <div class="dropdown lg:hidden">
                    <label tabindex="0" class="btn btn-ghost btn-circle btn-sm" aria-label="{{ __('Open navigation menu') }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M4 6h16M4 12h16M4 18h10"></path>
                        </svg>
                    </label>
                    <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-[60] w-72 space-y-1 rounded-box border border-base-300 bg-base-100 p-3 shadow-2xl">
                        <li><a href="{{ route('home') }}" class="font-semibold {{ request()->routeIs('home') ? 'menu-active' : '' }}">{{ __('Home') }}</a></li>
                        <li><a href="{{ route('lessons.index') }}" class="font-semibold {{ request()->routeIs('lessons.*') ? 'menu-active' : '' }}">{{ __('Lessons') }}</a></li>
                        <li><a href="{{ route('playlists.index') }}" class="font-semibold {{ request()->routeIs('playlists.*') ? 'menu-active' : '' }}">{{ __('Playlists') }}</a></li>
                        <li><a href="{{ route('categories.index') }}" class="font-semibold {{ request()->routeIs('categories.*') ? 'menu-active' : '' }}">{{ __('Categories') }}</a></li>
                        <li class="mt-2 pt-2 border-t border-base-300">
                            <a href="{{ route('settings.show') }}" class="font-semibold {{ request()->routeIs('settings.*') ? 'menu-active' : '' }}">{{ __('Settings') }}</a>
                        </li>
                        @guest
                            <li class="pt-1">
                                <a href="{{ route('provider.redirect', 'google') }}" class="font-semibold">{{ __('Sign in with Google') }}</a>
                            </li>
                        @endguest
                        @auth
                            @if(auth()->user()->is_adman)
                                <li><a href="{{ route('admin.lessons') }}" class="font-semibold text-primary">{{ __('Admin Panel') }}</a></li>
                            @endif
                            <li><a href="{{ route('carts.index') }}" class="font-semibold text-warning">{{ __('My Flashcards') }}</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left font-semibold text-error">{{ __('Logout') }}</button>
                                </form>
                            </li>
                        @endauth
                    </ul>
                </div>

                {{-- Brand Mark --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group min-w-0" aria-label="{{ __('LearnEnglish Audio home') }}">
                    <span class="flex h-9 w-9 sm:h-10 sm:w-10 shrink-0 items-center justify-center rounded-xl bg-primary text-primary-content shadow-md shadow-primary/25 transition-transform duration-300 group-hover:scale-105">
                        <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H18a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3H6.5A2.5 2.5 0 0 1 4 18.5v-13Zm5 2.2v8.6L15 12 9 7.7Z"></path>
                        </svg>
                    </span>
                    <span class="truncate text-base sm:text-lg font-extrabold tracking-tight text-base-content">
                        LearnEnglish<span class="text-primary">Audio</span>
                    </span>
                </a>
            </div>

            {{-- Center: Desktop Navigation Links --}}
            <div class="navbar-center hidden lg:flex">
                <ul class="menu menu-horizontal gap-1 px-1 text-sm font-semibold">
                    <li><a href="{{ route('home') }}" class="rounded-xl px-3.5 py-2 transition-colors {{ request()->routeIs('home') ? 'bg-primary/10 text-primary' : 'hover:bg-base-200 hover:text-primary' }}">{{ __('Home') }}</a></li>
                    <li><a href="{{ route('lessons.index') }}" class="rounded-xl px-3.5 py-2 transition-colors {{ request()->routeIs('lessons.*') ? 'bg-primary/10 text-primary' : 'hover:bg-base-200 hover:text-primary' }}">{{ __('Lessons') }}</a></li>
                    <li><a href="{{ route('playlists.index') }}" class="rounded-xl px-3.5 py-2 transition-colors {{ request()->routeIs('playlists.*') ? 'bg-primary/10 text-primary' : 'hover:bg-base-200 hover:text-primary' }}">{{ __('Playlists') }}</a></li>
                    <li><a href="{{ route('categories.index') }}" class="rounded-xl px-3.5 py-2 transition-colors {{ request()->routeIs('categories.*') ? 'bg-primary/10 text-primary' : 'hover:bg-base-200 hover:text-primary' }}">{{ __('Categories') }}</a></li>
                </ul>
            </div>

            {{-- End: Quick Actions (Install PWA, Settings, Language, Theme, Auth) --}}
            <div class="navbar-end gap-1.5 sm:gap-2 items-center">
                {{-- PWA Install Button (only visible when browser offers install prompt) --}}
                <button type="button" data-pwa-install-btn onclick="installPwaApp()" class="hidden btn btn-soft btn-primary btn-xs sm:btn-sm rounded-xl gap-1.5 font-bold" title="{{ __('Install App') }}">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                    </svg>
                    <span class="hidden sm:inline">{{ __('Install App') }}</span>
                </button>

                {{-- Settings Shortcut --}}
                <a href="{{ route('settings.show') }}" class="btn btn-ghost btn-circle btn-sm text-base-content/75 hover:bg-base-200 hover:text-primary" title="{{ __('Settings') }}" aria-label="{{ __('Settings') }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </a>

                {{-- Language Switcher Dropdown --}}
                <div class="dropdown dropdown-end">
                    <label tabindex="0" class="btn btn-ghost btn-sm rounded-xl text-xs font-bold text-base-content/80 hover:bg-base-200 hover:text-primary gap-1.5" title="{{ __('Languages') }}" aria-label="{{ __('Languages') }}">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m10.5 21 5.25-11.25L21 21m-9-3h7.5M3 5.621a48.474 48.474 0 0 1 6-.371m0 0c1.12 0 2.233.038 3.334.114M9 5.25V3m3.334 2.364C11.176 10.658 7.69 15.08 3 17.502m9.334-12.138c.896.061 1.785.147 2.666.257m-4.589 8.495a18.023 18.023 0 0 1-3.827-5.802"/>
                        </svg>
                        <span class="hidden sm:inline">{{ strtoupper(app()->getLocale()) }}</span>
                    </label>
                    <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-[60] w-44 rounded-box border border-base-300 bg-base-100 p-2 shadow-xl">
                        @foreach(config('app.available_locales', []) as $code => $langInfo)
                            <li>
                                <a href="{{ route('set.locale', $code) }}" class="flex items-center justify-between rounded-xl px-3 py-2 text-xs font-semibold transition-colors {{ app()->getLocale() === $code ? 'bg-primary/10 text-primary font-bold' : 'hover:bg-base-200' }}">
                                    <span>{{ $langInfo['native'] }}</span>
                                    <span class="text-[10px] font-bold opacity-60">{{ $langInfo['short'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Theme Switcher Button --}}
                <button type="button" onclick="toggleTheme()" class="btn btn-ghost btn-circle btn-sm text-base-content/75 transition-colors hover:bg-base-200 hover:text-primary" title="{{ __('Switch theme') }}" aria-label="{{ __('Switch theme') }}">
                    <svg class="hidden h-5 w-5 text-warning dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="5"></circle>
                        <line x1="12" y1="1" x2="12" y2="3"></line>
                        <line x1="12" y1="21" x2="12" y2="23"></line>
                        <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                        <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                        <line x1="1" y1="12" x2="3" y2="12"></line>
                        <line x1="21" y1="12" x2="23" y2="12"></line>
                        <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                        <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                    </svg>
                    <svg class="block h-5 w-5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z"></path>
                    </svg>
                </button>

                {{-- Guest Sign-in Button --}}
                @guest
                    <a href="{{ route('provider.redirect', 'google') }}" class="btn btn-sm btn-outline rounded-xl border-base-300 bg-base-100 text-base-content shadow-xs flex items-center gap-2 px-3" title="{{ __('Sign in with Google') }}">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                        <span class="text-xs font-bold hidden sm:inline">{{ __('Sign in') }}</span>
                    </a>
                @endguest

                {{-- Authenticated User Menu --}}
                @auth
                    <div class="dropdown dropdown-end">
                        <label tabindex="0" class="btn btn-ghost btn-circle avatar avatar-placeholder btn-sm">
                            <div class="h-8 w-8 rounded-full bg-primary text-primary-content flex items-center justify-center font-bold text-xs">
                                {{ strtoupper(substr(auth()->user()->name ?? auth()->user()->email, 0, 1)) }}
                            </div>
                        </label>
                        <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-[60] w-56 rounded-box border border-base-300 bg-base-100 p-2 shadow-xl">
                            <li class="menu-title px-3 py-1 text-xs font-bold text-base-content/70 truncate">{{ auth()->user()->name ?? auth()->user()->email }}</li>
                            <li><a href="{{ route('settings.show') }}" class="font-semibold">{{ __('Settings') }}</a></li>
                            <li><a href="{{ route('carts.index') }}" class="font-semibold text-warning">{{ __('My Flashcards') }}</a></li>
                            @if(auth()->user()->is_adman)
                                <li><a href="{{ route('admin.lessons') }}" class="font-semibold text-primary">{{ __('Admin Panel') }}</a></li>
                            @endif
                            <div class="divider my-1"></div>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left font-semibold text-error">{{ __('Logout') }}</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</header>

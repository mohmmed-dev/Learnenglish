<header class="sticky top-0 z-50 border-b border-base-200/80 bg-base-100/90 backdrop-blur-xl transition-colors duration-300 dark:border-base-content/10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="navbar min-h-[4.5rem] justify-between items-center p-0">
            <!-- Mobile menu button -->
            <div class="navbar-start w-auto lg:hidden">
                <div class="dropdown">
                    <label tabindex="0" class="btn btn-ghost btn-circle btn-sm" aria-label="{{ __('Open navigation menu') }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M4 6h16M4 12h16M4 18h7"></path>
                        </svg>
                    </label>
                    <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-[1] w-64 space-y-1 rounded-2xl border border-base-200 bg-base-100 p-3 shadow-2xl dark:border-base-content/10">
                        <li>
                            <a href="{{ route('home') }}" class="font-semibold {{ request()->routeIs('home') ? 'active text-primary' : '' }}">
                                {{ __('Home') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('lessons.index') }}" class="font-semibold {{ request()->routeIs('lessons.*') ? 'active text-primary' : '' }}">
                                {{ __('Lessons') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('playlists.index') }}" class="font-semibold {{ request()->routeIs('playlists.*') ? 'active text-primary' : '' }}">
                                {{ __('Playlists') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('categories.index') }}" class="font-semibold {{ request()->routeIs('categories.*') ? 'active text-primary' : '' }}">
                                {{ __('Categories') }}
                            </a>
                        </li>

                        @guest
                            <li class="mt-2 pt-2 border-t border-base-200 dark:border-base-content/10">
                                <a href="{{ route('provider.redirect', 'google') }}" class="btn btn-sm bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-200 shadow-sm flex items-center justify-center gap-2">
                                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24">
                                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                                    </svg>
                                    <span class="text-xs font-bold">{{ __('Sign in with Google') }}</span>
                                </a>
                            </li>
                        @endguest

                        @auth
                            <li class="mt-2 pt-2 border-t border-base-200 dark:border-base-content/10">
                                @if(auth()->user()->is_adman)
                                    <a href="{{ route('admin.lessons') }}" class="font-semibold text-indigo-600 dark:text-indigo-400">
                                        ⚡ {{ __('Admin Panel') }}
                                    </a>
                                @endif
                                <a href="{{ route('carts.index') }}" class="font-semibold flex items-center gap-1.5 text-amber-600 dark:text-amber-400">
                                    🃏 {{ __('My Flashcards') }}
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left font-semibold text-red-500">
                                        {{ __('Logout') }}
                                    </button>
                                </form>
                            </li>
                        @endauth

                        {{-- <li class="mt-2 pt-2 border-t border-base-200 dark:border-base-content/10">
                            <span class="menu-title px-2 py-1 text-[11px] font-bold uppercase tracking-wider text-base-content/50">
                                {{ __('Languages') }}
                            </span>
                            <div class="grid grid-cols-2 gap-1.5 px-1 pt-1">
                                @foreach(config('app.available_locales', []) as $code => $langInfo)
                                    <a
                                        href="{{ route('set.locale', $code) }}"
                                        class="flex items-center justify-between rounded-xl px-2.5 py-2 text-xs font-semibold transition-colors {{ app()->getLocale() === $code ? 'bg-[#0066E6]/10 text-[#0066E6] font-bold' : 'hover:bg-base-200 text-base-content/80' }}"
                                    >
                                        <span>{{ $langInfo['native'] }}</span>
                                        <span class="badge badge-xs {{ app()->getLocale() === $code ? 'badge-primary' : 'badge-outline' }}">{{ $langInfo['short'] }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </li> --}}
                    </ul>
                </div>
            </div>

            <!-- Brand Logo -->
            {{-- <div class="flex items-center gap-2">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-linear-to-br from-[#0066E6] to-[#3385ff] text-white shadow-md shadow-[#0066E6]/25 transition-transform duration-300 group-hover:scale-105">
                        <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H18a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3H6.5A2.5 2.5 0 0 1 4 18.5v-13Zm5 2.2v8.6L15 12 9 7.7Z"></path>
                        </svg>
                    </span>
                    <span class="text-lg font-extrabold tracking-tight text-base-content">
                        LearnEnglish<span class="text-[#0066E6]">Audio</span>
                    </span>
                </a>
            </div> --}}

            <!-- Desktop Navigation -->
            <div class="navbar-center hidden lg:flex">
                <ul class="menu menu-horizontal gap-1 px-1 text-sm font-semibold">
                    <li>
                        <a href="{{ route('home') }}" class="rounded-xl px-3.5 py-2 transition-colors {{ request()->routeIs('home') ? 'bg-[#0066E6]/10 text-[#0066E6]' : 'hover:bg-base-200 hover:text-[#0066E6]' }}">
                            {{ __('Home') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('lessons.index') }}" class="rounded-xl px-3.5 py-2 transition-colors {{ request()->routeIs('lessons.*') ? 'bg-[#0066E6]/10 text-[#0066E6]' : 'hover:bg-base-200 hover:text-[#0066E6]' }}">
                            {{ __('Lessons') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('playlists.index') }}" class="rounded-xl px-3.5 py-2 transition-colors {{ request()->routeIs('playlists.*') ? 'bg-[#0066E6]/10 text-[#0066E6]' : 'hover:bg-base-200 hover:text-[#0066E6]' }}">
                            {{ __('Playlists') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('categories.index') }}" class="rounded-xl px-3.5 py-2 transition-colors {{ request()->routeIs('categories.*') ? 'bg-[#0066E6]/10 text-[#0066E6]' : 'hover:bg-base-200 hover:text-[#0066E6]' }}">
                            {{ __('Categories') }}
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Actions (Auth, Language, Theme, YouTube) -->
            <div class="navbar-end gap-2 items-center">
                <!-- Language Switcher Dropdown -->
                <div class="dropdown dropdown-end">
                    <label
                        tabindex="0"
                        class="btn btn-ghost btn-sm rounded-xl text-xs font-bold text-base-content/80 hover:bg-base-200 hover:text-[#0066E6] gap-1.5"
                        title="{{ __('Languages') }}"
                        aria-label="{{ __('Languages') }}"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m10.5 21 5.25-11.25L21 21m-9-3h7.5M3 5.621a48.474 48.474 0 0 1 6-.371m0 0c1.12 0 2.233.038 3.334.114M9 5.25V3m3.334 2.364C11.176 10.658 7.69 15.08 3 17.502m9.334-12.138c.896.061 1.785.147 2.666.257m-4.589 8.495a18.023 18.023 0 0 1-3.827-5.802"/>
                        </svg>
                        <span>{{ strtoupper(app()->getLocale()) }}</span>
                        <svg class="h-3 w-3 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                        </svg>
                    </label>
                    <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-[60] w-44 rounded-2xl border border-base-200 bg-base-100 p-2 shadow-xl dark:border-base-content/10">
                        @foreach(config('app.available_locales', []) as $code => $langInfo)
                            <li>
                                <a
                                    href="{{ route('set.locale', $code) }}"
                                    class="flex items-center justify-between rounded-xl px-3 py-2 text-xs font-semibold transition-colors {{ app()->getLocale() === $code ? 'bg-[#0066E6]/10 text-[#0066E6] font-bold' : 'hover:bg-base-200' }}"
                                >
                                    <span>{{ $langInfo['native'] }}</span>
                                    <span class="text-[10px] font-bold opacity-60">{{ $langInfo['short'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Theme Toggle -->
                <button
                    type="button"
                    onclick="toggleTheme()"
                    class="btn btn-ghost btn-circle btn-sm text-base-content/75 transition-colors hover:bg-base-200 hover:text-[#0066E6]"
                    title="{{ __('Switch between light and dark mode') }}"
                    aria-label="{{ __('Switch between light and dark mode') }}"
                >
                    <svg class="hidden h-5 w-5 text-amber-400 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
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

                <!-- Auth / Google Sign-in -->
                @guest
                    <a
                        href="{{ route('provider.redirect', 'google') }}"
                        class="btn btn-sm rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-800 shadow-sm transition-all hover:shadow dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 flex items-center gap-2 px-3"
                        title="{{ __('Sign in with Google') }}"
                    >
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                        <span class="text-xs font-bold hidden sm:inline">{{ __('Sign in') }}</span>
                    </a>
                @endguest

                @auth
                    <div class="dropdown dropdown-end">
                        <label tabindex="0" class="btn btn-ghost btn-circle avatar btn-sm">
                            <div class="h-8 w-8 rounded-full bg-linear-to-br from-[#0066E6] to-[#3385ff] text-white flex items-center justify-center font-bold text-xs">
                                {{ strtoupper(substr(auth()->user()->name ?? auth()->user()->email, 0, 1)) }}
                            </div>
                        </label>
                        <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-[1] w-52 rounded-2xl border border-base-200 bg-base-100 p-2 shadow-xl dark:border-base-content/10">
                            <li class="menu-title px-3 py-1 text-xs font-bold text-base-content/70">
                                {{ auth()->user()->name ?? auth()->user()->email }}
                            </li>
                            @if(auth()->user()->is_adman)
                                <li>
                                    <a href="{{ route('admin.lessons') }}" class="font-semibold text-indigo-600 dark:text-indigo-400">
                                        ⚡ {{ __('Admin Panel') }}
                                    </a>
                                </li>
                            @endif
                            <li>
                                <a href="{{ route('carts.index') }}" class="font-semibold text-amber-600 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-500/10">
                                    🃏 {{ __('My Flashcards') }}
                                </a>
                            </li>
                            <div class="my-1 border-t border-base-200 dark:border-base-content/10"></div>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left font-semibold text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10">
                                        {{ __('Logout') }}
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</header>

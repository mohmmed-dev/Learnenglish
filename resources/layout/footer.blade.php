{{--
    Component: Site Footer
    Automatically hidden in PWA standalone mode via `data-hide-in-pwa` wrapper in app.blade.php.
    Uses daisyUI 5 semantic colors and responsive grid layout.
--}}
<footer class="border-t border-base-300 bg-base-200/50 transition-colors duration-300">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-5">
            {{-- Brand & Mission --}}
            <div class="space-y-4 md:col-span-2">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5" aria-label="{{ __('LearnEnglish Audio home') }}">
                    <span class="text-lg font-extrabold tracking-tight text-base-content">LearnEnglish<span class="text-primary">Audio</span></span>
                </a>
                <p class="max-w-md text-sm leading-relaxed text-base-content/65">
                    {{ __('Listen to authentic English stories, conversations, and podcasts with word-for-word synchronized transcripts. Master natural pronunciation and speak with confidence every day at learnenglishaudio.com.') }}
                </p>
                <div class="flex items-center gap-3 pt-1">
                    <a href="{{ config('services.youtube.channel_url', 'https://www.youtube.com/') }}" target="_blank" rel="noopener noreferrer" class="btn btn-circle btn-sm btn-ghost hover:bg-error/10 hover:text-error transition-colors" aria-label="{{ __('Visit our YouTube channel') }}" title="YouTube">
                        <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M23.5 6.2a3 3 0 0 0-2.1-2.2C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.2c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.2A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8ZM9.5 15.6V8.4L15.8 12l-6.3 3.6Z"></path>
                        </svg>
                    </a>
                    <a href="mailto:support@learnenglishaudio.com" class="btn btn-circle btn-sm btn-ghost hover:bg-primary/10 hover:text-primary transition-colors" aria-label="{{ __('Email Us') }}" title="{{ __('Email Us') }}">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Explore Links --}}
            <div class="space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-base-content/80">{{ __('Explore') }}</h3>
                <ul class="space-y-2 text-sm text-base-content/70">
                    <li><a href="{{ route('home') }}" class="transition-colors hover:text-primary">{{ __('Home') }}</a></li>
                    <li><a href="{{ route('lessons.index') }}" class="transition-colors hover:text-primary">{{ __('All Lessons') }}</a></li>
                    <li><a href="{{ route('playlists.index') }}" class="transition-colors hover:text-primary">{{ __('Playlists & Podcasts') }}</a></li>
                    <li><a href="{{ route('categories.index') }}" class="transition-colors hover:text-primary">{{ __('Categories & Levels') }}</a></li>
                </ul>
            </div>

            {{-- About & Help Links --}}
            <div class="space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-base-content/80">{{ __('About & Help') }}</h3>
                <ul class="space-y-2 text-sm text-base-content/70">
                    <li><a href="{{ route('contact.us') }}" class="transition-colors hover:text-primary flex items-center gap-1.5"><span class="h-1.5 w-1.5 rounded-full bg-primary"></span>{{ __('Contact Us') }}</a></li>
                    <li><a href="{{ route('privacy.policy') }}" class="transition-colors hover:text-primary">{{ __('Privacy Policy') }}</a></li>
                    <li><a href="{{ route('terms.of.use') }}" class="transition-colors hover:text-primary">{{ __('Terms of Use') }}</a></li>
                    <li><a href="{{ route('settings.show') }}" class="transition-colors hover:text-primary">{{ __('Settings') }}</a></li>
                    <li>
                        <button type="button" data-notification-toggle class="transition-colors hover:text-primary text-left">
                            {{ __('Enable notifications') }}
                        </button>
                    </li>
                </ul>
            </div>

            {{-- Languages --}}
            <div class="space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-base-content/80">{{ __('Languages') }}</h3>
                <ul class="space-y-2 text-sm text-base-content/70">
                    @foreach(config('app.available_locales', []) as $code => $langInfo)
                        <li>
                            <a href="{{ route('set.locale', $code) }}" class="flex items-center gap-2 transition-colors hover:text-primary {{ app()->getLocale() === $code ? 'font-bold text-primary' : '' }}">
                                <span>{{ $langInfo['native'] }}</span>
                                @if(app()->getLocale() === $code)
                                    <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="divider my-8"></div>

        <div class="flex flex-col items-center justify-between gap-4 text-xs text-base-content/55 sm:flex-row">
            <p>
                &copy; {{ now()->year }} <span class="font-bold text-base-content">learnenglishaudio.com</span>. {{ __('All rights reserved.') }}
            </p>
            <p class="flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-primary animate-pulse"></span>
                {{ __('Master English by listening to stories and conversations every day.') }}
            </p>
        </div>
    </div>
</footer>

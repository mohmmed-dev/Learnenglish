{{--
    Partial: Media Player (top of lesson page)
    - YouTube video player only (no audio element / no TTS).
    - Compact video controls + speed + -5s/+5s quick actions.
    - IDs are used by player-scripts.js logic.
--}}
<div class="space-y-0 lg:space-y-3">
    {{-- Video / Cover: full-bleed on mobile, rounded card on desktop --}}
    <div class="overflow-hidden bg-black lg:rounded-3xl lg:border lg:border-base-300 lg:shadow-lg">
        @if($youtubeId)
            <div class="relative aspect-video w-full">
                <iframe
                    id="youtube-player"
                    src="https://www.youtube-nocookie.com/embed/{{ $youtubeId }}?rel=0&enablejsapi=1&origin={{ urlencode(request()->getSchemeAndHttpHost()) }}"
                    title="{{ $lesson->localized_title }}"
                    class="absolute inset-0 h-full w-full border-0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen
                ></iframe>
            </div>
        @elseif($lesson->image_url)
            <div class="relative aspect-video w-full">
                <img src="{{ $lesson->image_url }}" alt="{{ $lesson->localized_title }}" class="h-full w-full object-cover">
                <div class="absolute inset-0 bg-black/35"></div>
            </div>
        @else
            <div class="aspect-video w-full bg-gradient-to-br from-[#155EEF] to-[#0f3f9e] flex items-center justify-center p-6 text-white text-center">
                <div class="space-y-2">
                    <svg class="mx-auto h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z"/>
                    </svg>
                    <h3 class="text-lg sm:text-xl font-bold">{{ __('Video lesson') }}</h3>
                </div>
            </div>
        @endif
    </div>

    {{-- Compact video control bar: full width on mobile, card on desktop --}}
    <div class="border-t border-base-200 bg-base-100 p-3 sm:p-4 space-y-3 lg:rounded-3xl lg:border lg:border-base-300 lg:shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2 min-w-0">
                <button
                    type="button"
                    onclick="togglePlayPause()"
                    id="master-play-btn"
                    class="btn btn-sm btn-primary rounded-xl px-4 font-bold shadow-sm"
                >
                    <svg id="play-icon" class="h-4 w-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                        <polygon points="6 4 20 12 6 20 6 4"></polygon>
                    </svg>
                    <span id="play-text">{{ __('Play') }}</span>
                </button>

                <button type="button" onclick="skipVideo(-5)" class="btn btn-sm btn-ghost rounded-xl text-xs font-bold" title="{{ __('Rewind 5 seconds') }}">-5s</button>
                <button type="button" onclick="skipVideo(5)" class="btn btn-sm btn-ghost rounded-xl text-xs font-bold" title="{{ __('Forward 5 seconds') }}">+5s</button>
            </div>

            {{-- Three-dots menu containing playback speed, auto-follow & transcript options --}}
            <div class="dropdown dropdown-end shrink-0">
                <button
                    type="button"
                    tabindex="0"
                    class="btn btn-sm btn-ghost btn-square rounded-xl bg-base-200/80 hover:bg-base-200"
                    aria-label="{{ __('More options') }}"
                    title="{{ __('More options') }}"
                >
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="5" r="1.8" />
                        <circle cx="12" cy="12" r="1.8" />
                        <circle cx="12" cy="19" r="1.8" />
                    </svg>
                </button>
                <div tabindex="0" class="dropdown-content z-[70] mt-2 w-64 rounded-2xl border border-base-200 bg-base-100 p-3 shadow-xl space-y-3">
                    {{-- Playback speed inside the menu --}}
                    <div class="space-y-2">
                        <div class="flex items-center justify-between px-1">
                            <span class="text-xs font-bold text-base-content/75">{{ __('Playback speed') }}</span>
                            <span id="speed-current-label" class="text-xs font-bold text-primary">1x</span>
                        </div>
                        <div class="grid grid-cols-3 gap-1.5 rounded-xl bg-base-200/80 p-1">
                            <button type="button" onclick="setPlaybackSpeed(0.75, this)" class="speed-btn rounded-lg py-1.5 text-xs font-bold text-base-content/70">0.75x</button>
                            <button type="button" onclick="setPlaybackSpeed(1.0, this)" class="speed-btn rounded-lg py-1.5 text-xs font-bold bg-base-100 text-primary shadow-xs">1x</button>
                            <button type="button" onclick="setPlaybackSpeed(1.25, this)" class="speed-btn rounded-lg py-1.5 text-xs font-bold text-base-content/70">1.25x</button>
                        </div>
                    </div>

                    {{-- Auto-follow toggle inside the menu --}}
                    <label
                        class="flex items-center justify-between gap-3 cursor-pointer select-none rounded-xl bg-base-200/50 px-3 py-2.5 hover:bg-base-200/80"
                        title="{{ __('Auto-follow speech') }}"
                    >
                        <span class="text-xs font-bold text-base-content/85">{{ __('Auto-follow') }}</span>
                        <input type="checkbox" id="autoscroll-toggle" checked class="toggle toggle-sm toggle-primary" />
                    </label>

                    <div class="border-t border-base-200"></div>

                    <div class="space-y-0.5">
                        <button
                            type="button"
                            onclick="jumpToCurrentTranscriptLine()"
                            class="flex w-full items-center gap-2.5 rounded-xl px-2.5 py-2 text-xs font-semibold text-base-content hover:bg-base-200/80 text-start"
                        >
                            <svg class="h-4 w-4 text-primary shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                            </svg>
                            <span>{{ __('Go to current line') }}</span>
                        </button>
                        <button
                            type="button"
                            onclick="scrollTranscriptToTop()"
                            class="flex w-full items-center gap-2.5 rounded-xl px-2.5 py-2 text-xs font-semibold text-base-content hover:bg-base-200/80 text-start"
                        >
                            <svg class="h-4 w-4 text-primary shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5L12 3m0 0l7.5 7.5M12 3v18" />
                            </svg>
                            <span>{{ __('Back to top') }}</span>
                        </button>
                    </div>

                    <div class="border-t border-base-200"></div>

                    <div class="px-1 pt-0.5 pb-1 space-y-2">
                        <p class="text-xs font-bold text-base-content/75">{{ __('Text size') }}</p>
                        <div class="grid grid-cols-3 gap-1.5" id="transcript-font-size-group">
                            <button
                                type="button"
                                onclick="setTranscriptFontSize('small', this)"
                                data-size="small"
                                class="transcript-size-btn rounded-lg bg-base-200/70 py-1.5 text-xs font-bold text-base-content/70 hover:bg-base-200"
                            >{{ __('Small') }}</button>
                            <button
                                type="button"
                                onclick="setTranscriptFontSize('medium', this)"
                                data-size="medium"
                                class="transcript-size-btn rounded-lg bg-primary/10 py-1.5 text-xs font-bold text-primary"
                            >{{ __('Medium') }}</button>
                            <button
                                type="button"
                                onclick="setTranscriptFontSize('large', this)"
                                data-size="large"
                                class="transcript-size-btn rounded-lg bg-base-200/70 py-1.5 text-xs font-bold text-base-content/70 hover:bg-base-200"
                            >{{ __('Large') }}</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Resume learning banner (filled from localStorage progress) --}}
    <div id="resume-progress-banner" class="hidden mt-3 lg:mt-0 mx-3 sm:mx-4 lg:mx-0 rounded-2xl border border-primary/25 bg-primary/5 p-3 sm:px-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="text-xs font-bold text-primary">{{ __('Continue where you left off') }}</p>
                <p class="text-xs text-base-content/70 mt-0.5">
                    <span>{{ __('Saved position') }}: </span><span id="resume-time-text" class="font-bold tabular-nums">00:00</span>
                    <span id="resume-detail-text" class="text-base-content/55"></span>
                </p>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="resumeSavedLessonPosition()" class="btn btn-xs sm:btn-sm btn-primary rounded-xl font-bold">
                    {{ __('Resume lesson') }}
                </button>
                <button type="button" onclick="dismissResumeBanner()" class="btn btn-xs btn-ghost btn-square rounded-xl" aria-label="{{ __('Dismiss') }}" title="{{ __('Dismiss') }}">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>

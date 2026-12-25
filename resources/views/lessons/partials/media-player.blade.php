{{--
    Partial: Media Player (top of lesson page)
    - Video/cover first (requested: lesson on top)
    - Compact audio controls + speed + prev/next quick actions
    IDs are used by player-scripts.js logic.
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
                    <h3 class="text-lg sm:text-xl font-bold">{{ __('Audio lesson') }}</h3>
                </div>
            </div>
        @endif
    </div>

    {{-- Compact audio/control bar: full width on mobile, card on desktop --}}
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

                <button type="button" onclick="skipAudio(-5)" class="btn btn-sm btn-ghost rounded-xl text-xs font-bold" title="{{ __('Rewind 5 seconds') }}">-5s</button>
                <button type="button" onclick="skipAudio(5)" class="btn btn-sm btn-ghost rounded-xl text-xs font-bold" title="{{ __('Forward 5 seconds') }}">+5s</button>
            </div>

            <div class="flex items-center gap-2">
                {{-- Speed controls --}}
                <div class="flex items-center gap-1 bg-base-200 p-1 rounded-xl shrink-0">
                    <button type="button" onclick="setPlaybackSpeed(0.75, this)" class="speed-btn px-2 py-0.5 text-[11px] font-bold rounded-lg text-base-content/70">0.75x</button>
                    <button type="button" onclick="setPlaybackSpeed(1.0, this)" class="speed-btn px-2 py-0.5 text-[11px] font-bold rounded-lg bg-base-100 text-primary shadow-xs">1x</button>
                    <button type="button" onclick="setPlaybackSpeed(1.25, this)" class="speed-btn px-2 py-0.5 text-[11px] font-bold rounded-lg text-base-content/70">1.25x</button>
                </div>

                {{-- Auto-follow toggle (kept near player/transcript) --}}
                <label class="hidden sm:flex items-center gap-2 cursor-pointer select-none text-xs font-semibold text-base-content/70 bg-base-200/80 px-3 py-2 rounded-xl">
                    <input type="checkbox" id="autoscroll-toggle" checked class="checkbox checkbox-xs checkbox-primary" />
                    <span>{{ __('Auto-follow') }}</span>
                </label>
            </div>
        </div>

        @if($lesson->audio_url)
            <audio id="lesson-audio" class="w-full h-10 rounded-xl" controls preload="metadata">
                <source src="{{ $lesson->getAudioFileUrlAttribute() }}" type="audio/mpeg">
                {{ __('Your browser does not support the audio element.') }}
            </audio>
        @endif

        {{-- Active line preview --}}
        <div id="active-line-preview" class="rounded-xl border border-primary/20 bg-primary/5 px-3 py-2.5 flex items-center justify-between gap-3 text-xs font-medium text-primary">
            <div class="flex items-center gap-2 min-w-0">
                <span class="flex h-2 w-2 rounded-full bg-primary animate-pulse shrink-0"></span>
                <span id="active-line-status" class="truncate">{{ __('Play audio or tap a line to start') }}</span>
            </div>
            <span id="active-line-time" class="font-mono-ui text-[11px] shrink-0 tabular-nums">--:--</span>
        </div>

        {{-- Mobile auto-follow toggle --}}
        <label class="sm:hidden flex items-center gap-2 cursor-pointer select-none text-xs font-semibold text-base-content/70">
            <input type="checkbox" id="autoscroll-toggle-mobile" checked class="checkbox checkbox-xs checkbox-primary" />
            <span>{{ __('Auto-follow transcript') }}</span>
        </label>
    </div>
</div>

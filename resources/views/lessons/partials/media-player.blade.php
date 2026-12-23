{{--
    Partial: Media Player & Playlist Sidebar
    Sticky left column containing:
    - YouTube / Cover / Audio fallback visual
    - Audio player with playback speed controls & active sentence indicator
    - -5s / Play-Pause / +5s jump controls
    - Playlist queue (if the lesson belongs to a playlist)
--}}
<div class="lg:col-span-5 xl:col-span-5 space-y-5 lg:sticky lg:top-24">
    {{-- Video / Cover Container --}}
    <div class="overflow-hidden rounded-3xl border border-base-300 bg-slate-950 shadow-xl">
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
                <div class="absolute inset-0 bg-slate-950/40 flex items-center justify-center">
                    <span class="flex h-16 w-16 items-center justify-center rounded-full bg-base-100/95 text-primary shadow-xl">
                        <svg class="ml-1 h-8 w-8 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <polygon points="6 4 20 12 6 20 6 4"></polygon>
                        </svg>
                    </span>
                </div>
            </div>
        @else
            <div class="aspect-video w-full bg-gradient-to-br from-[#0066E6] to-[#003e8c] flex items-center justify-center p-6 text-white text-center">
                <div class="space-y-2">
                    <svg class="mx-auto h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z"/>
                    </svg>
                    <h3 class="text-xl font-bold">{{ __('Audio & Shadowing') }}</h3>
                </div>
            </div>
        @endif
    </div>

    {{-- Audio Player & Speed Controls Card --}}
    <div class="card rounded-3xl border border-base-300 bg-base-100 p-5 sm:p-6 shadow-md space-y-4">
        @if($lesson->audio_url)
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-success/15 text-success">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z"/>
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <h3 class="text-sm font-bold text-base-content truncate">{{ __('Synchronized Audio') }}</h3>
                        <p class="text-[11px] text-base-content/60 truncate">{{ __('Click any line to jump directly to it') }}</p>
                    </div>
                </div>

                {{-- Speed Controller Chips --}}
                <div class="flex items-center gap-1 bg-base-200 p-1 rounded-xl shrink-0">
                    <button type="button" onclick="setPlaybackSpeed(0.75, this)" class="speed-btn px-2 py-0.5 text-[11px] font-bold rounded-lg text-base-content/70 hover:text-base-content">0.75x</button>
                    <button type="button" onclick="setPlaybackSpeed(1.0, this)" class="speed-btn px-2 py-0.5 text-[11px] font-bold rounded-lg bg-base-100 text-primary shadow-xs">1x</button>
                    <button type="button" onclick="setPlaybackSpeed(1.25, this)" class="speed-btn px-2 py-0.5 text-[11px] font-bold rounded-lg text-base-content/70 hover:text-base-content">1.25x</button>
                </div>
            </div>

            <audio id="lesson-audio" class="w-full h-10 rounded-xl" controls preload="metadata">
                <source src="{{ $lesson->getAudioFileUrlAttribute() }}" type="audio/mpeg">
                {{ __('Your browser does not support the audio element.') }}
            </audio>

            {{-- Active Sentence Preview Bar --}}
            <div id="active-line-preview" class="rounded-2xl border border-dashed border-primary/35 bg-primary/5 p-3.5 flex items-center justify-between text-xs font-semibold text-primary">
                <div class="flex items-center gap-2 truncate">
                    <span class="flex h-2 w-2 rounded-full bg-primary animate-ping shrink-0"></span>
                    <span id="active-line-status" class="truncate">{{ __('Play audio or click a line to begin...') }}</span>
                </div>
                <span id="active-line-time" class="font-mono-ui text-[11px] shrink-0 ms-2 tabular-nums">--:--</span>
            </div>
        @endif

        {{-- Jump Controls (-5s / Play-Pause / +5s) --}}
        <div class="flex items-center justify-center gap-3 pt-1">
            <button
                type="button"
                onclick="skipAudio(-5)"
                class="btn btn-sm btn-ghost rounded-xl text-xs font-bold text-base-content/75 hover:text-primary hover:bg-primary/10 gap-1"
                title="{{ __('Rewind 5 seconds') }}"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                <span>-5s</span>
            </button>

            <button
                type="button"
                onclick="togglePlayPause()"
                id="master-play-btn"
                class="btn btn-sm btn-primary rounded-xl px-5 font-bold shadow-md shadow-primary/25"
            >
                <svg id="play-icon" class="h-4 w-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                    <polygon points="6 4 20 12 6 20 6 4"></polygon>
                </svg>
                <span id="play-text">{{ __('Play') }}</span>
            </button>

            <button
                type="button"
                onclick="skipAudio(5)"
                class="btn btn-sm btn-ghost rounded-xl text-xs font-bold text-base-content/75 hover:text-primary hover:bg-primary/10 gap-1"
                title="{{ __('Forward 5 seconds') }}"
            >
                <span>+5s</span>
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Playlist Navigation Queue --}}
    @if($lesson->playlist && $lesson->playlist->lessons->isNotEmpty())
        <div class="card rounded-3xl border border-base-300 bg-base-100 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-primary">{{ __('Playlist') }}</span>
                <span class="text-xs font-bold text-base-content/60 tabular-nums">{{ $lesson->playlist->lessons->count() }} {{ __('lessons') }}</span>
            </div>
            <h4 class="text-sm font-extrabold text-base-content mb-3 truncate">{{ $lesson->playlist->localized_name }}</h4>
            <div class="max-h-48 overflow-y-auto space-y-1.5 pe-1">
                @foreach($lesson->playlist->lessons as $plItem)
                    <a
                        href="{{ route('lessons.show', $plItem->slug) }}"
                        class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-semibold transition-colors {{ $plItem->id === $lesson->id ? 'bg-primary text-primary-content shadow-xs' : 'text-base-content/75 hover:bg-base-200' }}"
                    >
                        <span class="font-mono-ui text-[11px] opacity-70 tabular-nums">{{ $loop->iteration }}.</span>
                        <span class="truncate flex-1">{{ $plItem->localized_title }}</span>
                        @if($plItem->id === $lesson->id)
                            <span class="text-[10px] font-bold">▶</span>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>

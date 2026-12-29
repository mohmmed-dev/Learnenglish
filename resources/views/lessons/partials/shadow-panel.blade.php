{{--
    Partial: Shadowing Pronunciation Panel
    - Plays the original ONLY from YouTube (exact start..end via playSegmentRange).
    - Colors words: blue = correct, red = wrong (with heard word caption), gray dashed = not spoken.
    - Uses Web Speech API when available, with automatic MediaRecorder A/B compare fallback.
--}}
<section
    id="shadowing-root"
    class="border-t border-base-200 bg-base-100 overflow-hidden lg:rounded-3xl lg:border lg:border-base-300 lg:shadow-sm"
    aria-labelledby="shadow-panel-heading"
>
    <div class="border-b border-base-200 px-4 sm:px-5 py-3 bg-base-100/90 space-y-1.5">
        <div class="flex items-center justify-between gap-2">
            <div id="shadow-panel-heading" class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-primary">
                <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>
                {{ __('Shadowing') }}
            </div>
            <span id="shadow-position-label" class="text-[11px] font-bold text-base-content/60 tabular-nums">0 / 0</span>
        </div>
        <div class="flex items-center justify-between gap-2">
            <p class="text-xs text-base-content/55 truncate">{{ __('Listen, speak, and see which words to improve.') }}</p>
            <span id="shadow-engine-badge" class="shrink-0 rounded-lg bg-base-200 px-2 py-0.5 text-[10px] font-bold text-base-content/65">{{ __('Voice check') }}</span>
        </div>
    </div>

    <div class="p-4 sm:p-5 space-y-4">
        @if(empty($transcriptSegments))
            <p class="py-6 text-center text-sm text-base-content/65">{{ __('No transcript available for this lesson yet.') }}</p>
        @else
            {{-- Time + repeat controls --}}
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span id="shadow-segment-time" class="rounded-xl bg-base-200/70 px-2.5 py-1 text-xs font-mono-ui font-bold text-base-content/75 tabular-nums" dir="ltr">00:00</span>
                <label class="flex items-center gap-2 text-xs font-semibold text-base-content/70">
                    <span>{{ __('Repeat') }}</span>
                    <select id="shadow-repeat-select" class="select select-xs select-bordered rounded-lg font-bold" onchange="shadowClearAdvanceTimer()">
                        <option value="1">1×</option>
                        <option value="2">2×</option>
                        <option value="3">3×</option>
                    </select>
                </label>
            </div>

            {{-- Target words (dir=ltr so English word order never flips in RTL locales) --}}
            <div class="rounded-2xl border border-base-200 bg-base-200/25 p-3.5 sm:p-4">
                <div id="shadow-target-words" dir="ltr" class="flex flex-wrap justify-start items-start gap-1.5 text-left leading-relaxed"></div>

                <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 border-t border-base-200 pt-3 text-[11px] font-semibold text-base-content/65">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#155EEF]"></span>{{ __('Correct') }}
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-red-500"></span>{{ __('Wrong') }}
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2.5 w-3 border-b-2 border-dashed border-base-content/55"></span>{{ __('Not spoken') }}
                    </span>
                </div>
            </div>

            {{-- Listening status & live interim words --}}
            <div class="space-y-2 min-h-[1.5rem]">
                <p id="shadow-listening-status" class="text-xs font-semibold text-base-content/65">{{ __('Tap the mic and say the sentence in English.') }}</p>
                <p id="shadow-live-text" dir="ltr" class="hidden rounded-xl bg-primary/5 border border-primary/15 px-3 py-2 text-left text-sm font-semibold text-primary"></p>
            </div>

            {{-- Heard transcript after check --}}
            <div id="shadow-heard-box" dir="ltr" class="hidden rounded-xl border border-base-200 bg-base-100 px-3 py-2.5 text-left space-y-1">
                <p class="text-[10px] font-bold uppercase tracking-wider text-base-content/50 text-left">{{ __('What the mic heard') }}</p>
                <p id="shadow-heard-text" class="text-sm font-semibold text-base-content"></p>
            </div>

            {{-- Score card --}}
            <div id="shadow-score-card" class="hidden rounded-2xl border border-base-200 bg-base-200/30 p-3.5">
                <div class="flex items-center gap-3">
                    <span id="shadow-score-percent" class="text-2xl font-black text-[#155EEF] tabular-nums">0%</span>
                    <p id="shadow-score-message" class="text-xs font-semibold text-base-content/80 leading-relaxed"></p>
                </div>
            </div>

            {{-- MediaRecorder fallback / manual compare block --}}
            <div id="shadow-record-fallback" class="hidden rounded-2xl border border-base-200 bg-base-200/30 p-3.5 space-y-2.5">
                <p id="shadow-fallback-note" class="text-[11px] font-semibold text-base-content/65 leading-relaxed">
                    {{ __('Recording mode compares your voice with the original video and works offline.') }}
                </p>
                <div class="flex flex-wrap gap-2">
                    <button type="button" id="shadow-play-recording-btn" onclick="shadowPlayUserRecording()" disabled class="btn btn-xs rounded-xl bg-base-100 font-bold">
                        {{ __('Play my voice') }}
                    </button>
                    <button type="button" onclick="shadowCompareAB()" class="btn btn-xs btn-outline btn-primary rounded-xl font-bold">
                        {{ __('Compare A/B') }}
                    </button>
                </div>
                <div class="flex flex-wrap items-center gap-2 pt-1 border-t border-base-200">
                    <span class="text-[11px] font-semibold text-base-content/60">{{ __('Self-check') }}:</span>
                    <button type="button" onclick="markShadowSelfCheck(true)" class="btn btn-xs rounded-xl bg-[#155EEF]/10 text-[#155EEF] font-bold">
                        {{ __('I said it well') }} ✓
                    </button>
                    <button type="button" onclick="markShadowSelfCheck(false)" class="btn btn-xs rounded-xl bg-base-100 font-bold text-base-content/70">
                        {{ __('Need practice') }}
                    </button>
                </div>
            </div>

            {{-- Primary mic button --}}
            <button
                type="button"
                id="shadow-mic-btn"
                onclick="toggleShadowCapture()"
                class="btn btn-primary btn-lg w-full rounded-2xl font-bold shadow-md h-14 text-base gap-2.5"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />
                </svg>
                <span id="shadow-mic-label">{{ __('Speak the sentence') }}</span>
            </button>

            {{-- Listen actions --}}
            <div class="grid grid-cols-2 gap-2">
                <button type="button" onclick="shadowListenOriginal()" class="btn btn-sm rounded-xl bg-base-200/70 font-bold text-base-content/85 border-0">
                    <svg class="h-4 w-4 text-primary" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4"></polygon></svg>
                    {{ __('Listen only') }}
                </button>
                <button type="button" onclick="shadowListenThenSpeak()" class="btn btn-sm rounded-xl bg-primary/10 text-primary font-bold border-0">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />
                    </svg>
                    {{ __('Listen then speak') }}
                </button>
            </div>

            {{-- Previous / Next + engine switch --}}
            <div class="flex items-center justify-between gap-2 pt-1">
                <button type="button" onclick="shadowPrev()" class="btn btn-sm btn-ghost rounded-xl font-bold text-base-content/75">
                    <svg class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
                    {{ __('Previous') }}
                </button>
                <button type="button" id="shadow-engine-switch" onclick="shadowToggleEngineMode()" class="btn btn-ghost btn-xs text-[11px] text-base-content/50 font-semibold">
                    {{ __('Switch input mode') }}
                </button>
                <button type="button" onclick="shadowNext()" class="btn btn-sm btn-ghost rounded-xl font-bold text-primary">
                    {{ __('Next') }}
                    <svg class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                </button>
            </div>
        @endif
    </div>
</section>

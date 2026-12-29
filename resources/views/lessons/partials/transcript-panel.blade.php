{{--
    Partial: Transcript Panel
    - Follows the spoken line inside its own container (JS scrolls #transcript-scroll-area only).
    - Exact start/end timings + clean decoded text shared with the JSON quiz generator.
    - Inline Cloze, active-line mic shortcut & YouTube segment repeat practice.
--}}
{{-- Full-bleed on mobile, static rounded card beside player on desktop --}}
<div class="relative">
    <div class="border-t border-base-200 bg-base-100 overflow-hidden lg:rounded-3xl lg:border lg:border-base-300 lg:shadow-sm">
        {{-- Panel header --}}
        <div class="border-b border-base-200 px-4 sm:px-5 py-3 bg-base-100/90 space-y-2">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-primary">
                    <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>
                    {{ __('Transcript') }}
                </div>
                <div class="flex items-center gap-1.5">
                    <button
                        type="button"
                        id="cloze-toggle-btn"
                        onclick="toggleTranscriptCloze()"
                        class="btn btn-xs rounded-xl border-base-300 bg-base-200/60 font-bold text-base-content/80"
                        aria-pressed="false"
                    >
                        {{ __('Hide keywords') }}
                    </button>
                    <button
                        type="button"
                        id="cloze-reveal-all-btn"
                        onclick="revealAllTranscriptCloze()"
                        class="hidden btn btn-xs btn-ghost rounded-xl text-primary font-bold"
                    >
                        {{ __('Reveal all') }}
                    </button>
                </div>
            </div>
            <p class="text-xs text-base-content/55 truncate">{{ __('Tap a line to jump. Select text to translate.') }}</p>
        </div>

        @php
            $segments = !empty($transcriptSegments)
                ? $transcriptSegments
                : \App\Services\TranscriptQuizGenerator::normalizeTranscript($transcriptLines ?? []);
            $formatSeconds = function ($seconds) {
                $total = max(0, (int) floor((float) $seconds));
                $mins = intdiv($total, 60);
                $secs = $total % 60;
                return sprintf('%02d:%02d', $mins, $secs);
            };
        @endphp

        @if(!empty($segments))
            {{-- Segment loop status banners --}}
            <div id="loop-running-banner" class="hidden border-b border-primary/15 bg-primary/5 px-4 py-2 flex items-center justify-between gap-2 text-xs">
                <span class="font-semibold text-primary">
                    {{ __('Repeating segment...') }} <span id="loop-remaining-label" class="tabular-nums font-bold"></span>
                </span>
                <button type="button" onclick="stopSegmentLoopAndPlay()" class="btn btn-xs btn-ghost text-primary rounded-lg">{{ __('Stop') }}</button>
            </div>
            <div id="loop-turn-banner" class="hidden border-b border-primary/20 bg-primary/10 px-4 py-3 space-y-2">
                <p class="text-xs font-bold text-primary">{{ __('Your turn! Say the sentence out loud.') }}</p>
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" onclick="loopTurnToMic()" class="btn btn-xs btn-primary rounded-xl font-bold">
                        {{ __('Speak now') }}
                    </button>
                    <button type="button" onclick="resumeVideoAfterLoop()" class="btn btn-xs rounded-xl bg-base-100 font-bold">
                        {{ __('Continue video') }}
                    </button>
                </div>
            </div>

            {{--
                Internal scroll container:
                - max height tuned for mobile so player + transcript fit the screen.
                - JS auto-follow scrolls this container only, in sync with the video line.
            --}}
            <div
                id="transcript-scroll-area"
                class="space-y-2 p-3 sm:p-4 max-h-[45dvh] sm:max-h-[56vh] lg:max-h-[calc(100vh-9rem)] overflow-y-auto overscroll-contain"
            >
                @foreach($segments as $index => $item)
                    @php
                        $lineId = $item['id'] ?? ($index + 1);
                        $start = (float) ($item['start'] ?? 0);
                        $end = (float) ($item['end'] ?? 0);
                        $text = $item['text'] ?? '';
                        $cleanStart = $formatSeconds($start);
                    @endphp
                    <div
                        id="line-{{ $index }}"
                        class="transcript-item group relative flex items-start gap-3 rounded-xl border border-transparent bg-base-200/35 px-3 py-2.5 sm:px-3.5 sm:py-3 transition-all duration-200 hover:bg-base-200/70 cursor-pointer"
                        data-index="{{ $index }}"
                        data-id="{{ $lineId }}"
                        data-start="{{ $start }}"
                        data-end="{{ $end }}"
                        data-text="{{ strtolower($text) }}"
                        data-full-text="{{ $text }}"
                        onclick="jumpToLine({{ $index }}, {{ $start }})"
                    >
                        {{-- Line number / time --}}
                        <div class="flex flex-col items-center shrink-0 pt-0.5 min-w-[2.25rem] gap-1">
                            <span class="line-badge font-mono-ui inline-flex h-7 min-w-7 items-center justify-center rounded-lg bg-base-300/70 px-1.5 text-[10px] font-semibold text-base-content/70 transition-all group-hover:bg-primary group-hover:text-primary-content tabular-nums">
                                {{ $cleanStart }}
                            </span>
                            <span class="shadow-score-badge hidden rounded-md px-1 py-0.5 text-[9px] font-bold tabular-nums" data-shadow-for="{{ $lineId }}"></span>
                        </div>

                        {{-- Text --}}
                        <div class="flex-1 min-w-0">
                            <p class="sentence-text text-[13px] sm:text-[15px] leading-6 sm:leading-7 text-base-content/90 transition-colors">
                                {{ $text }}
                            </p>

                            {{-- Active-line quick actions (mic + segment repeat), shown only on the active line --}}
                            <div class="active-line-actions items-center flex-wrap gap-2 pt-2" onclick="event.stopPropagation()">
                                <button
                                    type="button"
                                    onclick="openShadowingAt({{ $index }})"
                                    class="inline-flex items-center gap-1.5 rounded-xl bg-primary text-primary-content px-2.5 py-1.5 text-[11px] font-bold shadow-xs hover:opacity-90"
                                >
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />
                                    </svg>
                                    <span>{{ __('Speak the sentence') }}</span>
                                </button>
                                <button
                                    type="button"
                                    onclick="startSegmentLoopPractice({{ $index }})"
                                    class="inline-flex items-center gap-1.5 rounded-xl bg-base-100 border border-base-300 px-2.5 py-1.5 text-[11px] font-bold text-base-content/80 hover:border-primary/40 hover:text-primary"
                                >
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                                    </svg>
                                    <span>{{ __('Repeat and pause') }}</span>
                                </button>
                            </div>
                        </div>

                        {{-- Save to flashcards action --}}
                        <div class="flex items-center gap-0.5 shrink-0 opacity-80 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity" onclick="event.stopPropagation()">
                            <button
                                type="button"
                                onclick="saveSentenceToFlashcards(this, this.closest('.transcript-item').dataset.fullText)"
                                class="btn btn-ghost btn-circle btn-xs sm:btn-sm hover:bg-primary/10 hover:text-primary"
                                title="{{ __('Save') }}"
                                aria-label="{{ __('Save to Flashcards') }}"
                            >
                                <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 3H7a2 2 0 00-2 2v16l7-3 7 3V5a2 2 0 00-2-2z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-8 text-center">
                <p class="text-sm font-semibold text-base-content">{{ __('No transcript available for this lesson yet.') }}</p>
            </div>
        @endif
    </div>
</div>

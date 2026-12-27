{{--
    Partial: Transcript Panel
    - Follows the spoken line inside its own container (JS scrolls #transcript-scroll-area only).
    - Exact start/end timings + clean decoded text shared with the JSON quiz generator.
--}}
{{-- Full-bleed on mobile, static rounded card beside player on desktop --}}
<div class="relative">
    <div class="border-t border-base-200 bg-base-100 overflow-hidden lg:rounded-3xl lg:border lg:border-base-300 lg:shadow-sm">
        {{-- Panel header --}}
        <div class="flex items-center justify-between gap-3 border-b border-base-200 px-4 sm:px-5 py-3 bg-base-100/90">
            <div class="min-w-0">
                <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-primary">
                    <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>
                    {{ __('Transcript') }}
                </div>
                <p class="text-xs text-base-content/55 mt-0.5 truncate">{{ __('Tap a line to jump. Select text to translate.') }}</p>
            </div>

            {{-- Transcript search --}}
            <label class="input input-bordered input-xs sm:input-sm w-36 sm:w-56 rounded-xl bg-base-200/40 focus-within:border-primary focus-within:outline-none">
                <svg class="h-3.5 w-3.5 text-base-content/40 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <input
                    type="text"
                    id="transcript-search"
                    placeholder="{{ __('Search...') }}"
                    class="w-full text-xs"
                    onkeyup="filterTranscript()"
                    aria-label="{{ __('Search transcript') }}"
                />
            </label>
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
            {{--
                Internal scroll container:
                - max height tuned for mobile so player + transcript fit the screen.
                - JS auto-follow scrolls this container only, in sync with the video line.
            --}}
            <div
                id="transcript-scroll-area"
                class="space-y-2 p-3 sm:p-4 max-h-[45dvh] sm:max-h-[56vh] lg:max-h-[calc(100vh-9rem)] overflow-y-auto overscroll-contain scroll-smooth"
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
                        onclick="jumpToLine({{ $index }}, {{ $start }})"
                    >
                        {{-- Line number / time --}}
                        <div class="flex flex-col items-center shrink-0 pt-0.5 min-w-[2.25rem]">
                            <span class="line-badge font-mono-ui inline-flex h-7 min-w-7 items-center justify-center rounded-lg bg-base-300/70 px-1.5 text-[10px] font-semibold text-base-content/70 transition-all group-hover:bg-primary group-hover:text-primary-content tabular-nums">
                                {{ $cleanStart }}
                            </span>
                        </div>

                        {{-- Text --}}
                        <div class="flex-1 min-w-0">
                            <p class="sentence-text text-[13px] sm:text-[15px] leading-6 sm:leading-7 text-base-content/90 transition-colors">
                                {{ $text }}
                            </p>
                        </div>

                        {{-- Save to flashcards action --}}
                        <div class="flex items-center gap-0.5 shrink-0 opacity-80 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity" onclick="event.stopPropagation()">
                            <button
                                type="button"
                                onclick="saveSentenceToFlashcards(this, this.closest('.transcript-item').querySelector('.sentence-text').textContent.trim())"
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

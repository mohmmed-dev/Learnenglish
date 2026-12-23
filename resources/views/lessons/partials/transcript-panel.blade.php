{{--
    Partial: Interactive Synchronized Transcript Panel
    Displays searchable, clickable transcript lines with timestamps,
    TTS playback, save-to-flashcards, and copy actions.
--}}
<div class="lg:col-span-7 xl:col-span-7 space-y-4">
    <div class="card rounded-3xl border border-base-300 bg-base-100 shadow-md p-6 sm:p-8">
        {{-- Panel Header & Search --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-base-300 pb-5">
            <div>
                <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-primary">
                    <span class="flex h-2 w-2 rounded-full bg-primary"></span>
                    {{ __('Synchronized Audio Transcript') }}
                </div>
                <h2 class="font-display text-xl sm:text-2xl font-normal text-base-content mt-1">
                    {{ __('Follow & Shadow Line-by-Line') }}
                </h2>
                <p class="text-xs text-base-content/60 mt-0.5">
                    {{ __('Text highlights and moves automatically as the audio plays. Click any line to listen and repeat.') }}
                </p>
            </div>

            {{-- Transcript Search Input --}}
            <label class="input input-bordered input-sm w-full sm:w-60 rounded-xl bg-base-200/50 focus-within:border-primary focus-within:bg-base-100 focus-within:outline-none">
                <svg class="h-4 w-4 text-base-content/40 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <input
                    type="text"
                    id="transcript-search"
                    placeholder="{{ __('Search phrases in transcript...') }}"
                    class="w-full text-xs"
                    onkeyup="filterTranscript()"
                    aria-label="{{ __('Search phrases in transcript') }}"
                />
            </label>
        </div>

        {{-- Transcript Lines Feed --}}
        @if(!empty($transcriptLines))
            <div
                id="transcript-scroll-area"
                class="space-y-3.5 mt-5 max-h-[700px] overflow-y-auto pe-2 scroll-smooth"
            >
                @foreach($transcriptLines as $index => $item)
                    @php
                        $lineIndex = $item['index'] ?? ($index + 1);
                        $start = $item['start'] ?? '';
                        $end = $item['end'] ?? '';
                        $text = $item['text'] ?? '';
                        $formatTime = function($time) {
                            if (!$time) return null;
                            $clean = preg_replace('/^00:/', '', $time);
                            return explode('.', $clean)[0];
                        };
                        $cleanStart = $formatTime($start);
                        $cleanEnd = $formatTime($end);
                    @endphp
                    <div
                        id="line-{{ $index }}"
                        class="transcript-item group relative flex items-start gap-4 rounded-2xl border-2 border-transparent bg-base-200/45 p-4 sm:p-5 transition-all duration-300 hover:bg-base-200/80 cursor-pointer"
                        data-index="{{ $index }}"
                        data-start="{{ $start }}"
                        data-end="{{ $end }}"
                        data-text="{{ strtolower($text) }}"
                        onclick="jumpToLine({{ $index }}, '{{ $start }}')"
                    >
                        {{-- Line Number Badge --}}
                        <div class="flex flex-col items-center shrink-0 pt-0.5">
                            <span class="line-badge font-mono-ui flex h-8 w-8 items-center justify-center rounded-xl bg-base-300/80 text-xs font-bold text-base-content/75 transition-all group-hover:bg-primary group-hover:text-primary-content tabular-nums">
                                {{ sprintf('%02d', $lineIndex) }}
                            </span>
                        </div>

                        {{-- Sentence Content --}}
                        <div class="flex-1 space-y-1.5">
                            @if($start)
                                <div class="flex items-center gap-2">
                                    <span dir="ltr" class="timing-pill font-mono-ui inline-flex items-center gap-1.5 rounded-lg bg-base-200 border border-base-300 px-2.5 py-1 text-xs font-medium text-base-content/80 hover:bg-primary/10 hover:text-primary hover:border-primary/30 transition-all cursor-pointer tabular-nums" title="{{ $start }} - {{ $end }}">
                                        <svg class="h-3 w-3 fill-current text-primary" viewBox="0 0 24 24" aria-hidden="true">
                                            <polygon points="6 4 20 12 6 20 6 4"></polygon>
                                        </svg>
                                        <span>{{ $cleanStart }}</span>
                                        @if($cleanEnd)
                                            <span class="opacity-40 text-[10px]">—</span>
                                            <span class="opacity-75">{{ $cleanEnd }}</span>
                                        @endif
                                    </span>

                                    {{-- Active Equalizer (visible when line is speaking) --}}
                                    <span class="active-equalizer hidden items-center gap-0.5 text-primary" aria-hidden="true">
                                        <span class="h-3 w-1 bg-primary rounded-full animate-bounce"></span>
                                        <span class="h-4 w-1 bg-primary rounded-full animate-bounce [animation-delay:0.15s]"></span>
                                        <span class="h-2 w-1 bg-primary rounded-full animate-bounce [animation-delay:0.3s]"></span>
                                    </span>
                                </div>
                            @endif

                            <p class="sentence-text text-base sm:text-xl font-medium leading-relaxed text-base-content transition-colors">
                                {{ $text }}
                            </p>
                        </div>

                        {{-- Line Action Buttons (TTS, Save, Copy) --}}
                        <div class="flex flex-col items-center gap-1 shrink-0 opacity-75 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity" onclick="event.stopPropagation()">
                            <button
                                type="button"
                                onclick="speakSentence('{{ addslashes($text) }}')"
                                class="btn btn-ghost btn-circle btn-sm hover:bg-primary/10 hover:text-primary"
                                title="{{ __('Listen to pronunciation (TTS)') }}"
                                aria-label="{{ __('Listen to pronunciation (TTS)') }}"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z"/>
                                </svg>
                            </button>
                            <button
                                type="button"
                                onclick="saveSentenceToFlashcards(this, '{{ addslashes($text) }}')"
                                class="btn btn-ghost btn-circle btn-sm hover:bg-primary/10 hover:text-primary"
                                title="{{ __('Save to Flashcards') }}"
                                aria-label="{{ __('Save to Flashcards') }}"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 3H7a2 2 0 00-2 2v16l7-3 7 3V5a2 2 0 00-2-2z"/>
                                </svg>
                            </button>
                            <button
                                type="button"
                                onclick="copyPhrase(this, '{{ addslashes($text) }}')"
                                class="btn btn-ghost btn-circle btn-sm hover:bg-primary/10 hover:text-primary"
                                title="{{ __('Copy sentence') }}"
                                aria-label="{{ __('Copy sentence') }}"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 8V6a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-2M4 8h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            {{-- Empty Transcript State --}}
            <div class="rounded-3xl border border-dashed border-base-300 p-12 text-center mt-5">
                <h3 class="text-base font-bold text-base-content">{{ __('No sentence body transcript attached') }}</h3>
                <p class="text-xs text-base-content/60 mt-1 max-w-sm mx-auto">
                    {{ __('Upload an audio file or SRT/VTT file in the admin panel to automatically generate synchronized text for this lesson.') }}
                </p>
            </div>
        @endif
    </div>
</div>

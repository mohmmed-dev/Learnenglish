{{--
    Partial: Interactive Transcript Quiz (strict JSON-driven)
    - Generated ONLY from this lesson's transcript via TranscriptQuizGenerator.
    - YouTube video is the sole media source; quiz "Play segment" seeks the video
      to the exact start/end of the source segment.
--}}
@if(!empty($transcriptSegments))
<section
    id="transcript-quiz"
    data-quiz-url="{{ $quizUrl }}"
    class="px-4 sm:px-6 lg:px-0 mt-8 sm:mt-10"
    aria-labelledby="quiz-heading"
>
    <div class="rounded-3xl border border-base-300 bg-base-100 p-4 sm:p-6 shadow-sm space-y-5">
        {{-- Header --}}
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <span class="flex h-7 w-7 items-center justify-center rounded-xl bg-primary/10 text-primary">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                        </svg>
                    </span>
                    <h2 id="quiz-heading" class="font-display text-xl sm:text-2xl font-normal text-base-content">{{ __('Transcript Quiz') }}</h2>
                </div>
                <p class="text-xs sm:text-sm text-base-content/60">{{ __('Test yourself directly from this lesson transcript and YouTube video.') }}</p>
            </div>
        </div>

        {{-- Generator controls --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 rounded-2xl bg-base-200/50 p-3 sm:p-4">
            <label class="form-control lg:col-span-2">
                <span class="label-text text-[11px] font-bold uppercase tracking-wider text-base-content/60 mb-1">{{ __('Mode') }}</span>
                <select id="quiz-mode" class="select select-bordered select-sm rounded-xl bg-base-100 text-xs font-semibold" onchange="onQuizModeChange()">
                    <option value="random">{{ __('Random') }}</option>
                    <option value="select">{{ __('Select segments') }}</option>
                </select>
            </label>

            <label class="form-control lg:col-span-2" id="quiz-count-wrap">
                <span class="label-text text-[11px] font-bold uppercase tracking-wider text-base-content/60 mb-1">{{ __('Questions') }}</span>
                <input id="quiz-count" type="number" min="1" max="30" value="5" class="input input-bordered input-sm rounded-xl bg-base-100 text-xs font-semibold" />
            </label>

            <label class="form-control lg:col-span-2">
                <span class="label-text text-[11px] font-bold uppercase tracking-wider text-base-content/60 mb-1">{{ __('Level') }}</span>
                <select id="quiz-level" class="select select-bordered select-sm rounded-xl bg-base-100 text-xs font-semibold">
                    <option value="beginner">{{ __('Beginner') }}</option>
                    <option value="intermediate">{{ __('Intermediate') }}</option>
                </select>
            </label>

            <div class="form-control lg:col-span-4">
                <span class="label-text text-[11px] font-bold uppercase tracking-wider text-base-content/60 mb-1">{{ __('Question types') }}</span>
                <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                    <label class="flex items-center gap-1 cursor-pointer"><input type="checkbox" class="checkbox checkbox-xs checkbox-primary quiz-type" value="mcq" checked /> mcq</label>
                    <label class="flex items-center gap-1 cursor-pointer"><input type="checkbox" class="checkbox checkbox-xs checkbox-primary quiz-type" value="scramble" checked /> scramble</label>
                    <label class="flex items-center gap-1 cursor-pointer"><input type="checkbox" class="checkbox checkbox-xs checkbox-primary quiz-type" value="cloze" checked /> cloze</label>
                </div>
            </div>

            <div class="flex items-end lg:col-span-2">
                <button type="button" id="quiz-generate-btn" onclick="generateQuiz()" class="btn btn-sm btn-primary rounded-xl font-bold w-full nav-tap gap-1.5">
                    <span id="quiz-generate-label">{{ __('Generate') }}</span>
                </button>
            </div>
        </div>

        {{-- Select-mode segment picker (shown only in "select" mode) --}}
        <div id="quiz-select-hint" class="hidden space-y-2 rounded-xl border border-primary/25 bg-primary/5 p-3.5">
            <p class="text-xs font-semibold text-primary">
                <span id="quiz-selected-count">0</span> {{ __('segments selected. Tick the lines below to choose exactly which segments to quiz.') }}
            </p>
            <div id="quiz-segment-picker" class="max-h-56 overflow-y-auto space-y-1.5">
                @foreach($transcriptSegments as $index => $item)
                    <label class="flex items-start gap-2.5 rounded-xl bg-base-100 px-3 py-2 text-xs cursor-pointer hover:bg-base-200/70">
                        <input
                            type="checkbox"
                            class="checkbox checkbox-xs checkbox-primary quiz-line-select mt-0.5"
                            value="{{ $item['id'] ?? ($index + 1) }}"
                            onchange="updateQuizSelection()"
                        />
                        <span class="font-mono-ui text-[11px] font-bold text-primary shrink-0 tabular-nums">{{ sprintf('%02d:%02d', intdiv((int) floor((float) $item['start']), 60), (int) floor((float) $item['start']) % 60) }}</span>
                        <span class="text-base-content/80 leading-snug">{{ $item['text'] }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- Progress --}}
        <div id="quiz-progress-wrap" class="space-y-2">
            <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] font-bold text-base-content/60">
                <span>{{ __('Question') }} <span id="quiz-index-text">1 / 0</span></span>
                <span class="flex flex-wrap items-center gap-3">
                    <span>{{ __('Correct') }}: <span id="quiz-correct-text" class="text-success">0</span></span>
                    <span>{{ __('Streak') }}: <span id="quiz-streak-text" class="text-primary">0</span></span>
                    <span id="quiz-percent-text">0%</span>
                </span>
            </div>
            <progress id="quiz-progress-bar" class="progress progress-primary h-2 w-full" value="0" max="100"></progress>
        </div>

        {{-- Active question --}}
        <div id="quiz-question-card" class="rounded-2xl border border-base-300 bg-base-200/30 p-4 sm:p-5 space-y-4"></div>

        {{-- Completion --}}
        <div id="quiz-completion" class="hidden rounded-2xl border border-success/30 bg-success/5 p-5 text-center space-y-3">
            <div class="text-2xl font-bold text-success" id="quiz-completion-percent">0%</div>
            <p id="quiz-completion-message" class="text-sm sm:text-base font-bold text-base-content"></p>
            <button type="button" onclick="restartQuiz()" class="btn btn-sm btn-primary rounded-xl font-bold nav-tap">{{ __('Try again') }}</button>
        </div>

    </div>

    <script type="application/json" id="lesson-quiz-json">{!! $initialQuizJson !!}</script>
</section>
@endif

{{--
    Partial: Guided Lesson Test Panel
    - Consumes ONLY the strict JSON from TranscriptQuizGenerator (#lesson-quiz-json).
    - Video pauses automatically at each question segment's exact `end`, shows feedback,
      then resumes (automatically on correct, on user action on wrong).
    - YouTube is the only audio/video source; replay uses exact start/end of the segment.
--}}
@php
    $guidedSegments = !empty($transcriptSegments) ? $transcriptSegments : [];
    $fmtSegTime = function ($seconds) {
        $total = max(0, (int) floor((float) $seconds));
        return sprintf('%02d:%02d', intdiv($total, 60), $total % 60);
    };
@endphp
<section
    id="transcript-quiz"
    data-quiz-url="{{ $quizUrl }}"
    class="border-t border-base-200 bg-base-100 overflow-hidden lg:rounded-3xl lg:border lg:border-base-300 lg:shadow-sm"
    aria-labelledby="guided-panel-heading"
>
    <div class="border-b border-base-200 px-4 sm:px-5 py-3 bg-base-100/90 space-y-1">
        <div id="guided-panel-heading" class="flex items-center justify-between gap-2">
            <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-primary">
                <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>
                {{ __('Guided lesson') }}
            </div>
            <span class="rounded-lg bg-primary/10 px-2 py-0.5 text-[10px] font-bold text-primary">{{ __('Auto-pause') }}</span>
        </div>
        <p class="text-xs text-base-content/55">{{ __('The video pauses automatically at key moments. Answer, then it continues.') }}</p>
    </div>

    <div class="p-4 sm:p-5 space-y-4">
        @if(empty($guidedSegments))
            <p class="py-6 text-center text-sm text-base-content/65">{{ __('No transcript available for this lesson yet.') }}</p>
        @else
            {{-- Start / Preset panel (no complex generator form) --}}
            <div id="guided-start-panel" class="space-y-4">
                <div class="space-y-2">
                    <p class="text-xs font-bold text-base-content/75">{{ __('Number of questions') }}</p>
                    <div class="grid grid-cols-2 gap-2" id="guided-preset-group">
                        <button type="button" id="guided-preset-5" onclick="setGuidedPreset(5)" class="guided-preset-chip btn btn-sm rounded-xl border-primary bg-primary/10 text-primary font-bold">
                            {{ __('5 questions') }}
                        </button>
                        <button type="button" id="guided-preset-10" onclick="setGuidedPreset(10)" class="guided-preset-chip btn btn-sm rounded-xl font-bold text-base-content/70">
                            {{ __('10 questions') }}
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-3">
                    <label for="guided-level" class="text-xs font-bold text-base-content/75">{{ __('Level') }}</label>
                    <select id="guided-level" class="select select-sm select-bordered rounded-xl bg-base-100 font-semibold text-xs">
                        <option value="beginner">{{ __('Beginner') }}</option>
                        <option value="intermediate">{{ __('Intermediate') }}</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <button type="button" onclick="startGuidedLesson(false)" class="btn btn-primary w-full rounded-2xl font-bold shadow-sm">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4"></polygon></svg>
                        {{ __('Start interactive lesson') }}
                    </button>
                    <button type="button" onclick="startGuidedLesson(true)" class="btn btn-outline btn-primary w-full rounded-2xl font-bold">
                        {{ __('Start from current position') }}
                    </button>
                    <button type="button" id="guided-resume-session-btn" onclick="resumeSavedGuidedSession()" class="hidden btn btn-sm w-full rounded-2xl bg-base-200 font-bold text-base-content">
                        {{ __('Resume saved test session') }}
                    </button>
                </div>

                <details class="rounded-2xl border border-base-200 bg-base-200/30 px-3 py-2.5">
                    <summary class="cursor-pointer select-none text-xs font-bold text-base-content/70">{{ __('Choose specific lines') }}</summary>
                    <div class="pt-3 space-y-3">
                        <p class="text-[11px] text-base-content/55">{{ __('Only selected transcript segments will be used (select mode).') }}</p>
                        <div id="quiz-segment-picker" class="max-h-44 overflow-y-auto space-y-1 pr-1">
                            @foreach($guidedSegments as $idx => $seg)
                                <label class="flex items-start gap-2 rounded-lg px-2 py-1.5 hover:bg-base-200 cursor-pointer text-xs" onclick="event.stopPropagation()">
                                    <input type="checkbox" class="quiz-line-select checkbox checkbox-xs checkbox-primary mt-0.5 shrink-0" value="{{ $seg['id'] ?? ($idx + 1) }}" />
                                    <span class="font-mono-ui text-[10px] font-bold text-primary shrink-0 pt-0.5">{{ $fmtSegTime($seg['start'] ?? 0) }}</span>
                                    <span class="text-base-content/80 line-clamp-2 leading-snug" dir="ltr">{{ $seg['text'] ?? '' }}</span>
                                </label>
                            @endforeach
                        </div>
                        <p id="guided-select-message" class="hidden text-xs font-semibold text-warning"></p>
                        <button type="button" onclick="quizSelectedGuided()" class="btn btn-sm btn-primary w-full rounded-xl font-bold">
                            {{ __('Start test with selected lines') }}
                        </button>
                    </div>
                </details>
            </div>

            {{-- Active guided session --}}
            <div id="guided-session-panel" class="hidden space-y-4">
                <div id="quiz-progress-wrap" class="space-y-2 rounded-2xl bg-base-200/40 p-3">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] font-bold text-base-content/75">
                        <span id="quiz-index-text">0 / 0</span>
                        <span class="flex items-center gap-3">
                            <span class="text-success"><span id="quiz-correct-text">0</span> ✓</span>
                            <span class="text-primary">{{ __('Streak') }}: <span id="quiz-streak-text">0</span></span>
                            <span id="quiz-percent-text">0%</span>
                        </span>
                    </div>
                    <progress id="quiz-progress-bar" class="progress progress-primary h-2 w-full" value="0" max="100"></progress>
                    <div class="flex items-center justify-between pt-0.5">
                        <button type="button" onclick="playGuidedSegment()" class="btn btn-ghost btn-xs text-primary font-bold rounded-lg">
                            <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4"></polygon></svg>
                            {{ __('Replay segment') }}
                        </button>
                        <button type="button" onclick="endGuidedSession()" class="btn btn-ghost btn-xs text-base-content/60 font-bold rounded-lg">{{ __('End test') }}</button>
                    </div>
                </div>

                {{-- Waiting for next segment's `end` (video is playing) --}}
                <div id="guided-waiting-card" class="hidden rounded-2xl border border-primary/20 bg-primary/5 p-4 text-center space-y-3">
                    <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-2xl bg-primary/10 text-primary">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z" />
                        </svg>
                    </div>
                    <div class="space-y-1">
                        <p id="guided-waiting-title" class="text-sm font-bold text-base-content">{{ __('Listen to the video...') }}</p>
                        <p id="guided-waiting-text" class="text-xs text-base-content/65">{{ __('The video will pause automatically for the next question.') }}</p>
                    </div>
                    <div class="flex flex-wrap items-center justify-center gap-2">
                        <button type="button" id="guided-waiting-resume-btn" onclick="resumeGuidedPlayback()" class="hidden btn btn-sm btn-primary rounded-xl font-bold">{{ __('Resume guided video') }}</button>
                        <button type="button" onclick="showGuidedQuestionNow()" class="btn btn-sm rounded-xl bg-base-100 font-bold text-base-content">{{ __('Show question now') }}</button>
                    </div>
                </div>

                {{-- Active question card (populated from strict JSON fields) --}}
                <div id="quiz-question-card" class="hidden space-y-4"></div>

                {{-- Completion --}}
                <div id="quiz-completion" class="hidden rounded-2xl border border-base-200 bg-base-200/30 p-5 text-center space-y-3">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-primary/10 text-primary text-xl font-black" id="quiz-completion-percent">0%</div>
                    <p id="quiz-completion-message" class="text-sm font-bold text-base-content leading-relaxed"></p>
                    <p id="quiz-completion-stats" class="text-xs text-base-content/60 font-semibold"></p>
                    <div class="flex flex-wrap items-center justify-center gap-2 pt-1">
                        <button type="button" onclick="restartGuidedLesson()" class="btn btn-sm btn-primary rounded-xl font-bold">{{ __('Try again') }}</button>
                        <button type="button" onclick="backToTranscriptAfterGuided()" class="btn btn-sm rounded-xl bg-base-100 font-bold">{{ __('Back to transcript') }}</button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
<script type="application/json" id="lesson-quiz-json">{!! $initialQuizJson !!}</script>

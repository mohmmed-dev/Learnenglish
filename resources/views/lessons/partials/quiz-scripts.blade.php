{{--
    Partial: Guided Lesson Test Controller
    - Strict JSON only (TranscriptQuizGenerator). No TTS/audio files: YouTube only.
    - Video plays naturally and pauses at each question's exact `end` timestamp.
    - Correct answer -> feedback + auto resume after a short pause.
    - Wrong answer -> feedback + explanation + retry or manual continue.
--}}
@push('scripts')
<script>
    const GUIDED_I18N = {
        typeMcq: @json(__('Multiple choice')),
        typeScramble: @json(__('Word order')),
        typeCloze: @json(__('Fill in the blank')),
        listenSegment: @json(__('Replay segment')),
        checkAnswer: @json(__('Check answer')),
        continue: @json(__('Continue')),
        continueVideo: @json(__('Continue video')),
        tryAgain: @json(__('Try again')),
        yourAnswer: @json(__('Your answer')),
        correctAnswer: @json(__('Correct answer')),
        chooseOptionFirst: @json(__('Choose an option first.')),
        buildSentenceFirst: @json(__('Arrange the words to build the sentence.')),
        typeWordFirst: @json(__('Type the missing word first.')),
        clearing: @json(__('Clear')),
        clear: @json(__('Clear')),
        tapWordsHint: @json(__('Tap the words below in the correct order.')),
        missingWordHint: @json(__('Type the missing word from the segment.')),
        listenHint: @json(__('Listen to the video...')),
        waitingNextAt: @json(__('Next question at')),
        autoResuming: @json(__('Correct! Resuming the video...')),
        selectAtLeastOne: @json(__('Please select at least one transcript line.')),
        selectUnavailable: @json(__('Could not load questions for these lines offline. Try the interactive lesson button.')),
        questionOf: @json(__('Question')),
        of: @json('/'),
        resumeVideoBtn: @json(__('Resume guided video')),
        pausedMsg: @json(__('Guided auto-pause is paused. The video continues normally until you resume it.')),
        listenHintShort: @json(__('Listen carefully — the video will pause automatically for your question.')),
        loading: @json(__('Preparing questions...')),
        correctLabel: @json(__('Correct')),
        streakLabel: @json(__('Streak')),
    };

    const quizRoot = document.getElementById('transcript-quiz');
    let initialQuizData = {};
    try {
        initialQuizData = JSON.parse(document.getElementById('lesson-quiz-json')?.textContent || '{}') || {};
    } catch (e) {
        initialQuizData = {};
    }

    // quizData keeps the exact generator root structure (mode, progress_schema, progress, questions, completion_messages).
    let quizData = JSON.parse(JSON.stringify(initialQuizData || {}));
    let guidedQueue = [];
    let guidedIndex = 0;
    let guidedResults = [];
    let guidedProgress = { total: 0, current_index: 0, correct_count: 0, streak: 0, percent: 0 };
    let guidedState = 'idle'; // idle | playing | answering | paused | complete
    let guidedPreset = 5;
    let guidedLastStartFromCurrent = false;
    let guidedDraft = '';
    let guidedDraftOrder = [];
    let guidedQuestionSolved = false;
    let guidedAutoTimer = null;
    let guidedReplayPausedVideo = false;

    function normalizeQuizAnswer(value) {
        let text = String(value || '');
        const textarea = document.createElement('textarea');
        textarea.innerHTML = text;
        text = textarea.value;
        text = text.toLowerCase()
            .replace(/[‘’`]/g, "'")
            .replace(/[^\p{L}\p{N}\s']/gu, ' ')
            .replace(/\s+/g, ' ')
            .trim();
        return text;
    }

    function guidedAnswersEqual(a, b) {
        return normalizeQuizAnswer(a).replace(/'/g, '') === normalizeQuizAnswer(b).replace(/'/g, '');
    }

    function escapeQuizHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function setGuidedPreset(n) {
        guidedPreset = n === 10 ? 10 : 5;
        const b5 = document.getElementById('guided-preset-5');
        const b10 = document.getElementById('guided-preset-10');
        [
            [b5, guidedPreset === 5],
            [b10, guidedPreset === 10],
        ].forEach(([btn, active]) => {
            if (!btn) return;
            btn.classList.toggle('border-primary', active);
            btn.classList.toggle('bg-primary/10', active);
            btn.classList.toggle('text-primary', active);
            btn.classList.toggle('text-base-content/70', !active);
        });
    }

    function clearGuidedAutoTimer() {
        if (guidedAutoTimer) clearTimeout(guidedAutoTimer);
        guidedAutoTimer = null;
    }

    function syncGuidedProgress() {
        const total = guidedQueue.length;
        const correctCount = guidedResults.filter(r => r && r.correct === true).length;
        guidedProgress.total = total;
        guidedProgress.current_index = Math.max(0, Math.min(total, guidedIndex));
        guidedProgress.correct_count = correctCount;
        guidedProgress.percent = total > 0 ? Math.round((correctCount / total) * 100) : 0;

        // Mirror exact fields into BOTH progress_schema and progress of quizData.
        quizData.progress_schema = Object.assign({}, guidedProgress);
        quizData.progress = Object.assign({}, guidedProgress);
        quizData.questions = guidedQueue;

        const idxText = document.getElementById('quiz-index-text');
        const corrText = document.getElementById('quiz-correct-text');
        const streakText = document.getElementById('quiz-streak-text');
        const pctText = document.getElementById('quiz-percent-text');
        const bar = document.getElementById('quiz-progress-bar');
        const shownIndex = guidedState === 'complete' ? total : (total > 0 ? guidedIndex + 1 : 0);

        if (idxText) idxText.textContent = shownIndex + ' ' + GUIDED_I18N.of + ' ' + total;
        if (corrText) corrText.textContent = String(correctCount);
        if (streakText) streakText.textContent = String(guidedProgress.streak || 0);
        if (pctText) pctText.textContent = guidedProgress.percent + '%';
        if (bar) {
            bar.max = Math.max(1, total);
            bar.value = guidedState === 'complete' ? total : guidedIndex;
        }
    }

    function persistGuidedSession(extra = {}) {
        if (guidedState === 'idle' || !guidedQueue.length) return;
        const prev = readLessonProgress().guidedSession || {};
        saveLessonProgressPatch({
            guidedSession: Object.assign({}, prev, {
                questions: guidedQueue,
                index: guidedIndex,
                progress: Object.assign({}, guidedProgress),
                results: guidedResults,
                guidedState: guidedState,
                savedAt: Date.now(),
            }, extra)
        });
        updateGuidedResumeButton();
    }

    function updateGuidedResumeButton() {
        const btn = document.getElementById('guided-resume-session-btn');
        if (!btn) return;
        const saved = readLessonProgress().guidedSession;
        const canResume = saved && Array.isArray(saved.questions) && saved.questions.length > 0 && saved.progress && saved.progress.correct_count !== undefined && (saved.guidedState !== 'complete');
        btn.classList.toggle('hidden', !canResume);
        if (canResume) {
            btn.textContent = @json(__('Resume saved test session')) + ' (' + Math.min(saved.questions.length, (Number(saved.index) || 0) + 1) + '/' + saved.questions.length + ')';
        }
    }

    function poolQuestions() {
        return Array.isArray(initialQuizData.questions) ? initialQuizData.questions.filter(q => q && Number.isFinite(Number(q.end))) : [];
    }

    function buildGuidedUrl(params) {
        const base = quizRoot?.getAttribute('data-quiz-url') || '';
        if (!base) return '';
        const url = new URL(base, window.location.origin);
        url.searchParams.set('mode', params.mode || 'random');
        if (params.mode === 'select') {
            (params.target_items || []).forEach((id) => url.searchParams.append('target_items[]', String(id)));
        } else {
            url.searchParams.set('target_items', String(params.target_items || 10));
        }
        (params.allowed_types || ['mcq', 'scramble', 'cloze']).forEach((t) => url.searchParams.append('allowed_types[]', t));
        url.searchParams.set('learner_level', params.learner_level || 'beginner');
        return url.toString();
    }

    async function fetchServerQuiz(params) {
        const url = buildGuidedUrl(params);
        if (!url) return null;
        try {
            const resp = await fetch(url, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
            if (!resp.ok) return null;
            const data = await resp.json();
            return (data && Array.isArray(data.questions) && data.questions.length) ? data : null;
        } catch (e) {
            return null; // Offline or DB unavailable -> embedded strict JSON remains our source.
        }
    }

    async function startGuidedLesson(fromCurrent = false) {
        guidedLastStartFromCurrent = Boolean(fromCurrent);
        clearGuidedAutoTimer();
        if (typeof clearActiveSegmentLoop === 'function') clearActiveSegmentLoop();

        const levelSelect = document.getElementById('guided-level');
        const level = levelSelect?.value === 'intermediate' ? 'intermediate' : 'beginner';
        let pool = poolQuestions().slice();
        let now = 0;
        try { now = ytPlayer && typeof ytPlayer.getCurrentTime === 'function' ? (Number(ytPlayer.getCurrentTime()) || 0) : 0; } catch (e) {}

        if (pool.length === 0 || (fromCurrent && !pool.some(q => Number(q.end) > now + 0.5))) {
            const fetched = await fetchServerQuiz({ mode: 'random', target_items: 10, learner_level: level });
            if (fetched) {
                initialQuizData = fetched;
                pool = fetched.questions.slice();
                if (fetched.completion_messages) quizData.completion_messages = fetched.completion_messages;
            }
        }

        if (level === 'intermediate') {
            const richer = pool.filter(q => String(q.correct_answer || '').length >= 4);
            if (richer.length >= 3) pool = richer;
        }

        let selected;
        if (fromCurrent) {
            const upcoming = pool.filter(q => Number(q.end) > now + 0.5).sort((a, b) => Number(a.start) - Number(b.start));
            selected = upcoming.slice(0, guidedPreset);
            if (!selected.length) selected = pool.slice().sort((a, b) => Number(a.start) - Number(b.start)).slice(0, guidedPreset);
        } else {
            selected = pool.slice(0, guidedPreset).sort((a, b) => Number(a.start) - Number(b.start));
        }

        if (!selected.length) return;
        quizData.mode = 'random';

        const seekFromCurrent = fromCurrent && selected.length && now >= Number(selected[0].start) - 6 && now < Number(selected[0].end);
        launchGuidedQueue(selected, seekFromCurrent ? { keepCurrentTime: now } : { seekToStart: true });
        switchLessonMode('test');
    }

    async function quizSelectedGuided() {
        const ids = Array.from(document.querySelectorAll('.quiz-line-select:checked')).map(cb => String(cb.value));
        const msg = document.getElementById('guided-select-message');
        if (msg) msg.classList.add('hidden');
        if (!ids.length) {
            if (msg) { msg.textContent = GUIDED_I18N.selectAtLeastOne; msg.classList.remove('hidden'); }
            return;
        }

        let selected = poolQuestions().filter(q => ids.includes(String(q.source_segment_id)));
        const foundIds = new Set(selected.map(q => String(q.source_segment_id)));
        const missingIds = ids.filter(id => !foundIds.has(String(id)));

        if (missingIds.length) {
            const fetched = await fetchServerQuiz({ mode: 'select', target_items: missingIds });
            if (fetched && Array.isArray(fetched.questions)) {
                const extras = fetched.questions.filter(q => missingIds.includes(String(q.source_segment_id)));
                selected = selected.concat(extras);
                if (!selected.length) selected = fetched.questions.slice();
                quizData.mode = 'select';
            }
        }
        if (selected.length) {
            quizData.mode = 'select';
        }

        if (!selected.length) {
            if (msg) { msg.textContent = GUIDED_I18N.selectUnavailable; msg.classList.remove('hidden'); }
            return;
        }

        selected = selected.sort((a, b) => Number(a.start) - Number(b.start));
        clearGuidedAutoTimer();
        if (typeof clearActiveSegmentLoop === 'function') clearActiveSegmentLoop();
        launchGuidedQueue(selected, { seekToStart: true });
        switchLessonMode('test');
    }

    function launchGuidedQueue(questions, opts = {}) {
        guidedQueue = questions.map(q => JSON.parse(JSON.stringify(q)));
        guidedIndex = 0;
        guidedResults = [];
        guidedProgress = { total: guidedQueue.length, current_index: 0, correct_count: 0, streak: 0, percent: 0 };
        guidedQuestionSolved = false;
        guidedReplayPausedVideo = false;

        document.getElementById('guided-start-panel')?.classList.add('hidden');
        document.getElementById('guided-session-panel')?.classList.remove('hidden');
        document.getElementById('quiz-completion')?.classList.add('hidden');
        document.getElementById('quiz-question-card')?.classList.add('hidden');
        document.getElementById('guided-waiting-card')?.classList.remove('hidden');

        syncGuidedProgress();
        guidedState = 'playing';
        renderGuidedWaitingCard();
        persistGuidedSession({ guidedState: 'playing', wasAnswering: false });

        const q0 = guidedQueue[0];
        if (ytPlayer && typeof ytPlayer.seekTo === 'function' && q0) {
            const target = typeof opts.keepCurrentTime === 'number' ? opts.keepCurrentTime : Math.max(0, Number(q0.start) - 5);
            ytPlayer.seekTo(target, true);
            ytPlayer.playVideo();
        }
    }

    // Called from the single persistent player ticker (player-scripts).
    window.guidedTick = function(now) {
        if (guidedState !== 'playing' || lessonMode !== 'test') return;
        if (typeof activeSegmentLoop !== 'undefined' && activeSegmentLoop) return;
        const q = guidedQueue[guidedIndex];
        if (!q) { finishGuidedLesson(); return; }

        // User manually seeked forward past one or more question windows: catch up cleanly.
        if (Number(now) > Number(q.end) + 2.5) {
            while (guidedIndex < guidedQueue.length && Number(guidedQueue[guidedIndex].end) <= Number(now) + 0.4) {
                guidedIndex++;
            }
            syncGuidedProgress();
            if (guidedIndex >= guidedQueue.length) {
                finishGuidedLesson();
            } else {
                renderGuidedWaitingCard();
                persistGuidedSession({ wasAnswering: false });
            }
            return;
        }

        // Auto-pause at the exact `end` of the current question's segment.
        if (Number(now) >= Number(q.end) - 0.08) {
            try { ytPlayer?.pauseVideo(); } catch (e) {}
            openGuidedQuestion();
        }
    };

    function renderGuidedWaitingCard() {
        const card = document.getElementById('guided-waiting-card');
        if (!card) return;
        const q = guidedQueue[guidedIndex];
        const textEl = document.getElementById('guided-waiting-text');
        const resumeBtn = document.getElementById('guided-waiting-resume-btn');
        const isPausedGuided = guidedState === 'paused' || guidedReplayPausedVideo;

        if (textEl && q) {
            textEl.textContent = isPausedGuided
                ? GUIDED_I18N.pausedMsg
                : (GUIDED_I18N.waitingNextAt + ' ' + formatSeconds(q.end) + ' · ' + GUIDED_I18N.listenHintShort);
        }
        if (resumeBtn) resumeBtn.classList.toggle('hidden', !isPausedGuided);
    }

    function resumeGuidedPlayback() {
        guidedReplayPausedVideo = false;
        if (guidedState !== 'paused' && guidedState !== 'playing') return;
        guidedState = 'playing';
        document.getElementById('guided-waiting-card')?.classList.remove('hidden');
        renderGuidedWaitingCard();
        persistGuidedSession({ guidedState: 'playing', wasAnswering: false });

        if (ytPlayer && typeof ytPlayer.playVideo === 'function') {
            try {
                const q = guidedQueue[guidedIndex];
                const now = Number(ytPlayer.getCurrentTime()) || 0;
                if (q && now >= Number(q.end) - 0.25) {
                    ytPlayer.seekTo(Math.max(0, Number(q.start) - 2), true);
                }
            } catch (e) {}
            ytPlayer.playVideo();
        }
    }

    function showGuidedQuestionNow() {
        if (guidedState !== 'playing' && guidedState !== 'paused') return;
        clearGuidedAutoTimer();
        try { ytPlayer?.pauseVideo(); } catch (e) {}
        openGuidedQuestion();
    }

    function openGuidedQuestion() {
        clearGuidedAutoTimer();
        guidedState = 'answering';
        guidedReplayPausedVideo = false;
        guidedQuestionSolved = false;
        guidedDraft = '';
        guidedDraftOrder = [];

        syncGuidedProgress();
        persistGuidedSession({ guidedState: 'answering', wasAnswering: true });

        document.getElementById('guided-start-panel')?.classList.add('hidden');
        document.getElementById('guided-session-panel')?.classList.remove('hidden');
        document.getElementById('guided-waiting-card')?.classList.add('hidden');
        document.getElementById('quiz-completion')?.classList.add('hidden');
        const card = document.getElementById('quiz-question-card');
        if (card) card.classList.remove('hidden');

        renderGuidedQuestionCard();
    }

    function renderGuidedPromptHtml(q) {
        const raw = escapeQuizHtml(q.prompt_masked || '');
        return raw.replace(/_{2,}/g, '<span class="inline-block min-w-[3rem] border-b-2 border-primary align-baseline mx-0.5"></span>');
    }

    function renderGuidedQuestionCard(hintMessage = '') {
        const card = document.getElementById('quiz-question-card');
        const q = guidedQueue[guidedIndex];
        if (!card || !q) return;

        const typeLabel = q.type === 'mcq' ? GUIDED_I18N.typeMcq : (q.type === 'scramble' ? GUIDED_I18N.typeScramble : GUIDED_I18N.typeCloze);
        let bodyHtml = '';

        if (q.type === 'mcq') {
            const opts = Array.isArray(q.options) ? q.options : [];
            bodyHtml = `
                <p dir="ltr" class="rounded-2xl bg-base-200/45 px-4 py-3 text-left text-base sm:text-lg font-bold text-base-content leading-relaxed">${renderGuidedPromptHtml(q)}</p>
                <div id="guided-options-wrap" class="space-y-2">
                    ${opts.map((opt, i) => `
                        <button type="button" data-opt-index="${i}" onclick="selectGuidedMcq(${i})" dir="ltr" class="guided-mcq-btn w-full text-left rounded-2xl border-2 border-base-200 bg-base-100 px-4 py-3 text-sm sm:text-base font-semibold text-base-content transition-colors hover:border-primary/40">
                            ${escapeQuizHtml(opt)}
                        </button>
                    `).join('')}
                </div>`;
        } else if (q.type === 'scramble') {
            bodyHtml = `
                <p class="text-xs text-base-content/65 font-semibold">${GUIDED_I18N.tapWordsHint}</p>
                <div id="guided-scramble-chosen" dir="ltr" class="flex flex-wrap items-center gap-1.5 min-h-[3.2rem] rounded-2xl border-2 border-dashed border-primary/35 bg-primary/5 p-2.5 text-left"></div>
                <div id="guided-scramble-bank" dir="ltr" class="flex flex-wrap gap-2 text-left">
                    ${(Array.isArray(q.tokens) ? q.tokens : []).map((tok, i) => `
                        <button type="button" data-token-index="${i}" onclick="addGuidedToken(${i})" class="guided-bank-token btn btn-sm rounded-xl bg-base-200/80 hover:bg-primary/10 hover:text-primary font-bold border border-base-300 px-3">${escapeQuizHtml(tok)}</button>
                    `).join('')}
                </div>
                <div class="text-end">
                    <button type="button" onclick="clearGuidedScramble()" class="btn btn-ghost btn-xs text-base-content/60 font-bold">${GUIDED_I18N.clear}</button>
                </div>`;
        } else {
            bodyHtml = `
                <p dir="ltr" class="rounded-2xl bg-base-200/45 px-4 py-3 text-left text-base sm:text-lg font-bold text-base-content leading-relaxed">${renderGuidedPromptHtml(q)}</p>
                <input
                    type="text"
                    id="guided-cloze-input"
                    dir="ltr"
                    autocomplete="off"
                    autocapitalize="off"
                    autocorrect="off"
                    spellcheck="false"
                    placeholder="${escapeQuizHtml(GUIDED_I18N.missingWordHint)}"
                    class="input input-bordered w-full rounded-2xl text-left font-bold"
                    oninput="guidedDraft=this.value"
                    onkeydown="if(event.key==='Enter'){event.preventDefault();checkGuidedAnswer();}"
                />`;
        }

        card.innerHTML = `
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <span class="rounded-xl bg-primary/10 px-2.5 py-1 text-[11px] font-bold text-primary">${typeLabel}</span>
                    <span class="text-[11px] font-mono-ui font-semibold text-base-content/55 tabular-nums" dir="ltr">${formatSeconds(q.start)} – ${formatSeconds(q.end)}</span>
                </div>
                <button type="button" onclick="playGuidedSegment()" class="btn btn-xs rounded-xl bg-base-200/80 font-bold text-base-content/80">
                    <svg class="h-3.5 w-3.5 text-primary" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4"></polygon></svg>
                    ${GUIDED_I18N.listenSegment}
                </button>
            </div>
            ${bodyHtml}
            <p id="guided-inline-hint" class="${hintMessage ? '' : 'hidden'} text-xs font-bold text-warning">${escapeQuizHtml(hintMessage)}</p>
            <div id="guided-feedback" class="hidden space-y-2.5"></div>
            <div class="flex items-center gap-2 pt-1" id="guided-question-actions">
                <button type="button" id="guided-check-btn" onclick="checkGuidedAnswer()" class="btn btn-primary flex-1 rounded-2xl font-bold">${GUIDED_I18N.checkAnswer}</button>
            </div>
        `;

        if (q.type === 'scramble') renderGuidedScramble();
        if (q.type === 'cloze') setTimeout(() => document.getElementById('guided-cloze-input')?.focus(), 50);
    }

    function selectGuidedMcq(index) {
        if (guidedQuestionSolved) return;
        const q = guidedQueue[guidedIndex];
        if (!q || !Array.isArray(q.options) || !q.options[index]) return;
        guidedDraft = String(q.options[index]);
        document.querySelectorAll('.guided-mcq-btn').forEach((btn) => {
            const selected = Number(btn.getAttribute('data-opt-index')) === index;
            btn.classList.toggle('border-primary', selected);
            btn.classList.toggle('bg-primary/10', selected);
            btn.classList.toggle('border-base-200', !selected);
        });
    }

    function addGuidedToken(origIndex) {
        if (guidedQuestionSolved || guidedDraftOrder.includes(origIndex)) return;
        guidedDraftOrder.push(origIndex);
        renderGuidedScramble();
    }

    function removeGuidedToken(origIndex) {
        if (guidedQuestionSolved) return;
        guidedDraftOrder = guidedDraftOrder.filter(i => i !== origIndex);
        renderGuidedScramble();
    }

    function clearGuidedScramble() {
        if (guidedQuestionSolved) return;
        guidedDraftOrder = [];
        renderGuidedScramble();
    }

    function renderGuidedScramble() {
        const q = guidedQueue[guidedIndex];
        if (!q) return;
        const tokens = Array.isArray(q.tokens) ? q.tokens : [];
        const chosenWrap = document.getElementById('guided-scramble-chosen');
        if (chosenWrap) {
            chosenWrap.innerHTML = guidedDraftOrder.length
                ? guidedDraftOrder.map(i => `<button type="button" onclick="removeGuidedToken(${i})" class="btn btn-xs sm:btn-sm rounded-lg bg-primary text-primary-content font-bold">${escapeQuizHtml(tokens[i])}</button>`).join('')
                : `<span class="text-xs text-base-content/40 font-medium px-1">${GUIDED_I18N.tapWordsHint}</span>`;
        }
        document.querySelectorAll('.guided-bank-token').forEach((btn) => {
            const idx = Number(btn.getAttribute('data-token-index'));
            btn.classList.toggle('hidden', guidedDraftOrder.includes(idx));
        });
    }

    function playGuidedSegment() {
        const q = guidedQueue[guidedIndex];
        if (!q) return;
        if (typeof clearActiveSegmentLoop === 'function') clearActiveSegmentLoop();
        playSegmentRange(q.start, q.end, {
            loops: 1,
            onDone: () => {
                if (guidedState === 'playing') {
                    guidedReplayPausedVideo = true;
                    renderGuidedWaitingCard();
                }
            }
        });
    }

    function checkGuidedAnswer() {
        if (guidedQuestionSolved || guidedState !== 'answering') return;
        const q = guidedQueue[guidedIndex];
        if (!q) return;

        let userAnswer = '';
        if (q.type === 'mcq') {
            userAnswer = guidedDraft;
            if (!userAnswer) return renderInlineGuidedHint(GUIDED_I18N.chooseOptionFirst);
        } else if (q.type === 'scramble') {
            const tokens = Array.isArray(q.tokens) ? q.tokens : [];
            if (!guidedDraftOrder.length) return renderInlineGuidedHint(GUIDED_I18N.buildSentenceFirst);
            userAnswer = guidedDraftOrder.map(i => tokens[i]).join(' ');
        } else {
            const input = document.getElementById('guided-cloze-input');
            userAnswer = (input?.value || guidedDraft || '').trim();
            if (!userAnswer) return renderInlineGuidedHint(GUIDED_I18N.typeWordFirst);
        }

        renderInlineGuidedHint('');
        const isCorrect = guidedAnswersEqual(userAnswer, q.correct_answer);
        guidedQuestionSolved = isCorrect;
        if (!isCorrect) guidedQuestionSolved = false;

        guidedResults[guidedIndex] = { question_id: q.question_id, source_segment_id: q.source_segment_id, correct: isCorrect, user_answer: userAnswer };
        if (isCorrect) guidedProgress.streak = (Number(guidedProgress.streak) || 0) + 1;
        else guidedProgress.streak = 0;

        syncGuidedProgress();
        persistGuidedSession({ guidedState: 'answering', wasAnswering: true });

        lockGuidedInputs(isCorrect, userAnswer);
        showGuidedFeedback(isCorrect, userAnswer, q);
    }

    function renderInlineGuidedHint(text) {
        const el = document.getElementById('guided-inline-hint');
        if (!el) return;
        el.textContent = text;
        el.classList.toggle('hidden', !text);
    }

    function lockGuidedInputs(isCorrect, userAnswer) {
        const q = guidedQueue[guidedIndex];
        document.querySelectorAll('.guided-mcq-btn').forEach((btn) => {
            const idx = Number(btn.getAttribute('data-opt-index'));
            const val = String(q?.options?.[idx] ?? '');
            btn.disabled = true;
            if (guidedAnswersEqual(val, q?.correct_answer)) {
                btn.classList.remove('border-base-200', 'border-primary', 'bg-primary/10');
                btn.classList.add('border-success', 'bg-success/10');
            } else if (userAnswer && guidedAnswersEqual(val, userAnswer) && !isCorrect) {
                btn.classList.remove('border-primary', 'bg-primary/10');
                btn.classList.add('border-error', 'bg-error/10');
            }
        });
        document.querySelectorAll('.guided-bank-token').forEach(b => { b.disabled = true; b.classList.add('pointer-events-none'); });
        document.querySelectorAll('#guided-scramble-chosen button').forEach(b => { b.disabled = true; b.classList.add('pointer-events-none'); });
        const input = document.getElementById('guided-cloze-input');
        if (input) input.disabled = true;
        const checkBtn = document.getElementById('guided-check-btn');
        if (checkBtn) checkBtn.classList.add('hidden');
    }

    function showGuidedFeedback(isCorrect, userAnswer, q) {
        const box = document.getElementById('guided-feedback');
        const actions = document.getElementById('guided-question-actions');
        if (!box || !actions) return;

        box.classList.remove('hidden');
        const explanation = String(q.explanation_short || '').split(' | ').map(s => s.trim()).filter(Boolean).map(s => `<p>${escapeQuizHtml(s)}</p>`).join('');

        if (isCorrect) {
            box.innerHTML = `
                <div class="rounded-2xl border border-success/30 bg-success/10 p-3.5 space-y-1 text-success">
                    <p class="text-sm font-bold">✓ ${escapeQuizHtml(q.feedback?.on_correct || '')}</p>
                </div>`;
            actions.innerHTML = `<button type="button" onclick="continueGuidedAfterAnswer()" class="btn btn-success flex-1 rounded-2xl font-bold text-white">${GUIDED_I18N.continueVideo}</button>`;
            const capturedIndex = guidedIndex;
            guidedAutoTimer = setTimeout(() => {
                if (guidedIndex === capturedIndex && guidedState === 'answering' && lessonMode === 'test') {
                    continueGuidedAfterAnswer();
                }
            }, 2600);
        } else {
            box.innerHTML = `
                <div class="rounded-2xl border border-error/30 bg-error/10 p-3.5 space-y-2 text-base-content">
                    <p class="text-sm font-bold text-error">✗ ${escapeQuizHtml(q.feedback?.on_wrong || '')}</p>
                    <div class="text-xs space-y-1 font-semibold">
                        <p><span class="text-base-content/60">${GUIDED_I18N.yourAnswer}:</span> <span dir="ltr" class="font-bold">${escapeQuizHtml(userAnswer)}</span></p>
                        <p><span class="text-base-content/60">${GUIDED_I18N.correctAnswer}:</span> <span dir="ltr" class="font-bold text-primary">${escapeQuizHtml(q.correct_answer)}</span></p>
                    </div>
                    ${explanation ? `<div class="text-xs text-base-content/75 leading-relaxed space-y-1 pt-1 border-t border-error/15">${explanation}</div>` : ''}
                </div>`;
            actions.innerHTML = `
                <button type="button" onclick="retryGuidedQuestion()" class="btn btn-outline btn-primary flex-1 rounded-2xl font-bold">${GUIDED_I18N.tryAgain}</button>
                <button type="button" onclick="continueGuidedAfterAnswer()" class="btn btn-primary flex-1 rounded-2xl font-bold">${GUIDED_I18N.continueVideo}</button>
            `;
        }
    }

    function retryGuidedQuestion() {
        if (guidedState !== 'answering') return;
        clearGuidedAutoTimer();
        renderGuidedQuestionCard();
    }

    function continueGuidedAfterAnswer() {
        clearGuidedAutoTimer();
        if (guidedState !== 'answering' && guidedState !== 'paused') return;
        if (typeof clearActiveSegmentLoop === 'function') clearActiveSegmentLoop();

        guidedIndex++;
        let now = 0;
        try { now = Number(ytPlayer?.getCurrentTime()) || 0; } catch (e) {}
        // Skip any questions whose segment window was already passed.
        while (guidedIndex < guidedQueue.length && Number(guidedQueue[guidedIndex].end) <= now + 1.0) {
            guidedIndex++;
        }

        guidedQuestionSolved = false;
        syncGuidedProgress();

        if (guidedIndex >= guidedQueue.length) {
            finishGuidedLesson();
            return;
        }

        document.getElementById('quiz-question-card')?.classList.add('hidden');
        document.getElementById('guided-waiting-card')?.classList.remove('hidden');
        guidedState = 'playing';
        renderGuidedWaitingCard();
        persistGuidedSession({ guidedState: 'playing', wasAnswering: false });

        if (lessonMode === 'test') {
            try { ytPlayer?.playVideo(); } catch (e) {}
        } else {
            guidedState = 'paused';
            renderGuidedWaitingCard();
        }
    }

    function finishGuidedLesson() {
        clearGuidedAutoTimer();
        guidedState = 'complete';
        syncGuidedProgress();
        try { ytPlayer?.pauseVideo(); } catch (e) {}

        persistGuidedSession({ guidedState: 'complete', wasAnswering: false });
        saveLessonProgressPatch({ quizCompleted: true, lastQuizPercent: guidedProgress.percent });
        updateGuidedResumeButton();

        document.getElementById('quiz-question-card')?.classList.add('hidden');
        document.getElementById('guided-waiting-card')?.classList.add('hidden');
        const done = document.getElementById('quiz-completion');
        done?.classList.remove('hidden');

        const pct = guidedProgress.percent;
        const msg = pct >= 80
            ? (quizData.completion_messages?.high || '')
            : (pct >= 50 ? (quizData.completion_messages?.mid || '') : (quizData.completion_messages?.low || ''));

        const pctEl = document.getElementById('quiz-completion-percent');
        const msgEl = document.getElementById('quiz-completion-message');
        const statsEl = document.getElementById('quiz-completion-stats');
        if (pctEl) pctEl.textContent = pct + '%';
        if (msgEl) msgEl.textContent = msg;
        if (statsEl) statsEl.textContent = GUIDED_I18N.correctLabel + ': ' + guidedProgress.correct_count + ' ' + GUIDED_I18N.of + ' ' + guidedQueue.length;
    }

    function endGuidedSession() {
        clearGuidedAutoTimer();
        if (typeof clearActiveSegmentLoop === 'function') clearActiveSegmentLoop();
        guidedState = 'idle';
        guidedQueue = [];
        saveLessonProgressPatch({ guidedSession: null });
        updateGuidedResumeButton();

        document.getElementById('guided-session-panel')?.classList.add('hidden');
        document.getElementById('guided-start-panel')?.classList.remove('hidden');
        document.getElementById('quiz-completion')?.classList.add('hidden');
        document.getElementById('quiz-question-card')?.classList.add('hidden');
    }

    function restartGuidedLesson() {
        startGuidedLesson(guidedLastStartFromCurrent);
    }

    function backToTranscriptAfterGuided() {
        switchLessonMode('transcript');
    }

    function resumeSavedGuidedSession() {
        const saved = readLessonProgress().guidedSession;
        if (!saved || !Array.isArray(saved.questions) || !saved.questions.length) return;

        clearGuidedAutoTimer();
        if (typeof clearActiveSegmentLoop === 'function') clearActiveSegmentLoop();

        guidedQueue = saved.questions;
        guidedIndex = Math.max(0, Math.min(guidedQueue.length, Number(saved.index) || 0));
        guidedResults = Array.isArray(saved.results) ? saved.results : [];
        guidedProgress = Object.assign({ total: guidedQueue.length, current_index: guidedIndex, correct_count: 0, streak: 0, percent: 0 }, saved.progress || {});
        quizData.mode = quizData.mode || 'random';
        quizData.completion_messages = initialQuizData.completion_messages || quizData.completion_messages || {};

        document.getElementById('guided-start-panel')?.classList.add('hidden');
        document.getElementById('guided-session-panel')?.classList.remove('hidden');
        switchLessonMode('test');

        syncGuidedProgress();
        const q = guidedQueue[guidedIndex];
        if (saved.guidedState === 'answering' && q && lessonMode === 'test') {
            try {
                if (ytPlayer && typeof ytPlayer.seekTo === 'function') {
                    ytPlayer.seekTo(Math.max(0, Number(q.start) - 1), true);
                    ytPlayer.pauseVideo();
                }
            } catch (e) {}
            openGuidedQuestion();
            return;
        }

        document.getElementById('quiz-completion')?.classList.add('hidden');
        document.getElementById('quiz-question-card')?.classList.add('hidden');
        document.getElementById('guided-waiting-card')?.classList.remove('hidden');
        guidedState = 'paused';
        renderGuidedWaitingCard();
        if (q && ytPlayer && typeof ytPlayer.seekTo === 'function') {
            try { ytPlayer.seekTo(Math.max(0, Number(q.start) - 3), true); ytPlayer.pauseVideo(); } catch (e) {}
        }
    }

    // Pause guided auto-pause when the learner leaves the Test tab (video keeps playing normally).
    window.addEventListener('lesson-mode-change', (event) => {
        const mode = event.detail?.mode;
        if (mode !== 'test') {
            clearGuidedAutoTimer();
            if (guidedState === 'playing') {
                guidedState = 'paused';
                renderGuidedWaitingCard();
                persistGuidedSession({ guidedState: 'paused', wasAnswering: false });
            }
        }
    });

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) clearGuidedAutoTimer();
    });

    updateGuidedResumeButton();
</script>
@endpush

{{--
    Partial: Interactive Transcript Quiz Scripts
    Consumes the strict JSON produced by TranscriptQuizGenerator and updates
    progress_schema locally while keeping YouTube as the only media source.
--}}
@push('scripts')
<script>
    const quizRoot = document.getElementById('transcript-quiz');
    let quizData = null;
    let quizProgress = null;
    let quizResults = {};
    let quizDraft = '';
    let quizDraftTokens = [];
    let quizLoading = false;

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

    function escapeQuizHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function initQuiz() {
        if (!quizRoot) return;
        const raw = document.getElementById('lesson-quiz-json');
        try {
            quizData = JSON.parse(raw?.textContent || '{}');
        } catch (_) {
            quizData = { mode: 'random', progress_schema: { total: 0, current_index: 0, correct_count: 0, streak: 0, percent: 0 }, questions: [], completion_messages: {} };
        }
        quizProgress = { ...(quizData.progress_schema || quizData.progress || {}) };
        quizResults = {};
        renderQuiz();
        onQuizModeChange();
    }

    function onQuizModeChange() {
        if (!quizRoot) return;
        const mode = document.getElementById('quiz-mode').value;
        document.getElementById('quiz-select-hint').classList.toggle('hidden', mode !== 'select');
        document.getElementById('quiz-count-wrap').classList.toggle('hidden', mode === 'select');
        updateQuizSelection();
    }

    function updateQuizSelection() {
        const checked = document.querySelectorAll('.quiz-line-select:checked').length;
        const counter = document.getElementById('quiz-selected-count');
        if (counter) counter.textContent = String(checked);
    }

    async function generateQuiz() {
        if (!quizRoot || quizLoading) return;
        const mode = document.getElementById('quiz-mode').value;
        const types = Array.from(document.querySelectorAll('.quiz-type:checked')).map(el => el.value);
        if (types.length === 0) return;

        const params = new URLSearchParams();
        params.set('mode', mode);
        params.set('learner_level', document.getElementById('quiz-level').value);
        types.forEach(type => params.append('allowed_types[]', type));

        if (mode === 'select') {
            document.querySelectorAll('.quiz-line-select:checked').forEach(el => params.append('target_items[]', el.value));
            if (document.querySelectorAll('.quiz-line-select:checked').length === 0) return;
        } else {
            const count = Math.max(1, Math.min(30, parseInt(document.getElementById('quiz-count').value, 10) || 5));
            params.set('target_items', String(count));
        }

        quizLoading = true;
        const label = document.getElementById('quiz-generate-label');
        const originalLabel = label.textContent;
        label.textContent = '...';

        try {
            const response = await fetch(`${quizRoot.dataset.quizUrl}?${params.toString()}`, {
                headers: { 'Accept': 'application/json' }
            });
            if (!response.ok) return;
            quizData = await response.json();
            quizProgress = { ...(quizData.progress_schema || quizData.progress || {}) };
            quizResults = {};
            quizDraft = '';
            quizDraftTokens = [];
            renderQuiz();
        } catch (_) {
            // Keep the existing quiz on network errors.
        } finally {
            quizLoading = false;
            label.textContent = originalLabel;
        }
    }

    function renderQuiz() {
        if (!quizRoot || !quizData) return;
        const questions = quizData.questions || [];
        const total = questions.length;
        const index = Math.min(Math.max(0, Number(quizProgress.current_index) || 0), total);

        document.getElementById('quiz-index-text').textContent = `${Math.min(index + 1, total)} / ${total}`;
        document.getElementById('quiz-correct-text').textContent = String(quizProgress.correct_count || 0);
        document.getElementById('quiz-streak-text').textContent = String(quizProgress.streak || 0);
        document.getElementById('quiz-percent-text').textContent = `${Math.round(quizProgress.percent || 0)}%`;

        const answeredCount = Object.keys(quizResults).length;
        document.getElementById('quiz-progress-bar').value = total ? Math.round((answeredCount / total) * 100) : 0;

        const completion = document.getElementById('quiz-completion');
        const card = document.getElementById('quiz-question-card');
        const progressWrap = document.getElementById('quiz-progress-wrap');

        if (total === 0) {
            card.innerHTML = `<p class="text-sm font-semibold text-base-content/60 text-center">${escapeQuizHtml(@json(__('No questions could be generated from this transcript.')))}</p>`;
            completion.classList.add('hidden');
            return;
        }

        if (index >= total) {
            card.classList.add('hidden');
            progressWrap.classList.add('hidden');
            completion.classList.remove('hidden');
            const percent = Math.round((quizProgress.correct_count / total) * 100);
            const messages = quizData.completion_messages || {};
            document.getElementById('quiz-completion-percent').textContent = `${percent}%`;
            document.getElementById('quiz-completion-message').textContent =
                percent >= 80 ? (messages.high || '') : percent >= 50 ? (messages.mid || '') : (messages.low || '');
            return;
        }

        card.classList.remove('hidden');
        progressWrap.classList.remove('hidden');
        completion.classList.add('hidden');
        renderQuestion(questions[index], index, total);
    }

    function renderQuestion(q, index, total) {
        const card = document.getElementById('quiz-question-card');
        const result = quizResults[q.question_id];
        const answered = Boolean(result);
        const timeLabel = `${formatSeconds(q.start)} – ${formatSeconds(q.end)}`;
        const timeExact = `${q.start} – ${q.end}`;

        let body = '';
        if (q.type === 'mcq') {
            const options = (q.options || []).map(option => {
                const selected = !answered && quizDraft === option ? 'btn-primary text-primary-content' : 'bg-base-100 hover:bg-base-200';
                const correct = answered && normalizeQuizAnswer(option) === normalizeQuizAnswer(q.correct_answer);
                const stateClass = answered ? (correct ? 'btn-success text-success-content' : 'bg-base-100 opacity-70') : selected;
                return `<button type="button" class="btn btn-sm justify-start rounded-xl font-semibold text-left ${stateClass}" ${answered ? 'disabled' : ''} onclick="selectQuizOption(this, ${JSON.stringify(option).replace(/"/g, '&quot;')})">${escapeQuizHtml(option)}</button>`;
            }).join('');
            body = `<div class="grid grid-cols-1 sm:grid-cols-2 gap-2">${options}</div>`;
        } else if (q.type === 'scramble') {
            if (!answered) {
                const used = new Set(quizDraftTokens);
                const tokenButtons = (q.tokens || []).map((token, i) =>
                    `<button type="button" class="btn btn-sm rounded-xl bg-base-100 font-semibold" ${used.has(i) ? 'disabled opacity-35' : ''} onclick="addQuizToken(${i})">${escapeQuizHtml(token)}</button>`
                ).join('');
                const chosen = quizDraftTokens.map(i =>
                    `<button type="button" class="btn btn-xs btn-primary rounded-lg font-bold" onclick="removeQuizToken()">${escapeQuizHtml(q.tokens[i])} ×</button>`
                ).join('');
                body = `
                    <div class="flex flex-wrap gap-2">${tokenButtons}</div>
                    <div class="rounded-xl border border-dashed border-primary/40 bg-base-100 p-2.5 min-h-[2.75rem] flex flex-wrap items-center gap-1.5">
                        ${chosen || `<span class="text-xs text-base-content/40">${escapeQuizHtml(@json(__('Tap tokens in order')))}</span>`}
                    </div>`;
            } else {
                body = `<div class="rounded-xl bg-base-100 p-3 text-sm font-bold text-base-content">${escapeQuizHtml(q.correct_answer)}</div>`;
            }
        } else {
            body = answered
                ? `<div class="rounded-xl bg-base-100 p-3 text-sm font-bold text-base-content">${escapeQuizHtml(q.correct_answer)}</div>`
                : `<input id="quiz-cloze-input" type="text" autocomplete="off" spellcheck="false" placeholder="${escapeQuizHtml(@json(__('Type the missing word')))}" class="input input-bordered input-md rounded-xl bg-base-100 w-full text-sm font-semibold" onkeydown="if(event.key==='Enter'){event.preventDefault();checkQuizAnswer();}" />`;
        }

        let feedbackHtml = '';
        if (answered) {
            const ok = result.correct;
            feedbackHtml = `
                <div class="rounded-xl border ${ok ? 'border-success/35 bg-success/10' : 'border-warning/35 bg-warning/10'} p-3.5 space-y-1.5">
                    <p class="text-xs sm:text-sm font-bold ${ok ? 'text-success' : 'text-warning'}">${escapeQuizHtml(ok ? q.feedback?.on_correct : q.feedback?.on_wrong)}</p>
                    <p class="text-xs leading-relaxed text-base-content/75">${escapeQuizHtml(q.explanation_short)}</p>
                    ${!ok ? `<p class="text-[11px] font-semibold text-base-content/55">${escapeQuizHtml(@json(__('Your answer:')))} ${escapeQuizHtml(result.userAnswer || '—')}</p>` : ''}
                </div>`;
        }

        const canCheck = answered ? false : (q.type === 'cloze' ? false : q.type === 'scramble' ? quizDraftTokens.length === (q.tokens || []).length : Boolean(quizDraft));
        const navHtml = `
            <div class="flex items-center justify-between gap-2 pt-1">
                <button type="button" class="btn btn-sm btn-ghost rounded-xl font-bold" ${index === 0 ? 'disabled' : ''} onclick="moveQuiz(-1)">${escapeQuizHtml(@json(__('Previous')))}</button>
                <div class="flex items-center gap-2">
                    ${answered ? `<button type="button" class="btn btn-sm btn-primary rounded-xl font-bold nav-tap" onclick="moveQuiz(1)">${index === total - 1 ? escapeQuizHtml(@json(__('Finish'))) : escapeQuizHtml(@json(__('Next')))}</button>` : `<button type="button" id="quiz-check-btn" class="btn btn-sm btn-primary rounded-xl font-bold nav-tap" onclick="checkQuizAnswer()">${escapeQuizHtml(@json(__('Check answer')))}</button>`}
                </div>
            </div>`;

        card.innerHTML = `
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <span class="badge badge-soft badge-primary badge-sm font-bold uppercase">${escapeQuizHtml(q.type)}</span>
                    <span class="text-xs font-bold text-base-content/60">#${index + 1} · ${escapeQuizHtml(q.question_id)}</span>
                </div>
                <button type="button" class="btn btn-xs btn-outline btn-primary rounded-lg font-bold gap-1 nav-tap" onclick="playLessonAt(${Number(q.start)})" title="${escapeQuizHtml(timeExact)}">
                    <svg class="h-3 w-3 fill-current" viewBox="0 0 24 24" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4"></polygon></svg>
                    <span>${escapeQuizHtml(timeLabel)}</span>
                </button>
            </div>
            <p class="text-sm sm:text-base font-bold leading-relaxed text-base-content">${escapeQuizHtml(q.prompt_masked)}</p>
            ${body}
            ${feedbackHtml}
            ${navHtml}`;

        if (q.type === 'cloze' && !answered) {
            document.getElementById('quiz-cloze-input')?.addEventListener('input', () => {
                const btn = document.getElementById('quiz-check-btn');
                if (btn) btn.disabled = !(document.getElementById('quiz-cloze-input')?.value || '').trim();
            });
            const btn = document.getElementById('quiz-check-btn');
            if (btn) btn.disabled = !canCheck;
        }
    }

    function selectQuizOption(btn, value) {
        quizDraft = value;
        document.querySelectorAll('#quiz-question-card .btn').forEach(el => {
            el.classList.remove('btn-primary', 'text-primary-content');
        });
        btn.classList.add('btn-primary', 'text-primary-content');
        const checkBtn = document.getElementById('quiz-check-btn');
        if (checkBtn) checkBtn.disabled = false;
    }

    function addQuizToken(i) {
        const q = currentQuizQuestion();
        if (!q || quizDraftTokens.length >= (q.tokens || []).length) return;
        quizDraftTokens.push(i);
        renderQuestion(q, Number(quizProgress.current_index) || 0, (quizData.questions || []).length);
    }

    function removeQuizToken() {
        const q = currentQuizQuestion();
        if (!q) return;
        quizDraftTokens.pop();
        renderQuestion(q, Number(quizProgress.current_index) || 0, (quizData.questions || []).length);
    }

    function currentQuizQuestion() {
        const questions = quizData?.questions || [];
        return questions[Number(quizProgress.current_index) || 0] || null;
    }

    function checkQuizAnswer() {
        const q = currentQuizQuestion();
        if (!q || quizResults[q.question_id]) return;

        let userAnswer = '';
        if (q.type === 'mcq') {
            userAnswer = quizDraft;
        } else if (q.type === 'scramble') {
            userAnswer = quizDraftTokens.map(i => q.tokens[i]).join(' ');
        } else {
            userAnswer = document.getElementById('quiz-cloze-input')?.value || '';
        }

        const correct = normalizeQuizAnswer(userAnswer) === normalizeQuizAnswer(q.correct_answer);
        quizResults[q.question_id] = { correct, userAnswer };
        quizProgress.correct_count = (quizProgress.correct_count || 0) + (correct ? 1 : 0);
        quizProgress.streak = correct ? (quizProgress.streak || 0) + 1 : 0;
        const total = (quizData.questions || []).length;
        quizProgress.percent = total ? Math.round((quizProgress.correct_count / total) * 100) : 0;
        if (quizData.progress) quizData.progress = { ...quizProgress };
        quizData.progress_schema = { ...quizProgress };

        quizDraft = '';
        quizDraftTokens = [];
        renderQuiz();
    }

    function moveQuiz(delta) {
        const total = (quizData?.questions || []).length;
        quizProgress.current_index = Math.min(total, Math.max(0, (Number(quizProgress.current_index) || 0) + delta));
        quizDraft = '';
        quizDraftTokens = [];
        renderQuiz();
    }

    function restartQuiz() {
        const total = (quizData?.questions || []).length;
        quizProgress = { total, current_index: 0, correct_count: 0, streak: 0, percent: 0 };
        quizResults = {};
        quizDraft = '';
        quizDraftTokens = [];
        if (quizData) {
            quizData.progress_schema = { ...quizProgress };
            quizData.progress = { ...quizProgress };
        }
        renderQuiz();
    }

    initQuiz();
</script>
@endpush

{{--
    Partial: Lesson Player Styles & JavaScript
    Handles:
    - Transcript / Test / Shadow mode switching (single persistent YouTube player)
    - Active speaking line highlight + synchronized auto-follow scroll
    - YouTube IFrame API time synchronization (video only, no audio/TTS)
    - Segment loop / repeat with pause for practice, saved progress & inline Cloze
    - Selection translation popup and flashcard saving
--}}
@push('styles')
<style>
    .active-line-actions { display: none; }
    .transcript-item.active-speaking .active-line-actions { display: flex; }
    #test-mode-panel #transcript-quiz,
    #shadow-mode-panel #shadowing-root {
        margin-top: 0;
    }
    .transcript-item.active-speaking {
        border-color: #0066E6 !important;
        background-color: rgba(0, 102, 230, 0.08) !important;
        box-shadow: 0 10px 25px -5px rgba(0, 102, 230, 0.18) !important;
        transform: scale(1.01);
    }
    [data-theme="dark"] .transcript-item.active-speaking {
        background-color: rgba(0, 102, 230, 0.22) !important;
        border-color: #3385ff !important;
    }
    .transcript-item.active-speaking .line-badge {
        background-color: #0066E6 !important;
        color: #ffffff !important;
        box-shadow: 0 4px 10px rgba(0, 102, 230, 0.35);
    }
    .transcript-item.active-speaking .sentence-text {
        color: #0066E6 !important;
        font-weight: 700 !important;
    }
    [data-theme="dark"] .transcript-item.active-speaking .sentence-text {
        color: #60a5fa !important;
    }
    #transcript-scroll-area .sentence-text {
        font-size: var(--transcript-font-size, 15px) !important;
        line-height: 1.75 !important;
    }
</style>
@endpush

@push('scripts')
<script>
    let ytPlayer = null;
    let currentActiveIndex = -1;
    let autoScrollEnabled = true;
    let lessonMode = 'transcript';

    function parseTimestampToSeconds(ts) {
        if (ts === null || ts === undefined || ts === '') return 0;
        const value = String(ts).trim();
        if (!value.includes(':')) return parseFloat(value) || 0;
        const parts = value.split(':').map(parseFloat);
        let seconds = 0;
        for (const part of parts) seconds = seconds * 60 + (isNaN(part) ? 0 : part);
        return seconds;
    }

    const transcriptItems = [];
    document.querySelectorAll('.transcript-item').forEach((el, index) => {
        const fullText = el.getAttribute('data-full-text') || el.querySelector('.sentence-text')?.textContent.trim() || el.getAttribute('data-text') || '';
        transcriptItems.push({
            element: el,
            index: index,
            id: el.getAttribute('data-id') || String(index + 1),
            start: parseTimestampToSeconds(el.getAttribute('data-start')),
            end: parseTimestampToSeconds(el.getAttribute('data-end')),
            text: fullText
        });
    });

    // Three modes sharing ONE persistent YouTube player of fixed size:
    // transcript | test (guided) | shadow (pronunciation).
    function switchLessonMode(mode) {
        lessonMode = (mode === 'test' || mode === 'shadow') ? mode : 'transcript';
        const previousMode = switchLessonMode._lastMode || 'transcript';
        switchLessonMode._lastMode = lessonMode;

        const transcriptPanel = document.getElementById('transcript-mode-panel');
        const testPanel = document.getElementById('test-mode-panel');
        const shadowPanel = document.getElementById('shadow-mode-panel');
        const playerSlot = document.getElementById('lesson-player-slot');

        if (transcriptPanel) transcriptPanel.classList.toggle('hidden', lessonMode !== 'transcript');
        if (testPanel) testPanel.classList.toggle('hidden', lessonMode !== 'test');
        if (shadowPanel) shadowPanel.classList.toggle('hidden', lessonMode !== 'shadow');

        // Never resize or move the video player across modes.
        if (playerSlot) {
            playerSlot.classList.remove('lg:col-span-5', 'lg:col-span-12');
            playerSlot.classList.add('lg:col-span-7');
        }

        [
            [document.getElementById('lesson-tab-transcript'), 'transcript'],
            [document.getElementById('lesson-tab-test'), 'test'],
            [document.getElementById('lesson-tab-shadow'), 'shadow'],
        ].forEach(([tab, key]) => {
            if (!tab) return;
            const active = lessonMode === key;
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
            tab.classList.toggle('text-[#155EEF]', active);
            tab.classList.toggle('bg-[#155EEF]/8', active);
            tab.classList.toggle('text-base-content/65', !active);
            tab.classList.toggle('hover:text-[#155EEF]', !active);
        });

        if (lessonMode === 'transcript' && currentActiveIndex >= 0 && autoScrollEnabled) {
            scrollTranscriptToElement(transcriptItems[currentActiveIndex]?.element, true);
        }

        if (previousMode !== lessonMode || switchLessonMode._forceNotify) {
            window.dispatchEvent(new CustomEvent('lesson-mode-change', { detail: { mode: lessonMode } }));
        }
    }

    // Auto-follow toggle (inside the three-dots menu).
    const autoScrollCheckbox = document.getElementById('autoscroll-toggle');
    if (autoScrollCheckbox) {
        autoScrollCheckbox.addEventListener('change', (e) => {
            autoScrollEnabled = e.target.checked;
            if (autoScrollEnabled && lessonMode === 'transcript' && currentActiveIndex >= 0) {
                scrollTranscriptToElement(transcriptItems[currentActiveIndex]?.element, true);
            }
        });
    }

    // Instant positioning (no queued smooth animations -> never lags behind audio).
    // Only scrolls when the active line leaves the comfortable viewing band, unless forced.
    function scrollTranscriptToElement(el, force = false) {
        const container = document.getElementById('transcript-scroll-area');
        if (!container || !el) return;

        const cRect = container.getBoundingClientRect();
        const elRect = el.getBoundingClientRect();

        if (!force) {
            const topInView = elRect.top - cRect.top;
            const bottomInView = topInView + elRect.height;
            const bandTop = container.clientHeight * 0.25;
            const bandBottom = container.clientHeight * 0.75;
            if (topInView >= bandTop && bottomInView <= bandBottom) return;
        }

        const relativeTop = elRect.top - cRect.top + container.scrollTop;
        const targetTop = relativeTop - (container.clientHeight / 2) + (elRect.height / 2);
        container.scrollTo({ top: Math.max(0, targetTop), behavior: 'auto' });
    }

    function onTimeUpdate(currentTime) {
        if (transcriptItems.length === 0) return;

        // Pick the LAST segment that has already started (handles overlapping caption
        // windows where an earlier segment's end overlaps the next segment's start).
        // Small lead (+0.2s) offsets polling cadence so text never trails the voice.
        const probe = currentTime + 0.2;
        let matchedIndex = -1;
        for (let i = transcriptItems.length - 1; i >= 0; i--) {
            if (transcriptItems[i].start <= probe) {
                matchedIndex = i;
                break;
            }
        }

        if (matchedIndex !== -1 && matchedIndex !== currentActiveIndex) {
            setActiveLine(matchedIndex);
        }
    }

    // Highlights and scrolls to the currently spoken line inside #transcript-scroll-area only.
    function setActiveLine(index, forceScroll = false) {
        if (index < 0 || index >= transcriptItems.length) return;

        if (currentActiveIndex >= 0 && transcriptItems[currentActiveIndex]) {
            transcriptItems[currentActiveIndex].element.classList.remove('active-speaking');
        }

        currentActiveIndex = index;
        const currentItem = transcriptItems[index];
        currentItem.element.classList.add('active-speaking');

        // Scroll only while the transcript mode is visible and auto-follow is enabled.
        const transcriptPanel = document.getElementById('transcript-mode-panel');
        const transcriptVisible = transcriptPanel && !transcriptPanel.classList.contains('hidden');
        if ((autoScrollEnabled && transcriptVisible) || forceScroll) {
            scrollTranscriptToElement(currentItem.element, forceScroll);
        }
    }

    function formatSeconds(seconds) {
        const total = Math.max(0, Math.floor(Number(seconds) || 0));
        const mins = Math.floor(total / 60);
        const secs = total % 60;
        return String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
    }

    function jumpToLine(index, timestamp) {
        const selection = window.getSelection();
        if (selection && !selection.isCollapsed && selection.toString().trim().length > 0) {
            return;
        }
        playLessonAt(parseTimestampToSeconds(timestamp));
        setActiveLine(index, true);
    }

    function playLessonAt(seconds) {
        clearActiveSegmentLoop();
        if (ytPlayer && typeof ytPlayer.seekTo === 'function') {
            ytPlayer.seekTo(Math.max(0, Number(seconds) || 0), true);
            ytPlayer.playVideo();
        }
    }

    function togglePlayPause() {
        if (ytPlayer && typeof ytPlayer.getPlayerState === 'function') {
            if (ytPlayer.getPlayerState() === 1) {
                clearActiveSegmentLoop();
                ytPlayer.pauseVideo();
            } else {
                clearActiveSegmentLoop();
                ytPlayer.playVideo();
            }
        }
    }

    function updatePlayBtnState(isPlaying) {
        const playIcon = document.getElementById('play-icon');
        const playText = document.getElementById('play-text');
        if (!playText) return;

        if (isPlaying) {
            playText.textContent = @json(__('Pause'));
            if (playIcon) {
                playIcon.innerHTML = '<rect x="6" y="4" width="4" height="16"></rect><rect x="14" y="4" width="4" height="16"></rect>';
            }
        } else {
            playText.textContent = @json(__('Play'));
            if (playIcon) {
                playIcon.innerHTML = '<polygon points="6 4 20 12 6 20 6 4"></polygon>';
            }
        }
    }

    function skipVideo(seconds) {
        clearActiveSegmentLoop();
        if (ytPlayer && typeof ytPlayer.getCurrentTime === 'function') {
            ytPlayer.seekTo(Math.max(0, ytPlayer.getCurrentTime() + seconds), true);
        }
    }

    function setPlaybackSpeed(speed, btn) {
        if (ytPlayer && typeof ytPlayer.setPlaybackRate === 'function') ytPlayer.setPlaybackRate(speed);

        document.querySelectorAll('.speed-btn').forEach(b => {
            b.classList.remove('bg-base-100', 'text-primary', 'shadow-xs');
            b.classList.add('text-base-content/70');
        });

        if (btn) {
            btn.classList.add('bg-base-100', 'text-primary', 'shadow-xs');
            btn.classList.remove('text-base-content/70');
        }

        const label = document.getElementById('speed-current-label');
        if (label) label.textContent = (btn ? btn.textContent.trim() : (Number(speed) + 'x'));
    }

    window.onYouTubeIframeAPIReady = function() {
        const iframe = document.getElementById('youtube-player');
        if (!iframe) return;
        ytPlayer = new YT.Player('youtube-player', {
            events: { 'onStateChange': onPlayerStateChange }
        });
        startPlayerTicker();
    };

    // ONE persistent 120ms ticker drives transcript sync, segment loops and guided test.
    let lessonTicker = null;
    let lastProgressSavedAt = 0;
    let activeSegmentLoop = null; // { start, end, loopsLeft, totalLoops, onDone, turnToPractice, notBefore, label }

    function startPlayerTicker() {
        if (lessonTicker) return;
        lessonTicker = setInterval(tickLessonPlayer, 120);
    }

    function tickLessonPlayer() {
        if (!ytPlayer || typeof ytPlayer.getCurrentTime !== 'function') return;
        let now = 0;
        let state = -1;
        try {
            now = Number(ytPlayer.getCurrentTime()) || 0;
            state = typeof ytPlayer.getPlayerState === 'function' ? ytPlayer.getPlayerState() : -1;
        } catch (e) {
            return;
        }

        if (state === 1) {
            // Segment range playback / A-B loop (pauses or repeats at exact `end`).
            if (activeSegmentLoop) {
                handleActiveSegmentLoopTick(now);
            } else {
                onTimeUpdate(now);
                if (typeof window.guidedTick === 'function') {
                    window.guidedTick(now);
                }
            }

            // Throttled position persistence (~2.5s).
            const wallNow = Date.now();
            if (wallNow - lastProgressSavedAt > 2500) {
                lastProgressSavedAt = wallNow;
                saveLessonProgressPatch({ lastTime: now, lastSegmentIndex: currentActiveIndex });
            }
        }
    }

    function onPlayerStateChange(event) {
        const isPlaying = event.data === 1;
        updatePlayBtnState(isPlaying);
        startPlayerTicker();
        if (!isPlaying && ytPlayer && typeof ytPlayer.getCurrentTime === 'function') {
            try {
                const now = Number(ytPlayer.getCurrentTime()) || 0;
                if (now > 0) saveLessonProgressPatch({ lastTime: now, lastSegmentIndex: currentActiveIndex });
            } catch (e) {}
        }
    }

    // Segment playback (YouTube is ALWAYS the audio source; pauses/repeats at exact end).
    function playSegmentRange(start, end, options = {}) {
        if (!ytPlayer || typeof ytPlayer.seekTo !== 'function') return false;
        const s = Math.max(0, Number(start) || 0);
        const e = Math.max(s + 0.2, Number(end) || (s + 1));
        const loops = Math.max(1, Math.min(5, parseInt(options.loops || 1, 10) || 1));

        activeSegmentLoop = {
            start: s,
            end: e,
            loopsLeft: loops,
            totalLoops: loops,
            onDone: typeof options.onDone === 'function' ? options.onDone : null,
            turnToPractice: Boolean(options.turnToPractice),
            loopIndex: 0, // index into transcriptItems for "Your turn" button, if any
            notBefore: performance.now() + 450,
        };
        if (typeof options.loopIndex === 'number') activeSegmentLoop.loopIndex = options.loopIndex;

        updateLoopRunningBanner();
        const turnBanner = document.getElementById('loop-turn-banner');
        if (turnBanner) turnBanner.classList.add('hidden');

        ytPlayer.seekTo(s, true);
        ytPlayer.playVideo();
        onTimeUpdate(s);
        return true;
    }

    function handleActiveSegmentLoopTick(now) {
        const loop = activeSegmentLoop;
        if (!loop) return;

        // Cancel loop cleanly if the user manually seeked far outside the segment.
        if (now < loop.start - 2.5 || now > loop.end + 4) {
            clearActiveSegmentLoop();
            return;
        }

        onTimeUpdate(now);

        if (performance.now() < loop.notBefore) return;
        // End of segment reached.
        if (now >= loop.end - 0.05) {
            if (loop.loopsLeft > 1) {
                loop.loopsLeft -= 1;
                loop.notBefore = performance.now() + 450;
                updateLoopRunningBanner();
                ytPlayer.seekTo(loop.start, true);
                ytPlayer.playVideo();
                return;
            }

            const onDone = loop.onDone;
            const turnToPractice = loop.turnToPractice;
            const lineIdx = loop.loopIndex;
            clearActiveSegmentLoop();
            try { ytPlayer.pauseVideo(); } catch (e) {}

            if (turnToPractice) {
                const turnBanner = document.getElementById('loop-turn-banner');
                if (turnBanner) {
                    turnBanner.dataset.lineIndex = String(lineIdx);
                    turnBanner.classList.remove('hidden');
                }
            }
            if (onDone) setTimeout(() => onDone(), 40);
        }
    }

    function updateLoopRunningBanner() {
        const banner = document.getElementById('loop-running-banner');
        const label = document.getElementById('loop-remaining-label');
        if (!banner) return;
        if (activeSegmentLoop && activeSegmentLoop.totalLoops > 1) {
            banner.classList.remove('hidden');
            if (label) label.textContent = (activeSegmentLoop.loopsLeft + ' / ' + activeSegmentLoop.totalLoops);
        } else {
            banner.classList.add('hidden');
        }
    }

    function clearActiveSegmentLoop() {
        activeSegmentLoop = null;
        updateLoopRunningBanner();
        const turnBanner = document.getElementById('loop-turn-banner');
        if (turnBanner) turnBanner.classList.add('hidden');
    }

    // Transcript feature: repeat the active line's segment N times from YouTube then pause for the learner.
    function startSegmentLoopPractice(index, loops = 2) {
        const item = transcriptItems[index];
        if (!item) return;
        clearActiveSegmentLoop();
        const count = Math.max(1, Math.min(3, loops));
        const started = playSegmentRange(item.start, item.end, {
            loops: count,
            turnToPractice: true,
            loopIndex: index,
        });
        if (!started) {
            // Player not ready yet (e.g. still loading YouTube API): retry once ready.
            setTimeout(() => playSegmentRange(item.start, item.end, { loops: count, turnToPractice: true, loopIndex: index }), 1200);
        }
    }

    function stopSegmentLoopAndPlay() {
        clearActiveSegmentLoop();
        if (ytPlayer && typeof ytPlayer.playVideo === 'function') ytPlayer.playVideo();
    }

    function resumeVideoAfterLoop() {
        clearActiveSegmentLoop();
        if (ytPlayer && typeof ytPlayer.playVideo === 'function') ytPlayer.playVideo();
    }

    function loopTurnToMic() {
        const banner = document.getElementById('loop-turn-banner');
        const idx = banner ? parseInt(banner.dataset.lineIndex || String(currentActiveIndex), 10) : currentActiveIndex;
        if (banner) banner.classList.add('hidden');
        if (typeof window.openShadowingAt === 'function' && idx >= 0) {
            window.openShadowingAt(idx, true);
        } else {
            resumeVideoAfterLoop();
        }
    }

    // Local progress persistence (resume position + shadowing scores + guided session).
    const LESSON_PROGRESS_KEY = 'learnenglish_progress_' + @json((string) ($lesson->id ?: $lesson->slug));

    function readLessonProgress() {
        try {
            const raw = localStorage.getItem(LESSON_PROGRESS_KEY);
            return raw ? (JSON.parse(raw) || {}) : {};
        } catch (e) {
            return {};
        }
    }

    function writeLessonProgress(data) {
        try {
            localStorage.setItem(LESSON_PROGRESS_KEY, JSON.stringify(data || {}));
        } catch (e) {}
    }

    function saveLessonProgressPatch(patch) {
        const current = readLessonProgress();
        writeLessonProgress(Object.assign({}, current, patch || {}));
    }

    function saveShadowScore(segmentId, percent) {
        const progress = readLessonProgress();
        const scores = progress.shadowScores || {};
        const key = String(segmentId);
        const pct = Math.max(0, Math.min(100, Math.round(Number(percent) || 0)));
        scores[key] = Math.max(Number(scores[key]) || 0, pct);
        saveLessonProgressPatch({ shadowScores: scores });
        renderTranscriptShadowBadges();
    }

    function renderTranscriptShadowBadges() {
        const scores = readLessonProgress().shadowScores || {};
        document.querySelectorAll('.shadow-score-badge').forEach((badge) => {
            const val = scores[String(badge.getAttribute('data-shadow-for'))];
            if (val === undefined || val === null) {
                badge.classList.add('hidden');
                return;
            }
            badge.textContent = val + '%';
            badge.classList.remove('hidden');
            badge.style.backgroundColor = val >= 75 ? 'rgba(21, 94, 239, 0.12)' : 'rgba(245, 158, 11, 0.15)';
            badge.style.color = val >= 75 ? '#155EEF' : '#b45309';
        });
    }

    function initResumeProgressBanner() {
        const progress = readLessonProgress();
        const lastTime = Number(progress.lastTime) || 0;
        const banner = document.getElementById('resume-progress-banner');
        if (!banner || lastTime < 8) return;

        const timeEl = document.getElementById('resume-time-text');
        const detailEl = document.getElementById('resume-detail-text');
        if (timeEl) timeEl.textContent = formatSeconds(lastTime);
        if (detailEl) {
            const segIdx = Number(progress.lastSegmentIndex);
            detailEl.textContent = (segIdx >= 0 && transcriptItems[segIdx]) ? (' · ' + @json(__('Line')) + ' ' + (segIdx + 1)) : '';
        }
        banner.classList.remove('hidden');
    }

    function resumeSavedLessonPosition() {
        const lastTime = Number(readLessonProgress().lastTime) || 0;
        dismissResumeBanner();
        if (lastTime > 0) {
            if (lessonMode !== 'test') playLessonAt(lastTime);
            else if (ytPlayer && typeof ytPlayer.seekTo === 'function') { ytPlayer.seekTo(lastTime, true); ytPlayer.playVideo(); }
            onTimeUpdate(lastTime);
        }
    }

    function dismissResumeBanner() {
        const banner = document.getElementById('resume-progress-banner');
        if (banner) banner.classList.add('hidden');
    }

    // Inline Cloze inside transcript (100% offline, tap a hidden word to reveal/hide it).
    let transcriptClozeActive = false;
    const CLOZE_STOPWORDS = new Set([
        'a','an','the','and','or','but','of','to','in','on','at','for','with','by','from','is','am','are','was','were',
        'be','been','being','it','its','this','that','these','those','i','you','he','she','we','they','me','him','her','us','them',
        'my','your','his','our','their','as','so','if','then','there','here','have','has','had','do','does','did','will','would',
        'can','could','not','no','yes','just','about','up','out','into','over','after','before'
    ]);

    function escapeHtmlSafe(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function toggleTranscriptCloze() {
        transcriptClozeActive = !transcriptClozeActive;
        const btn = document.getElementById('cloze-toggle-btn');
        const revealAll = document.getElementById('cloze-reveal-all-btn');
        if (btn) {
            btn.setAttribute('aria-pressed', transcriptClozeActive ? 'true' : 'false');
            btn.classList.toggle('bg-primary', transcriptClozeActive);
            btn.classList.toggle('text-primary-content', transcriptClozeActive);
            btn.textContent = transcriptClozeActive ? @json(__('Show keywords')) : @json(__('Hide keywords'));
        }
        if (revealAll) revealAll.classList.toggle('hidden', !transcriptClozeActive);
        renderTranscriptCloze();
    }

    function revealAllTranscriptCloze() {
        document.querySelectorAll('.transcript-item').forEach((el) => {
            el._clozeRevealedAll = true;
        });
        renderTranscriptCloze();
    }

    function toggleClozeWord(event, lineIndex, tokenIndex) {
        if (event) event.stopPropagation();
        const item = transcriptItems[lineIndex];
        const el = item?.element;
        if (!el || !transcriptClozeActive) return;
        if (!el._clozeRevealed) el._clozeRevealed = {};
        el._clozeRevealed[tokenIndex] = !el._clozeRevealed[tokenIndex];
        renderClozeLine(lineIndex);
    }

    function renderTranscriptCloze() {
        transcriptItems.forEach((item, idx) => {
            if (transcriptClozeActive) {
                if (!item.element._clozeRevealed) item.element._clozeRevealed = {};
                renderClozeLine(idx);
            } else {
                const p = item.element.querySelector('.sentence-text');
                if (p) p.textContent = item.text;
                item.element._clozeRevealed = {};
                item.element._clozeRevealedAll = false;
            }
        });
    }

    function renderClozeLine(lineIndex) {
        const item = transcriptItems[lineIndex];
        const el = item?.element;
        const p = el?.querySelector('.sentence-text');
        if (!p) return;

        const rawTokens = item.text.split(/\s+/).filter(Boolean);
        const maskedIndices = [];
        rawTokens.forEach((tok, ti) => {
            const clean = tok.replace(/^[^\p{L}\p{N}]+|[^\p{L}\p{N}']+$/gu, '').toLowerCase();
            const core = clean.replace(/'/g, '');
            if (core.length >= 3 && !CLOZE_STOPWORDS.has(clean) && !CLOZE_STOPWORDS.has(core)) {
                maskedIndices.push(ti);
            }
        });

        // Pick at most 3 content words deterministically per line.
        const chosen = new Set();
        maskedIndices.forEach((ti, pos) => {
            if (((ti + lineIndex) % 2 === 0 || pos === 0) && chosen.size < 3) chosen.add(ti);
        });

        const html = rawTokens.map((tok, ti) => {
            if (!chosen.has(ti)) return escapeHtmlSafe(tok);
            const match = tok.match(/^([^\p{L}\p{N}]*)([\p{L}\p{N}']+)([^\p{L}\p{N}]*)$/u);
            const leading = match ? match[1] : '';
            const core = match ? match[2] : tok;
            const trailing = match ? match[3] : '';
            const revealed = Boolean(el._clozeRevealedAll || el._clozeRevealed?.[ti]);
            if (revealed) {
                return escapeHtmlSafe(leading) +
                    '<button type="button" onclick="toggleClozeWord(event, ' + lineIndex + ', ' + ti + ')" class="inline font-bold text-primary underline decoration-dotted underline-offset-4 cursor-pointer">' + escapeHtmlSafe(core) + '</button>' +
                    escapeHtmlSafe(trailing);
            }
            return escapeHtmlSafe(leading) +
                '<button type="button" onclick="toggleClozeWord(event, ' + lineIndex + ', ' + ti + ')" title="' + escapeHtmlSafe(@json(__('Tap to reveal'))) + '" class="inline-block min-w-[2.6rem] mx-0.5 px-2 rounded-md bg-primary/10 text-transparent select-none font-bold border-b-2 border-primary/45 hover:bg-primary/20 transition-colors align-baseline cursor-pointer" aria-label="' + escapeHtmlSafe(@json(__('Reveal word'))) + '">' + escapeHtmlSafe(core) + '</button>' +
                escapeHtmlSafe(trailing);
        });
        p.innerHTML = html.join(' ');
    }

    renderTranscriptShadowBadges();
    initResumeProgressBanner();
    startPlayerTicker();

    if (document.getElementById('youtube-player')) {
        const tag = document.createElement('script');
        tag.src = "https://www.youtube.com/iframe_api";
        const firstScriptTag = document.getElementsByTagName('script')[0];
        firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);
    }

    function copyPhrase(btn, text) {
        navigator.clipboard.writeText(text).then(() => {
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<span class="text-xs font-bold text-success">✓</span>';
            setTimeout(() => { btn.innerHTML = originalHtml; }, 1800);
        });
    }

    function copyCurrentUrl(btn) {
        navigator.clipboard.writeText(window.location.href).then(() => {
            const span = btn.querySelector('span');
            if (span) {
                const originalText = span.textContent;
                span.textContent = @json(__('Copied!'));
                setTimeout(() => span.textContent = originalText, 1800);
            }
        });
    }

    // Three-dots menu actions (next to Auto-follow & speed)
    function closePlayerMoreMenu() {
        const active = document.activeElement;
        if (active && typeof active.blur === 'function' && active.closest('.dropdown')) {
            active.blur();
        }
    }

    function jumpToCurrentTranscriptLine() {
        closePlayerMoreMenu();
        switchLessonMode('transcript');
        if (currentActiveIndex >= 0) {
            setActiveLine(currentActiveIndex, true);
        } else if (ytPlayer && typeof ytPlayer.getCurrentTime === 'function') {
            onTimeUpdate(ytPlayer.getCurrentTime());
            if (currentActiveIndex >= 0) {
                scrollTranscriptToElement(transcriptItems[currentActiveIndex].element, true);
            }
        }
    }

    function scrollTranscriptToTop() {
        closePlayerMoreMenu();
        switchLessonMode('transcript');
        const container = document.getElementById('transcript-scroll-area');
        if (container) container.scrollTo({ top: 0, behavior: 'auto' });
    }

    function setTranscriptFontSize(size, btn) {
        const sizes = { small: '13px', medium: '15px', large: '18px' };
        const container = document.getElementById('transcript-scroll-area');
        if (container && sizes[size]) {
            container.style.setProperty('--transcript-font-size', sizes[size]);
        }
        document.querySelectorAll('.transcript-size-btn').forEach((b) => {
            b.classList.remove('bg-primary/10', 'text-primary');
            b.classList.add('bg-base-200/70', 'text-base-content/70');
        });
        if (btn) {
            btn.classList.add('bg-primary/10', 'text-primary');
            btn.classList.remove('bg-base-200/70', 'text-base-content/70');
        }
    }

    // Translation Popup & Flashcard Save System
    const LESSON_ID   = {{ (int) ($lesson->id ?? 0) }};
    const PAGE_LOCALE = '{{ app()->getLocale() }}';
    const CSRF_TOKEN  = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const IS_AUTH     = {{ auth()->check() ? 'true' : 'false' }};
    const SIGN_IN_URL = '{{ route('provider.redirect', 'google') }}';

    let selectedText = '';
    let selectedTranslation = '';
    let translationAbortCtrl = null;
    const popup = document.getElementById('translation-popup');

    document.addEventListener('mouseup', handleSelectionChange);
    document.addEventListener('touchend', handleSelectionChange);

    function handleSelectionChange(event) {
        if (event && popup.contains(event.target)) return;
        const selection = window.getSelection();
        const text = selection?.toString().trim();
        if (!text || text.length < 2 || text.length > 500) return;

        selectedText = text;
        selectedTranslation = '';

        document.getElementById('popup-original').textContent = text;
        setTranslationLoading(true);
        showPopup();
        positionPopup();

        if (translationAbortCtrl) translationAbortCtrl.abort();
        translationAbortCtrl = new AbortController();

        const targetLang = PAGE_LOCALE === 'en' ? 'ar' : PAGE_LOCALE;

        fetch(`/${PAGE_LOCALE}/translate`, {
            method: 'POST',
            signal: translationAbortCtrl.signal,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ text, from: 'en', to: targetLang }),
        })
        .then(r => r.ok ? r.json() : Promise.reject())
        .then(data => {
            selectedTranslation = data.translation || '';
            document.getElementById('popup-translation').textContent = selectedTranslation || '—';
            setTranslationLoading(false);
            positionPopup();
        })
        .catch(err => {
            if (err?.name !== 'AbortError') {
                document.getElementById('popup-translation').textContent = '—';
                setTranslationLoading(false);
            }
        });
    }

    function positionPopup() {
        const selection = window.getSelection();
        if (!selection || selection.rangeCount === 0) return;
        const rect = selection.getRangeAt(0).getBoundingClientRect();
        const margin = 10;
        const popupW = popup.offsetWidth || 320;
        const popupH = popup.offsetHeight || 180;

        let left = rect.left + (rect.width / 2) - (popupW / 2);
        let top  = rect.bottom + 8;

        left = Math.max(margin, Math.min(left, window.innerWidth - popupW - margin));
        if (top + popupH + margin > window.innerHeight) {
            top = rect.top - popupH - 8;
        }
        top = Math.max(margin, Math.min(top, window.innerHeight - popupH - margin));

        popup.style.left = left + 'px';
        popup.style.top  = top + 'px';
    }

    function showPopup() { popup.classList.remove('hidden'); }

    function hideTranslationPopup() {
        popup.classList.add('hidden');
        selectedText = '';
        selectedTranslation = '';
        window.getSelection()?.removeAllRanges();
    }

    function setTranslationLoading(loading) {
        const el = document.getElementById('popup-translation');
        if (loading) {
            el.innerHTML = '<span class="loading loading-dots loading-xs text-base-content/50"></span>';
        }
    }

    document.addEventListener('mousedown', (e) => {
        if (!popup.contains(e.target)) {
            setTimeout(() => {
                const sel = window.getSelection();
                if (!sel || !sel.toString().trim()) hideTranslationPopup();
            }, 50);
        }
    });

    async function saveToFlashcard() {
        if (!selectedText || !IS_AUTH) return;
        const btn = document.getElementById('save-flashcard-btn');
        const label = document.getElementById('save-btn-label');
        if (!btn || btn.disabled) return;

        btn.disabled = true;
        label.textContent = '...';

        try {
            const resp = await fetch(`/${PAGE_LOCALE}/carts`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    phrase: selectedText,
                    translation: selectedTranslation || null,
                    lesson_id: LESSON_ID,
                    context: null,
                }),
            });

            const data = await resp.json().catch(() => ({}));
            if (!resp.ok) {
                const firstError = data.errors ? Object.values(data.errors).flat()[0] : data.message;
                showFlashcardToast(firstError || @json(__('Error saving. Try again.')), 'error');
                return;
            }

            if (data.status === 'duplicate') {
                showFlashcardToast(@json(__('Already saved!')) + ' ✓', 'warning');
            } else {
                showFlashcardToast(@json(__('Saved to Flashcards!')), 'success');
            }
            hideTranslationPopup();
        } catch (e) {
            showFlashcardToast(@json(__('Error saving. Try again.')), 'error');
        } finally {
            btn.disabled = false;
            label.textContent = @json(__('Save to Flashcards'));
        }
    }

    async function saveSentenceToFlashcards(btn, phrase) {
        if (!phrase || !btn || btn.disabled) return;
        if (!IS_AUTH) {
            window.location.href = SIGN_IN_URL;
            return;
        }

        const originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="loading loading-spinner loading-xs"></span>';

        try {
            let translation = null;
            const targetLang = PAGE_LOCALE === 'en' ? 'ar' : PAGE_LOCALE;
            const abortCtrl = new AbortController();
            const abortTimer = setTimeout(() => abortCtrl.abort(), 4000);

            try {
                const translateResp = await fetch(`/${PAGE_LOCALE}/translate`, {
                    method: 'POST',
                    signal: abortCtrl.signal,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ text: phrase, from: 'en', to: targetLang }),
                });
                if (translateResp.ok) {
                    const translateData = await translateResp.json();
                    translation = translateData.translation || null;
                }
            } catch (e) {
                translation = null;
            } finally {
                clearTimeout(abortTimer);
            }

            const resp = await fetch(`/${PAGE_LOCALE}/carts`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    phrase: phrase,
                    translation: translation,
                    lesson_id: LESSON_ID,
                    context: null,
                }),
            });

            const data = await resp.json().catch(() => ({}));
            if (!resp.ok) {
                const firstError = data.errors ? Object.values(data.errors).flat()[0] : data.message;
                showFlashcardToast(firstError || @json(__('Error saving. Try again.')), 'error');
                return;
            }

            if (data.status === 'duplicate') {
                showFlashcardToast(@json(__('Already saved!')) + ' ✓', 'warning');
            } else {
                showFlashcardToast(@json(__('Saved to Flashcards!')), 'success');
            }
        } catch (e) {
            showFlashcardToast(@json(__('Error saving. Try again.')), 'error');
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        }
    }

    function showFlashcardToast(message, type = 'success') {
        const toast = document.getElementById('flashcard-toast');
        const toastEl = toast?.querySelector('div');
        const msgEl = document.getElementById('toast-message');
        if (!toast || !toastEl || !msgEl) return;

        const colorMap = {
            success: 'bg-success text-success-content',
            warning: 'bg-warning text-warning-content',
            error: 'bg-error text-error-content',
        };

        toastEl.className = `flex items-center gap-2 rounded-2xl ${colorMap[type] || colorMap.success} px-5 py-3 shadow-xl text-sm font-bold`;
        msgEl.textContent = message;
        toast.classList.remove('hidden');

        setTimeout(() => toast.classList.add('hidden'), 2800);
    }
</script>
@endpush

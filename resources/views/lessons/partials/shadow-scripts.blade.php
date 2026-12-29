{{--
    Partial: Shadowing Scripts
    - Original model audio ALWAYS comes from the YouTube video (exact start..end).
    - Microphone captures ONLY the learner's voice (YouTube is paused before mic starts).
    - Primary: Web Speech API (needs internet / browser support) -> blue / red / gray-dashed word coloring.
    - Fallback: MediaRecorder of user's own voice + A/B compare + self-check (works offline).
--}}
@push('scripts')
<script>
(() => {
    const SHADOW_I18N = {
        speak: @json(__('Speak the sentence')),
        recordVoice: @json(__('Record my voice')),
        stopListening: @json(__('Listening... tap to stop')),
        stopRecording: @json(__('Stop recording')),
        idleStatus: @json(__('Tap the mic and say the sentence in English.')),
        idleRecordStatus: @json(__('Tap to record your voice, then compare it with the original.')),
        listeningStatus: @json(__('Listening... speak the sentence clearly.')),
        recordingStatus: @json(__('Recording your voice... tap stop when finished.')),
        playingOriginal: @json(__('Playing the original from YouTube...')),
        smartBadge: @json(__('Smart word check')),
        recordBadge: @json(__('Recording compare')),
        useRecordMode: @json(__('Use recording compare')),
        useSmartMode: @json(__('Use smart word check')),
        heardLabel: @json(__('What the mic heard')),
        micPermissionError: @json(__('Microphone permission is blocked. Allow mic access in your browser settings to check pronunciation.')),
        micNoSpeech: @json(__('I did not hear speech clearly. Tap the mic and speak closer to it.')),
        networkFallbackMsg: @json(__('Voice recognition needs internet and is unavailable right now. Switched to offline voice recording & compare mode.')),
        recordUnsupported: @json(__('Audio recording is not supported in this browser.')),
        recordReady: @json(__('Your recording is ready. Listen to it and compare with the original.')),
        recordFailed: @json(__('Could not access the microphone. Please allow microphone permission and try again.')),
        scoreGreat: @json(__('Excellent pronunciation! Moving to the next sentence...')),
        scoreGood: @json(__('Very good! Review the red words and try once more, or go next.')),
        scoreTry: @json(__('Listen to the original again and focus on the red and dashed words.')),
        selfCheckPass: @json(__('Great job! Self-check marked as good.')),
        selfCheckFail: @json(__('No problem — listen to the original once more and record again.')),
        fallbackNote: @json(__('Recording mode compares your voice with the original video and works offline.')),
        fallbackNetworkNote: @json(__('Smart voice check needs an internet connection. You are now in offline recording & compare mode.')),
        micInitError: @json(__('Microphone could not start. You can use recording compare mode below.')),
    };

    const srSupported = Boolean(window.SpeechRecognition || window.webkitSpeechRecognition);
    const srConstructor = window.SpeechRecognition || window.webkitSpeechRecognition;

    // Build segment list directly from the rendered transcript (exact timings + clean full text).
    const shadowSegments = [];
    if (typeof transcriptItems !== 'undefined') {
        transcriptItems.forEach((item, idx) => {
            const text = String(item.text || '').trim();
            if (!text) return;
            shadowSegments.push({
                lineIndex: idx,
                id: String(item.id ?? (idx + 1)),
                start: Number(item.start) || 0,
                end: Number(item.end) || (Number(item.start) + 2),
                text: text
            });
        });
    }

    let shadowIndex = 0;
    let shadowInitializedView = false;
    let shadowStatuses = null; // array of { word, status: 'correct'|'wrong'|'missed', heard }
    let shadowListening = false;
    let shadowRecognition = null;
    let shadowHeardFinal = '';
    let shadowHeardInterim = '';
    let shadowCaptureToken = 0;
    let shadowDiscardCapture = false;
    let shadowSilenceTimer = null;
    let shadowMaxTimer = null;
    let shadowAdvanceTimer = null;
    let shadowForceRecord = false;

    // MediaRecorder state (user's own voice only; YouTube is never recorded).
    let shadowMediaRecorder = null;
    let shadowMediaStream = null;
    let shadowRecordChunks = [];
    let shadowLastBlobUrl = null;
    let shadowUserAudioEl = null;
    let shadowUserHasRecording = false;
    let shadowDiscardRecording = false;

    const decodeTextarea = document.createElement('textarea');
    function decodeHtml(str) {
        decodeTextarea.innerHTML = String(str || '');
        return decodeTextarea.value;
    }

    function escapeShadowHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    const CONTRACTION_MAP = {
        "i'm": 'i am', "you're": 'you are', "we're": 'we are', "they're": 'they are',
        "he's": 'he is', "she's": 'she is', "it's": 'it is', "that's": 'that is', "there's": 'there is', "what's": 'what is', "who's": 'who is', "here's": 'here is',
        "don't": 'do not', "doesn't": 'does not', "didn't": 'did not', "can't": 'can not', "cannot": 'can not', "won't": 'will not', "wouldn't": 'would not',
        "isn't": 'is not', "aren't": 'are not', "wasn't": 'was not', "weren't": 'were not', "hasn't": 'has not', "haven't": 'have not', "hadn't": 'had not',
        "i've": 'i have', "you've": 'you have', "we've": 'we have', "they've": 'they have',
        "i'll": 'i will', "you'll": 'you will', "he'll": 'he will', "she'll": 'she will', "we'll": 'we will', "they'll": 'they will',
        "i'd": 'i would', "you'd": 'you would', "we'd": 'we would', "they'd": 'they would', "let's": 'let us'
    };
    const DIGIT_WORDS = {
        '0': 'zero', '1': 'one', '2': 'two', '3': 'three', '4': 'four', '5': 'five', '6': 'six', '7': 'seven', '8': 'eight', '9': 'nine', '10': 'ten',
        '11': 'eleven', '12': 'twelve', '13': 'thirteen', '14': 'fourteen', '15': 'fifteen', '16': 'sixteen', '17': 'seventeen', '18': 'eighteen', '19': 'nineteen',
        '20': 'twenty', '30': 'thirty', '40': 'forty', '50': 'fifty', '60': 'sixty', '70': 'seventy', '80': 'eighty', '90': 'ninety', '100': 'one hundred'
    };
    const WORD_ALIASES = { 'their': 'there', 'too': 'to' };

    function normalizeCanonicalText(text) {
        let s = decodeHtml(String(text || '')).toLowerCase().replace(/[‘’`]/g, "'");
        // Expand contractions so "I'm" and "I am" align identically.
        Object.keys(CONTRACTION_MAP).forEach((key) => {
            const escaped = key.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            s = s.replace(new RegExp('\\b' + escaped + '\\b', 'g'), CONTRACTION_MAP[key]);
        });
        // Strip apostrophes (possessives like teacher's) and punctuation, keep letters & digits.
        s = s.replace(/'/g, '').replace(/[^\p{L}\p{N}\s]/gu, ' ').replace(/\s+/g, ' ').trim();
        return s;
    }

    function canonicalTokens(text) {
        const norm = normalizeCanonicalText(text);
        if (!norm) return [];
        const out = [];
        norm.split(' ').forEach((tok) => {
            if (DIGIT_WORDS[tok]) {
                DIGIT_WORDS[tok].split(' ').forEach(t => out.push(WORD_ALIASES[t] || t));
            } else {
                out.push(WORD_ALIASES[tok] || tok);
            }
        });
        return out;
    }

    // Levenshtein word alignment with backtracking so skipping one word never turns the rest red.
    function compareShadowWords(targetDisplayText, spokenText) {
        const displayWords = decodeHtml(targetDisplayText).split(/\s+/).filter(Boolean);
        const canonSeq = [];
        const canonOwners = []; // canonical index -> display word index
        const wordCanonMap = displayWords.map(() => []);

        displayWords.forEach((w, wi) => {
            const toks = canonicalTokens(w);
            const effective = toks.length ? toks : [w.toLowerCase().replace(/[^\p{L}\p{N}]/gu, '')].filter(Boolean);
            effective.forEach((ct) => {
                wordCanonMap[wi].push(canonSeq.length);
                canonSeq.push(ct);
                canonOwners.push(wi);
            });
        });

        const spokenCanon = canonicalTokens(spokenText);
        const n = canonSeq.length;
        const m = spokenCanon.length;

        const dp = Array.from({ length: n + 1 }, () => new Array(m + 1).fill(0));
        const back = Array.from({ length: n + 1 }, () => new Array(m + 1).fill(null));
        for (let i = 1; i <= n; i++) { dp[i][0] = i; back[i][0] = { pi: i - 1, pj: 0, type: 'del' }; }
        for (let j = 1; j <= m; j++) { dp[0][j] = j; back[0][j] = { pi: 0, pj: j - 1, type: 'ins' }; }

        for (let i = 1; i <= n; i++) {
            for (let j = 1; j <= m; j++) {
                const isMatch = canonSeq[i - 1] === spokenCanon[j - 1];
                const costSub = dp[i - 1][j - 1] + (isMatch ? 0 : 1);
                const costDel = dp[i - 1][j] + 1;
                const costIns = dp[i][j - 1] + 1;
                let best = costSub;
                let chosen = { pi: i - 1, pj: j - 1, type: isMatch ? 'match' : 'sub' };
                if (costDel < best) { best = costDel; chosen = { pi: i - 1, pj: j, type: 'del' }; }
                if (costIns < best) { best = costIns; chosen = { pi: i, pj: j - 1, type: 'ins' }; }
                dp[i][j] = best;
                back[i][j] = chosen;
            }
        }

        const canonResults = canonSeq.map(() => ({ kind: 'del', spoken: '' }));
        let i = n;
        let j = m;
        while (i > 0 || j > 0) {
            const step = back[i][j];
            if (!step) break;
            if (step.type === 'match') {
                canonResults[i - 1] = { kind: 'match', spoken: spokenCanon[j - 1] || '' };
            } else if (step.type === 'sub') {
                canonResults[i - 1] = { kind: 'sub', spoken: spokenCanon[j - 1] || '' };
            }
            i = step.pi;
            j = step.pj;
        }

        return displayWords.map((word, wi) => {
            const indices = wordCanonMap[wi];
            const entries = indices.map(ci => canonResults[ci] || { kind: 'del', spoken: '' });
            const allMatch = entries.length > 0 && entries.every(e => e.kind === 'match');
            if (allMatch) return { word, status: 'correct', heard: '' };

            const hasSub = entries.some(e => e.kind === 'sub');
            if (hasSub) {
                const heard = entries.filter(e => e.kind !== 'del').map(e => e.spoken).join(' ').trim();
                return { word, status: 'wrong', heard };
            }
            const hasMatch = entries.some(e => e.kind === 'match');
            if (hasMatch) {
                const heard = entries.filter(e => e.kind === 'match').map(e => e.spoken).join(' ').trim();
                return { word, status: 'wrong', heard };
            }
            return { word, status: 'missed', heard: '' };
        });
    }

    function isShadowRecordMode() {
        return shadowForceRecord || !srSupported;
    }

    function currentShadowSegment() {
        return shadowSegments[shadowIndex] || null;
    }

    function getShadowLoops() {
        const v = parseInt(document.getElementById('shadow-repeat-select')?.value || '1', 10);
        return Math.max(1, Math.min(3, v || 1));
    }

    function setShadowStatus(text) {
        const el = document.getElementById('shadow-listening-status');
        if (el) el.textContent = text;
    }

    function renderShadowTarget(statuses = shadowStatuses) {
        const wrap = document.getElementById('shadow-target-words');
        const seg = currentShadowSegment();
        if (!wrap || !seg) return;

        if (!statuses) {
            const words = decodeHtml(seg.text).split(/\s+/).filter(Boolean);
            wrap.innerHTML = words.map(w =>
                `<span class="inline-block rounded-lg px-1.5 py-0.5 text-lg sm:text-xl font-bold text-base-content">${escapeShadowHtml(w)}</span>`
            ).join('');
            return;
        }

        wrap.innerHTML = statuses.map((item) => {
            let cls = 'text-base-content font-semibold';
            if (item.status === 'correct') {
                cls = 'bg-[#155EEF]/12 text-[#155EEF] font-bold';
            } else if (item.status === 'wrong') {
                cls = 'bg-red-500/12 text-red-600 dark:text-red-400 font-bold';
            } else {
                cls = 'border-b-2 border-dashed border-base-content/45 text-base-content/45 font-semibold px-1.5';
            }
            const heardCaption = item.status === 'wrong' && item.heard
                ? `<span class="text-[10px] font-medium text-red-500/90 leading-tight max-w-[8rem] truncate">${escapeShadowHtml(item.heard)}</span>`
                : '';
            return `
                <div class="inline-flex flex-col items-center text-center mb-1">
                    <span class="rounded-lg px-1.5 py-0.5 text-lg sm:text-xl leading-snug ${cls}">${escapeShadowHtml(item.word)}</span>
                    ${heardCaption}
                </div>`;
        }).join('');
    }

    function resetShadowResultUI() {
        shadowStatuses = null;
        renderShadowTarget(null);
        document.getElementById('shadow-live-text')?.classList.add('hidden');
        document.getElementById('shadow-heard-box')?.classList.add('hidden');
        document.getElementById('shadow-score-card')?.classList.add('hidden');
        const live = document.getElementById('shadow-live-text');
        if (live) live.textContent = '';
    }

    function updateShadowMicButtonUI() {
        const btn = document.getElementById('shadow-mic-btn');
        const label = document.getElementById('shadow-mic-label');
        if (!btn || !label) return;

        btn.classList.toggle('btn-error', shadowListening);
        btn.classList.toggle('btn-primary', !shadowListening);
        if (shadowListening) {
            label.textContent = isShadowRecordMode() ? SHADOW_I18N.stopRecording : SHADOW_I18N.stopListening;
        } else {
            label.textContent = isShadowRecordMode() ? SHADOW_I18N.recordVoice : SHADOW_I18N.speak;
        }
    }

    function updateShadowEngineUI(noteOverride = '') {
        const recordMode = isShadowRecordMode();
        const badge = document.getElementById('shadow-engine-badge');
        const fallback = document.getElementById('shadow-record-fallback');
        const note = document.getElementById('shadow-fallback-note');
        const switchBtn = document.getElementById('shadow-engine-switch');

        if (badge) badge.textContent = recordMode ? SHADOW_I18N.recordBadge : SHADOW_I18N.smartBadge;
        if (fallback) fallback.classList.toggle('hidden', !recordMode);
        if (note) note.textContent = noteOverride || SHADOW_I18N.fallbackNote;
        if (switchBtn) {
            switchBtn.classList.toggle('hidden', !srSupported);
            switchBtn.textContent = recordMode ? SHADOW_I18N.useSmartMode : SHADOW_I18N.useRecordMode;
        }
        if (!shadowListening) {
            setShadowStatus(recordMode ? SHADOW_I18N.idleRecordStatus : SHADOW_I18N.idleStatus);
        }
        updateShadowMicButtonUI();
    }

    function renderShadowSegmentView() {
        const seg = currentShadowSegment();
        if (!seg) return;
        const pos = document.getElementById('shadow-position-label');
        const time = document.getElementById('shadow-segment-time');
        if (pos) pos.textContent = (shadowIndex + 1) + ' / ' + shadowSegments.length;
        if (time) time.textContent = formatSeconds(seg.start) + ' – ' + formatSeconds(seg.end);

        resetShadowResultUI();
        setShadowStatus(isShadowRecordMode() ? SHADOW_I18N.idleRecordStatus : SHADOW_I18N.idleStatus);
        updateShadowMicButtonUI();

        // Position YouTube at the beginning of this sentence and keep it paused (no audio outside YouTube).
        if (ytPlayer && typeof ytPlayer.seekTo === 'function') {
            try { ytPlayer.seekTo(seg.start, true); ytPlayer.pauseVideo(); } catch (e) {}
        }
        if (currentActiveIndex !== seg.lineIndex && typeof setActiveLine === 'function') {
            try { setActiveLine(seg.lineIndex); } catch (e) {}
        }
    }

    function clearShadowTimers() {
        if (shadowSilenceTimer) clearTimeout(shadowSilenceTimer);
        if (shadowMaxTimer) clearTimeout(shadowMaxTimer);
        shadowSilenceTimer = null;
        shadowMaxTimer = null;
    }

    function shadowClearAdvanceTimer() {
        if (shadowAdvanceTimer) clearTimeout(shadowAdvanceTimer);
        shadowAdvanceTimer = null;
    }

    function stopShadowUserAudio() {
        if (shadowUserAudioEl && !shadowUserAudioEl.paused) {
            try { shadowUserAudioEl.pause(); } catch (e) {}
        }
    }

    // Cancel any active capture without scoring partial results.
    function cancelShadowCapture(silent = true) {
        shadowCaptureToken++;
        shadowDiscardCapture = true;
        clearShadowTimers();
        if (shadowRecognition) {
            try { shadowRecognition.onresult = null; shadowRecognition.onerror = null; shadowRecognition.onend = null; shadowRecognition.abort(); } catch (e) {}
            shadowRecognition = null;
        }
        if (shadowMediaRecorder && shadowMediaRecorder.state !== 'inactive') {
            shadowDiscardRecording = true;
            try { shadowMediaRecorder.stop(); } catch (e) {}
        }
        shadowMediaRecorder = null;
        stopShadowMediaTracks();
        shadowListening = false;
        updateShadowMicButtonUI();
        if (!silent) setShadowStatus(isShadowRecordMode() ? SHADOW_I18N.idleRecordStatus : SHADOW_I18N.idleStatus);
    }

    function stopShadowMediaTracks() {
        if (shadowMediaStream) {
            shadowMediaStream.getTracks().forEach((t) => { try { t.stop(); } catch (e) {} });
            shadowMediaStream = null;
        }
    }

    function toggleShadowCapture() {
        shadowClearAdvanceTimer();
        if (shadowListening) {
            stopShadowCapture();
        } else {
            startShadowCapture();
        }
    }

    function startShadowCapture() {
        if (!shadowSegments.length) return;
        shadowClearAdvanceTimer();
        stopShadowUserAudio();
        if (typeof clearActiveSegmentLoop === 'function') clearActiveSegmentLoop();
        try { ytPlayer?.pauseVideo(); } catch (e) {}

        if (isShadowRecordMode()) startShadowRecording();
        else startShadowSpeechRecognition();
    }

    function stopShadowCapture() {
        clearShadowTimers();
        if (isShadowRecordMode() || shadowMediaRecorder) {
            if (shadowMediaRecorder && shadowMediaRecorder.state !== 'inactive') {
                try { shadowMediaRecorder.stop(); } catch (e) { finalizeShadowRecordingIdle(); }
            } else {
                finalizeShadowRecordingIdle();
            }
            return;
        }
        if (shadowRecognition) {
            try { shadowRecognition.stop(); } catch (e) {}
        } else {
            shadowListening = false;
            updateShadowMicButtonUI();
        }
    }

    function restartShadowSilenceTimer(token) {
        if (shadowSilenceTimer) clearTimeout(shadowSilenceTimer);
        shadowSilenceTimer = setTimeout(() => {
            if (token !== shadowCaptureToken || !shadowListening) return;
            try { shadowRecognition?.stop(); } catch (e) {}
        }, 1800);
    }

    function startShadowSpeechRecognition() {
        if (!srConstructor) {
            shadowForceRecord = true;
            updateShadowEngineUI();
            startShadowRecording();
            return;
        }

        cancelShadowCapture();
        const token = ++shadowCaptureToken;
        shadowDiscardCapture = false;
        shadowHeardFinal = '';
        shadowHeardInterim = '';

        try {
            const rec = new srConstructor();
            shadowRecognition = rec;
            rec.lang = 'en-US';
            rec.interimResults = true;
            rec.continuous = true;

            rec.onstart = () => {
                if (token !== shadowCaptureToken) return;
                shadowListening = true;
                updateShadowMicButtonUI();
                setShadowStatus(SHADOW_I18N.listeningStatus);
                restartShadowSilenceTimer(token);
            };

            rec.onresult = (event) => {
                if (token !== shadowCaptureToken) return;
                let interim = '';
                for (let i = event.resultIndex; i < event.results.length; i++) {
                    const transcriptPiece = event.results[i][0]?.transcript || '';
                    if (event.results[i].isFinal) shadowHeardFinal += transcriptPiece + ' ';
                    else interim += transcriptPiece + ' ';
                }
                shadowHeardInterim = interim.trim();
                const combined = (shadowHeardFinal + ' ' + shadowHeardInterim).trim();
                const liveEl = document.getElementById('shadow-live-text');
                if (liveEl) {
                    liveEl.textContent = combined;
                    liveEl.classList.toggle('hidden', !combined);
                }
                restartShadowSilenceTimer(token);
            };

            rec.onerror = (event) => {
                if (token !== shadowCaptureToken) return;
                const err = event?.error || '';
                clearShadowTimers();
                if (err === 'aborted') return;

                if (err === 'network') {
                    shadowDiscardCapture = true;
                    shadowListening = false;
                    try { shadowRecognition?.abort(); } catch (e) {}
                    shadowRecognition = null;
                    shadowForceRecord = true;
                    updateShadowEngineUI(SHADOW_I18N.fallbackNetworkNote);
                    setShadowStatus(SHADOW_I18N.networkFallbackMsg);
                    return;
                }

                shadowDiscardCapture = true;
                shadowListening = false;
                updateShadowMicButtonUI();

                if (err === 'not-allowed' || err === 'service-not-allowed') {
                    setShadowStatus(SHADOW_I18N.micPermissionError);
                    updateShadowEngineUI();
                } else if (err === 'no-speech') {
                    setShadowStatus(SHADOW_I18N.micNoSpeech);
                } else {
                    // Other SR errors: if we have usable words, evaluate them; otherwise explain.
                    const partial = (shadowHeardFinal + ' ' + shadowHeardInterim).trim();
                    if (partial) {
                        evaluateShadowSpeech(partial);
                    } else {
                        shadowForceRecord = true;
                        updateShadowEngineUI(SHADOW_I18N.fallbackNetworkNote);
                        setShadowStatus(SHADOW_I18N.micInitError);
                    }
                }
            };

            rec.onend = () => {
                clearShadowTimers();
                if (token !== shadowCaptureToken) return;
                shadowListening = false;
                shadowRecognition = null;
                updateShadowMicButtonUI();

                if (shadowDiscardCapture) return;
                const heard = (shadowHeardFinal + ' ' + shadowHeardInterim).trim();
                if (heard) evaluateShadowSpeech(heard);
                else setShadowStatus(SHADOW_I18N.micNoSpeech);
            };

            setShadowStatus(SHADOW_I18N.listeningStatus);
            rec.start();

            // Safety max duration so the mic never stays open indefinitely.
            const seg = currentShadowSegment();
            const maxMs = seg ? Math.min(22000, Math.max(10000, seg.text.split(/\s+/).length * 1300 + 5000)) : 15000;
            shadowMaxTimer = setTimeout(() => {
                if (token === shadowCaptureToken && shadowListening) {
                    try { rec.stop(); } catch (e) {}
                }
            }, maxMs);
        } catch (e) {
            shadowListening = false;
            shadowForceRecord = true;
            updateShadowEngineUI();
            startShadowRecording();
        }
    }

    async function startShadowRecording() {
        if (!navigator.mediaDevices?.getUserMedia || typeof MediaRecorder === 'undefined') {
            setShadowStatus(SHADOW_I18N.recordUnsupported);
            return;
        }

        try {
            const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
            // If mode changed while permission prompt was open, release mic immediately.
            if (lessonMode !== 'shadow' || isShadowRecordMode() === false) {
                stream.getTracks().forEach(t => t.stop());
                return;
            }

            shadowMediaStream = stream;
            shadowDiscardRecording = false;
            shadowRecordChunks = [];

            let mimeType = '';
            ['audio/webm;codecs=opus', 'audio/webm', 'audio/mp4', 'audio/ogg'].forEach((m) => {
                if (!mimeType && MediaRecorder.isTypeSupported && MediaRecorder.isTypeSupported(m)) mimeType = m;
            });

            const recorder = mimeType ? new MediaRecorder(stream, { mimeType }) : new MediaRecorder(stream);
            shadowMediaRecorder = recorder;

            recorder.ondataavailable = (e) => {
                if (e.data && e.data.size > 0) shadowRecordChunks.push(e.data);
            };

            recorder.onstop = () => {
                stopShadowMediaTracks();
                shadowMediaRecorder = null;
                shadowListening = false;
                updateShadowMicButtonUI();

                if (shadowDiscardRecording || !shadowRecordChunks.length) {
                    shadowRecordChunks = [];
                    setShadowStatus(SHADOW_I18N.idleRecordStatus);
                    return;
                }

                finalizeShadowRecordingIdle(true);
                const blob = new Blob(shadowRecordChunks, { type: recorder.mimeType || 'audio/webm' });
                shadowRecordChunks = [];
                if (shadowLastBlobUrl) {
                    try { URL.revokeObjectURL(shadowLastBlobUrl); } catch (e) {}
                }
                shadowLastBlobUrl = URL.createObjectURL(blob);
                shadowUserHasRecording = true;

                const playBtn = document.getElementById('shadow-play-recording-btn');
                if (playBtn) playBtn.disabled = false;
                document.getElementById('shadow-record-fallback')?.classList.remove('hidden');
                setShadowStatus(SHADOW_I18N.recordReady);
            };

            shadowListening = true;
            updateShadowMicButtonUI();
            setShadowStatus(SHADOW_I18N.recordingStatus);
            recorder.start(200);

            clearShadowTimers();
            shadowMaxTimer = setTimeout(() => {
                if (shadowMediaRecorder === recorder && recorder.state !== 'inactive') {
                    try { recorder.stop(); } catch (e) {}
                }
            }, 20000);
        } catch (err) {
            shadowListening = false;
            stopShadowMediaTracks();
            updateShadowMicButtonUI();
            setShadowStatus(SHADOW_I18N.recordFailed);
        }
    }

    function finalizeShadowRecordingIdle() {
        clearShadowTimers();
        stopShadowMediaTracks();
        shadowListening = false;
        shadowMediaRecorder = null;
        updateShadowMicButtonUI();
    }

    function shadowPlayUserRecording() {
        if (!shadowLastBlobUrl) return;
        stopShadowUserAudio();
        try { ytPlayer?.pauseVideo(); } catch (e) {}
        // Created ONLY on explicit user click to hear their OWN recorded voice (never lesson audio/TTS).
        const audio = new Audio(shadowLastBlobUrl);
        shadowUserAudioEl = audio;
        audio.play().catch(() => {});
    }

    function shadowCompareAB() {
        const seg = currentShadowSegment();
        if (!seg) return;
        shadowClearAdvanceTimer();
        stopShadowUserAudio();
        cancelShadowCapture();
        // A: YouTube original segment -> B: user's own recording.
        playSegmentRange(seg.start, seg.end, {
            loops: 1,
            onDone: () => {
                if (lessonMode === 'shadow' && currentShadowSegment() === seg) {
                    setTimeout(() => {
                        if (lessonMode === 'shadow') shadowPlayUserRecording();
                    }, 450);
                }
            }
        });
    }

    function markShadowSelfCheck(passed) {
        const seg = currentShadowSegment();
        if (!seg) return;
        shadowClearAdvanceTimer();
        stopShadowUserAudio();
        const words = decodeHtml(seg.text).split(/\s+/).filter(Boolean);
        shadowStatuses = words.map(w => ({ word: w, status: passed ? 'correct' : 'missed', heard: '' }));
        renderShadowTarget(shadowStatuses);

        const scoreCard = document.getElementById('shadow-score-card');
        const pctEl = document.getElementById('shadow-score-percent');
        const msgEl = document.getElementById('shadow-score-message');
        if (scoreCard) scoreCard.classList.remove('hidden');
        if (pctEl) pctEl.textContent = passed ? '✓' : '↻';
        if (msgEl) msgEl.textContent = passed ? SHADOW_I18N.selfCheckPass : SHADOW_I18N.selfCheckFail;
        if (passed) {
            saveShadowScore(seg.id, 100);
            scheduleShadowAutoAdvance(1800);
        }
    }

    function evaluateShadowSpeech(heardText) {
        const seg = currentShadowSegment();
        if (!seg) return;
        shadowStatuses = compareShadowWords(seg.text, heardText);
        renderShadowTarget(shadowStatuses);

        const heardBox = document.getElementById('shadow-heard-box');
        const heardEl = document.getElementById('shadow-heard-text');
        if (heardBox && heardEl) {
            heardEl.textContent = heardText;
            heardBox.classList.remove('hidden');
        }

        const totalWords = shadowStatuses.length || 1;
        const correctCount = shadowStatuses.filter(s => s.status === 'correct').length;
        const score = Math.round((correctCount / totalWords) * 100);

        const scoreCard = document.getElementById('shadow-score-card');
        const pctEl = document.getElementById('shadow-score-percent');
        const msgEl = document.getElementById('shadow-score-message');
        if (scoreCard) scoreCard.classList.remove('hidden');
        if (pctEl) {
            pctEl.textContent = score + '%';
            pctEl.style.color = score >= 75 ? '#155EEF' : (score >= 50 ? '#b45309' : '#dc2626');
        }
        if (msgEl) {
            msgEl.textContent = score >= 85 ? SHADOW_I18N.scoreGreat : (score >= 70 ? SHADOW_I18N.scoreGood : SHADOW_I18N.scoreTry);
        }

        saveShadowScore(seg.id, score);
        if (score >= 80) scheduleShadowAutoAdvance(2000);
    }

    function scheduleShadowAutoAdvance(delayMs) {
        shadowClearAdvanceTimer();
        const expectedIndex = shadowIndex;
        shadowAdvanceTimer = setTimeout(() => {
            shadowAdvanceTimer = null;
            if (shadowIndex === expectedIndex && lessonMode === 'shadow' && !shadowListening) {
                shadowNext();
            }
        }, delayMs);
    }

    function shadowListenOriginal() {
        const seg = currentShadowSegment();
        if (!seg) return;
        shadowClearAdvanceTimer();
        stopShadowUserAudio();
        cancelShadowCapture();
        setShadowStatus(SHADOW_I18N.playingOriginal);
        const loops = getShadowLoops();
        const expectedIdx = shadowIndex;
        const ok = playSegmentRange(seg.start, seg.end, {
            loops,
            onDone: () => {
                if (lessonMode === 'shadow' && shadowIndex === expectedIdx) {
                    setShadowStatus(isShadowRecordMode() ? SHADOW_I18N.idleRecordStatus : SHADOW_I18N.idleStatus);
                }
            }
        });
        if (!ok) setTimeout(() => playSegmentRange(seg.start, seg.end, { loops }), 1000);
    }

    function shadowListenThenSpeak() {
        const seg = currentShadowSegment();
        if (!seg) return;
        shadowClearAdvanceTimer();
        stopShadowUserAudio();
        cancelShadowCapture();
        setShadowStatus(SHADOW_I18N.playingOriginal);
        const expectedIdx = shadowIndex;
        const started = playSegmentRange(seg.start, seg.end, {
            loops: 1,
            onDone: () => {
                if (lessonMode === 'shadow' && shadowIndex === expectedIdx) {
                    startShadowCapture();
                }
            }
        });
        if (!started) {
            setTimeout(() => { if (lessonMode === 'shadow' && shadowIndex === expectedIdx) startShadowCapture(); }, 1200);
        }
    }

    function shadowPrev() {
        shadowClearAdvanceTimer();
        cancelShadowCapture();
        stopShadowUserAudio();
        if (typeof clearActiveSegmentLoop === 'function') clearActiveSegmentLoop();
        if (!shadowSegments.length) return;
        shadowIndex = (shadowIndex - 1 + shadowSegments.length) % shadowSegments.length;
        renderShadowSegmentView();
    }

    function shadowNext() {
        shadowClearAdvanceTimer();
        cancelShadowCapture();
        stopShadowUserAudio();
        if (typeof clearActiveSegmentLoop === 'function') clearActiveSegmentLoop();
        if (!shadowSegments.length) return;
        shadowIndex = (shadowIndex + 1) % shadowSegments.length;
        renderShadowSegmentView();
    }

    function openShadowingAt(index, autoPractice = true) {
        if (!shadowSegments.length) return;
        cancelShadowCapture();
        shadowClearAdvanceTimer();
        stopShadowUserAudio();
        if (typeof clearActiveSegmentLoop === 'function') clearActiveSegmentLoop();
        try { ytPlayer?.pauseVideo(); } catch (e) {}

        const foundIdx = shadowSegments.findIndex(s => s.lineIndex === index);
        shadowIndex = foundIdx >= 0 ? foundIdx : Math.max(0, Math.min(shadowSegments.length - 1, Number(index) || 0));
        shadowInitializedView = true;

        if (typeof switchLessonMode === 'function') switchLessonMode('shadow');
        renderShadowSegmentView();
        if (autoPractice) {
            // Play YouTube model once, then automatically start mic/recorder for the learner.
            setTimeout(() => shadowListenThenSpeak(), 60);
        }
    }

    function shadowToggleEngineMode() {
        if (!srSupported) return;
        cancelShadowCapture();
        shadowClearAdvanceTimer();
        shadowForceRecord = !shadowForceRecord;
        updateShadowEngineUI();
    }

    // Entering Shadow tab directly: focus current transcript line and prepare card (no surprise mic).
    window.addEventListener('lesson-mode-change', (event) => {
        const mode = event.detail?.mode;
        if (mode === 'shadow') {
            if (!shadowInitializedView) {
                shadowInitializedView = true;
                const activeLine = (typeof currentActiveIndex !== 'undefined' && currentActiveIndex >= 0) ? currentActiveIndex : 0;
                const found = shadowSegments.findIndex(s => s.lineIndex === activeLine);
                shadowIndex = found >= 0 ? found : 0;
            }
            updateShadowEngineUI();
            renderShadowSegmentView();
        } else {
            // Leaving Shadowing: release mic & recorder tracks immediately, cancel timers & loops.
            shadowClearAdvanceTimer();
            cancelShadowCapture(true);
            stopShadowUserAudio();
            if (typeof clearActiveSegmentLoop === 'function') clearActiveSegmentLoop();
        }
    });

    window.addEventListener('beforeunload', () => {
        cancelShadowCapture(true);
        if (shadowLastBlobUrl) {
            try { URL.revokeObjectURL(shadowLastBlobUrl); } catch (e) {}
        }
    });

    // Initial render of existing best shadow scores on transcript badges.
    if (typeof renderTranscriptShadowBadges === 'function') renderTranscriptShadowBadges();
    updateShadowEngineUI();

    // Expose handlers used by inline Blade buttons & player-scripts.
    window.openShadowingAt = openShadowingAt;
    window.toggleShadowCapture = toggleShadowCapture;
    window.shadowListenOriginal = shadowListenOriginal;
    window.shadowListenThenSpeak = shadowListenThenSpeak;
    window.shadowPrev = shadowPrev;
    window.shadowNext = shadowNext;
    window.shadowPlayUserRecording = shadowPlayUserRecording;
    window.shadowCompareAB = shadowCompareAB;
    window.markShadowSelfCheck = markShadowSelfCheck;
    window.shadowToggleEngineMode = shadowToggleEngineMode;
    window.shadowClearAdvanceTimer = shadowClearAdvanceTimer;
})();
</script>
@endpush

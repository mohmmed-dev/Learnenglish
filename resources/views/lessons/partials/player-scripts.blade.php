{{--
    Partial: Lesson Player Styles & JavaScript
    Handles:
    - Transcript / Test mode switching (single persistent YouTube player)
    - Active speaking line highlight + synchronized auto-follow scroll
    - YouTube IFrame API time synchronization (video only, no audio/TTS)
    - Speed control, -5s/+5s skip, transcript search
    - Selection translation popup and flashcard saving
--}}
@push('styles')
<style>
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
        transcriptItems.push({
            element: el,
            index: index,
            start: parseTimestampToSeconds(el.getAttribute('data-start')),
            end: parseTimestampToSeconds(el.getAttribute('data-end')),
            text: el.getAttribute('data-text') || ''
        });
    });

    // Two modes: synchronized transcript scrolling | interactive test.
    function switchLessonMode(mode) {
        const isTest = mode === 'test';
        lessonMode = isTest ? 'test' : 'transcript';

        const transcriptPanel = document.getElementById('transcript-mode-panel');
        const testPanel = document.getElementById('test-mode-panel');
        const playerSlot = document.getElementById('lesson-player-slot');
        const tabTranscript = document.getElementById('lesson-tab-transcript');
        const tabTest = document.getElementById('lesson-tab-test');

        if (transcriptPanel) transcriptPanel.classList.toggle('hidden', isTest);
        if (testPanel) testPanel.classList.toggle('hidden', !isTest);
        if (playerSlot) {
            playerSlot.classList.toggle('lg:col-span-12', isTest);
            playerSlot.classList.toggle('lg:col-span-7', !isTest);
        }

        [ [tabTranscript, !isTest], [tabTest, isTest] ].forEach(([tab, active]) => {
            if (!tab) return;
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
            tab.classList.toggle('tab-active', active);
            tab.classList.toggle('bg-base-100', active);
            tab.classList.toggle('text-primary', active);
            tab.classList.toggle('shadow-xs', active);
        });

        if (!isTest && currentActiveIndex >= 0 && autoScrollEnabled) {
            scrollTranscriptToElement(transcriptItems[currentActiveIndex]?.element);
        }
    }

    // Auto-follow toggles (desktop + mobile). Keep both in sync.
    const autoScrollCheckboxes = [
        document.getElementById('autoscroll-toggle'),
        document.getElementById('autoscroll-toggle-mobile')
    ].filter(Boolean);
    autoScrollCheckboxes.forEach((checkbox) => {
        checkbox.addEventListener('change', (e) => {
            autoScrollEnabled = e.target.checked;
            autoScrollCheckboxes.forEach((other) => { other.checked = autoScrollEnabled; });
        });
    });

    function scrollTranscriptToElement(el) {
        const container = document.getElementById('transcript-scroll-area');
        if (!container || !el) return;
        const targetTop = el.offsetTop - (container.clientHeight / 2) + (el.clientHeight / 2);
        container.scrollTo({ top: Math.max(0, targetTop), behavior: 'smooth' });
    }

    function onTimeUpdate(currentTime) {
        if (transcriptItems.length === 0) return;

        let matchedIndex = -1;
        for (let i = 0; i < transcriptItems.length; i++) {
            const item = transcriptItems[i];
            if (currentTime >= item.start && currentTime <= item.end) {
                matchedIndex = i;
                break;
            }
        }
        if (matchedIndex === -1) {
            for (let i = transcriptItems.length - 1; i >= 0; i--) {
                if (currentTime >= transcriptItems[i].start) {
                    matchedIndex = i;
                    break;
                }
            }
        }

        if (matchedIndex !== -1 && matchedIndex !== currentActiveIndex) {
            setActiveLine(matchedIndex);
        }
    }

    // Highlights and scrolls to the currently spoken line inside #transcript-scroll-area only.
    function setActiveLine(index) {
        if (index < 0 || index >= transcriptItems.length) return;

        if (currentActiveIndex >= 0 && transcriptItems[currentActiveIndex]) {
            transcriptItems[currentActiveIndex].element.classList.remove('active-speaking');
        }

        currentActiveIndex = index;
        const currentItem = transcriptItems[index];
        currentItem.element.classList.add('active-speaking');

        const statusEl = document.getElementById('active-line-status');
        const timeEl = document.getElementById('active-line-time');
        if (statusEl) {
            statusEl.textContent = currentItem.element.querySelector('.sentence-text')?.textContent.trim() || '';
        }
        if (timeEl) {
            timeEl.textContent = formatSeconds(currentItem.start);
        }

        // Scroll only while the transcript mode is visible and auto-follow is enabled.
        const transcriptPanel = document.getElementById('transcript-mode-panel');
        const transcriptVisible = transcriptPanel && !transcriptPanel.classList.contains('hidden');
        if (autoScrollEnabled && transcriptVisible) {
            scrollTranscriptToElement(currentItem.element);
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
        setActiveLine(index);
    }

    function playLessonAt(seconds) {
        if (ytPlayer && typeof ytPlayer.seekTo === 'function') {
            ytPlayer.seekTo(Math.max(0, Number(seconds) || 0), true);
            ytPlayer.playVideo();
        }
    }

    function togglePlayPause() {
        if (ytPlayer && typeof ytPlayer.getPlayerState === 'function') {
            if (ytPlayer.getPlayerState() === 1) {
                ytPlayer.pauseVideo();
            } else {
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
    }

    window.onYouTubeIframeAPIReady = function() {
        const iframe = document.getElementById('youtube-player');
        if (!iframe) return;
        ytPlayer = new YT.Player('youtube-player', {
            events: { 'onStateChange': onPlayerStateChange }
        });
    };

    let ytInterval = null;
    function onPlayerStateChange(event) {
        if (event.data === YT.PlayerState.PLAYING) {
            updatePlayBtnState(true);
            if (ytInterval) clearInterval(ytInterval);
            ytInterval = setInterval(() => {
                if (ytPlayer && typeof ytPlayer.getCurrentTime === 'function') {
                    onTimeUpdate(ytPlayer.getCurrentTime());
                }
            }, 300);
        } else {
            updatePlayBtnState(false);
            if (ytInterval) clearInterval(ytInterval);
        }
    }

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

    function filterTranscript() {
        const query = document.getElementById('transcript-search').value.toLowerCase().trim();
        document.querySelectorAll('.transcript-item').forEach(el => {
            const text = el.getAttribute('data-text') || '';
            el.style.display = text.includes(query) ? 'flex' : 'none';
        });
    }

    // Translation Popup & Flashcard Save System
    const LESSON_ID   = {{ $lesson->id }};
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

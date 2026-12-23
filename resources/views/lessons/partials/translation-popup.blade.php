{{--
    Partial: Translation Popup & Flashcard Toast
    Appears when a learner selects English text in the transcript.
    Provides instant translation, TTS pronunciation, and one-click flashcard saving.
--}}
<div
    id="translation-popup"
    class="fixed z-[100000010] hidden max-w-[320px] w-[320px] rounded-2xl border border-base-300 bg-base-100 shadow-2xl overflow-hidden"
    style="pointer-events: auto;"
    role="dialog"
    aria-label="{{ __('Selected Phrase') }}"
>
    {{-- Popup Header --}}
    <div class="bg-primary/5 px-4 pt-3 pb-2 border-b border-base-300">
        <div class="flex items-center justify-between gap-2">
            <span class="text-[10px] font-bold uppercase tracking-widest text-primary">{{ __('Selected Phrase') }}</span>
            <button type="button" onclick="hideTranslationPopup()" class="btn btn-ghost btn-xs btn-circle" title="{{ __('Close') }}" aria-label="{{ __('Close') }}">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <p id="popup-original" class="mt-1 text-sm font-semibold text-base-content leading-snug line-clamp-2"></p>
    </div>

    {{-- Translation Body --}}
    <div class="px-4 py-3">
        <div class="flex items-start gap-2">
            <span class="badge badge-soft badge-success badge-xs font-bold uppercase shrink-0 mt-1">
                {{ strtoupper(app()->getLocale() === 'en' ? 'ar' : app()->getLocale()) }}
            </span>
            <p id="popup-translation" class="text-sm font-bold text-success leading-snug flex-1 min-h-[1.5rem]">
                <span class="loading loading-dots loading-xs text-base-content/50"></span>
            </p>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="flex items-center gap-2 px-4 pb-3">
        <button
            type="button"
            onclick="speakSelectedText()"
            class="btn btn-xs btn-ghost rounded-lg gap-1 text-primary hover:bg-primary/10 font-semibold"
            title="{{ __('Listen to pronunciation') }}"
        >
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z"/>
            </svg>
            <span>{{ __('Listen') }}</span>
        </button>

        @auth
            <button
                type="button"
                id="save-flashcard-btn"
                onclick="saveToFlashcard()"
                class="btn btn-xs btn-primary rounded-lg gap-1 font-bold shadow-xs flex-1"
            >
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 3H7a2 2 0 00-2 2v16l7-3 7 3V5a2 2 0 00-2-2z"/>
                </svg>
                <span id="save-btn-label">{{ __('Save to Flashcards') }}</span>
            </button>
        @else
            <a href="{{ route('provider.redirect', 'google') }}" class="btn btn-xs btn-outline btn-primary rounded-lg gap-1 flex-1 font-semibold">
                {{ __('Sign in to save') }}
            </a>
        @endauth
    </div>
</div>

{{-- Flashcard Feedback Toast --}}
<div
    id="flashcard-toast"
    class="toast toast-bottom toast-center hidden z-[100000010]"
    role="status"
    aria-live="polite"
>
    <div class="flex items-center gap-2 rounded-2xl bg-success px-5 py-3 shadow-xl text-success-content text-sm font-bold">
        <span id="toast-message">{{ __('Saved to Flashcards!') }}</span>
    </div>
</div>

@extends('layout.app')

@section('content')

{{-- ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚Â
     TRANSLATION + SAVE-TO-FLASHCARD POPUP
     Appears when user selects any text on the page
ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚ÂÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢Ãƒâ€šÃ‚Â --}}
<div
    id="translation-popup"
    class="fixed z-[9999] hidden max-w-[320px] w-[320px] rounded-2xl border border-base-200 bg-base-100 shadow-2xl dark:border-base-content/15 dark:bg-base-200 overflow-hidden"
    style="pointer-events: auto; z-index: 100000010;"
>
    {{-- Header --}}
    <div class="bg-[#0066E6]/5 dark:bg-[#0066E6]/15 px-4 pt-3 pb-2 border-b border-base-200/60 dark:border-base-content/10">
        <div class="flex items-center justify-between gap-2">
            <span class="text-[10px] font-bold uppercase tracking-widest text-[#0066E6]">{{ __('Selected Phrase') }}</span>
            <button onclick="hideTranslationPopup()" class="rounded-lg p-0.5 hover:bg-base-200 text-base-content/40 hover:text-base-content transition-colors" title="{{ __('Close') }}">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <p id="popup-original" class="mt-1 text-sm font-semibold text-base-content leading-snug line-clamp-2"></p>
    </div>

    {{-- Translation Body --}}
    <div class="px-4 py-3">
        <div class="flex items-start gap-2">
            <span class="mt-0.5 rounded-md bg-emerald-500/10 px-1.5 py-0.5 text-[10px] font-bold text-emerald-600 dark:text-emerald-400 uppercase shrink-0">
                {{ strtoupper(app()->getLocale() === 'en' ? 'ar' : app()->getLocale()) }}
            </span>
            <p id="popup-translation" class="text-sm font-bold text-emerald-700 dark:text-emerald-300 leading-snug flex-1 min-h-[1.5rem]">
                <span class="inline-flex gap-0.5 items-center text-base-content/40">
                    <span class="h-1.5 w-1.5 rounded-full bg-current animate-bounce [animation-delay:0s]"></span>
                    <span class="h-1.5 w-1.5 rounded-full bg-current animate-bounce [animation-delay:0.15s]"></span>
                    <span class="h-1.5 w-1.5 rounded-full bg-current animate-bounce [animation-delay:0.3s]"></span>
                </span>
            </p>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="flex items-center gap-2 px-4 pb-3">
        {{-- Speak English --}}
        <button
            onclick="speakSelectedText()"
            class="btn btn-xs btn-ghost rounded-lg gap-1 text-[#0066E6] hover:bg-[#0066E6]/10 font-semibold"
            title="{{ __('Listen to pronunciation') }}"
        >
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z"/>
            </svg>
            <span>{{ __('Listen') }}</span>
        </button>

        @auth
        {{-- Save to Flashcards --}}
        <button
            id="save-flashcard-btn"
            onclick="saveToFlashcard()"
            class="btn btn-xs btn-primary rounded-lg gap-1 font-bold shadow-sm flex-1"
        >
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 3H7a2 2 0 00-2 2v16l7-3 7 3V5a2 2 0 00-2-2z"/>
            </svg>
            <span id="save-btn-label">{{ __('Save to Flashcards') }}</span>
        </button>
        @endauth

        @guest
        <a href="{{ route('provider.redirect', 'google') }}" class="btn btn-xs btn-outline btn-primary rounded-lg gap-1 flex-1 font-semibold">
            {{ __('Sign in to save') }}
        </a>
        @endguest
    </div>
</div>

{{-- Toast notification --}}
<div
    id="flashcard-toast"
    class="fixed bottom-6 left-1/2 -translate-x-1/2 hidden"
    style="z-index: 100000010;"
>
    <div class="flex items-center gap-2 rounded-2xl bg-emerald-600 px-5 py-3 shadow-xl text-white text-sm font-bold">
        <span>ÃƒÆ’Ã‚Â°Ãƒâ€¦Ã‚Â¸Ãƒâ€ Ã¢â‚¬â„¢Ãƒâ€šÃ‚Â</span>
        <span id="toast-message">{{ __('Saved to Flashcards!') }}</span>
    </div>
</div>
<div class="py-6 sm:py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumbs & Quick Nav -->
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <nav class="flex items-center gap-2 text-xs font-semibold text-base-content/60 overflow-x-auto no-scrollbar py-1" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[#0066E6] transition-colors shrink-0">{{ __('Home') }}</a>
                <span class="text-base-content/30 shrink-0">/</span>
                <a href="{{ route('lessons.index') }}" class="hover:text-[#0066E6] transition-colors shrink-0">{{ __('Lessons') }}</a>
                @if($lesson->category)
                    <span class="text-base-content/30 shrink-0">/</span>
                    <a href="{{ route('categories.show', $lesson->category->slug) }}" class="hover:text-[#0066E6] transition-colors shrink-0">
                        {{ $lesson->category->name }}
                    </a>
                @endif
                <span class="text-base-content/30 shrink-0">/</span>
                <span class="text-base-content font-bold truncate max-w-xs">{{ $lesson->localized_title }}</span>
            </nav>

            <!-- Auto-scroll status indicator / toggle -->
            <div class="flex items-center gap-2">
                <label class="flex items-center gap-2 cursor-pointer select-none text-xs font-semibold text-base-content/75 bg-base-200/70 hover:bg-base-200 px-3 py-1.5 rounded-full transition-colors">
                    <input type="checkbox" id="autoscroll-toggle" checked class="checkbox checkbox-xs checkbox-primary" />
                    <span>{{ __('Auto-follow speech') }}</span>
                </label>
            </div>
        </div>

        <!-- Main Title And Description Header -->
        <div>
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div class="space-y-1.5 max-w-4xl">
                <div class="flex flex-wrap items-center gap-2">
                    @if($lesson->category)
                        <span class="rounded-full bg-[#0066E6]/10 px-3 py-0.5 text-xs font-bold text-[#0066E6]">
                            {{ $lesson->category->name }}
                        </span>
                    @endif
                    @if($lesson->playlist)
                        <a href="{{ route('playlists.show', $lesson->playlist->slug) }}" class="rounded-full bg-indigo-500/10 px-3 py-0.5 text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:bg-indigo-500/20 transition-colors">
                             {{ $lesson->playlist->localized_name }}
                        </a>
                    @endif
                    <span class="text-xs text-base-content/50">
                        {{ $lesson->created_at->format('M d, Y') }}
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-base-content tracking-tight leading-snug">
                    {{ $lesson->localized_title }}
                </h1>
            </div>

            <!-- Share & Return Actions -->
            <div class="flex items-center gap-2">
                <button
                    type="button"
                    onclick="copyCurrentUrl(this)"
                    class="btn btn-sm btn-ghost rounded-xl border border-base-300 text-xs font-semibold"
                >
                    <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />
                    </svg>
                    <span>{{ __('Share') }}</span>
                </button>
            </div>
        </div>
        <div class="collapse collapse-arrow bg-base-100 border mb-3 border-base-300 shadow-0">
            <input type="checkbox" />
            <div class="collapse-title font-semibold">{{ __('Description') }}</div>
            <div class="collapse-content text-sm leading-relaxed text-base-content/80 [&_p]:mb-3 [&_p:last-child]:mb-0 [&_ul]:mb-3 [&_ul]:list-disc [&_ul]:pl-5 [&_li]:mb-1 [&_strong]:text-base-content">
                {!! $lesson->localized_description !!}
            </div>
        </div>

        <!-- 2-Column Responsive Focus Grid -->
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 items-start">

            <!-- Left Column: Video & Audio Controls (Sticky on Desktop) -->
            <div class="lg:col-span-5 xl:col-span-5 space-y-5 lg:sticky lg:top-24">

                <!-- Video / Player Container -->
                <div class="overflow-hidden rounded-3xl border border-base-200 bg-slate-950 shadow-xl dark:border-base-content/10">
                    @if($youtubeId)
                        <div class="relative aspect-video w-full">
                            <iframe
                                id="youtube-player"
                                src="https://www.youtube-nocookie.com/embed/{{ $youtubeId }}?rel=0&enablejsapi=1&origin={{ urlencode(request()->getSchemeAndHttpHost()) }}"
                                title="{{ $lesson->localized_title }}"
                                class="absolute inset-0 h-full w-full border-0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen
                            ></iframe>
                        </div>
                    @elseif($lesson->image_url)
                        <div class="relative aspect-video w-full">
                            <img src="{{ $lesson->image_url }}" alt="{{ $lesson->localized_title }}" class="h-full w-full object-cover">
                            <div class="absolute inset-0 bg-slate-950/40 flex items-center justify-center">
                                <span class="flex h-16 w-16 items-center justify-center rounded-full bg-white/90 text-[#0066E6] shadow-xl">
                                    <svg class="ml-1 h-8 w-8 fill-current" viewBox="0 0 24 24">
                                        <polygon points="6 4 20 12 6 20 6 4"></polygon>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    @else
                        <div class="aspect-video w-full bg-linear-to-br from-[#0066E6] to-[#003e8c] flex items-center justify-center p-6 text-white text-center">
                            <div class="space-y-2">
                                <span class="text-4xl">ÃƒÆ’Ã‚Â°Ãƒâ€¦Ã‚Â¸Ãƒâ€¦Ã‚Â½Ãƒâ€šÃ‚Â§</span>
                                <h3 class="text-xl font-bold">{{ __('Audio & Shadowing') }}</h3>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Custom High-Performance Audio Player & Speed Controller -->
                <div class="rounded-3xl border border-base-200 bg-base-100 p-5 sm:p-6 shadow-md dark:border-base-content/10 space-y-4">

                    <!-- Audio Element (Native with custom interface or backup) -->
                    @if($lesson->audio_url)
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z"/>
                                    </svg>
                                </span>
                                <div>
                                    <h3 class="text-sm font-bold text-base-content">{{ __('Synchronized Audio') }}</h3>
                                    <p class="text-[11px] text-base-content/60">{{ __('Click any line to jump directly to it') }}</p>
                                </div>
                            </div>

                            <!-- Speed Controller Chips -->
                            <div class="flex items-center gap-1 bg-base-200/80 p-1 rounded-xl">
                                <button type="button" onclick="setPlaybackSpeed(0.75, this)" class="speed-btn px-2 py-0.5 text-[11px] font-bold rounded-lg text-base-content/70 hover:text-base-content">0.75x</button>
                                <button type="button" onclick="setPlaybackSpeed(1.0, this)" class="speed-btn px-2 py-0.5 text-[11px] font-bold rounded-lg bg-white dark:bg-slate-700 text-[#0066E6] dark:text-white shadow-xs">1x</button>
                                <button type="button" onclick="setPlaybackSpeed(1.25, this)" class="speed-btn px-2 py-0.5 text-[11px] font-bold rounded-lg text-base-content/70 hover:text-base-content">1.25x</button>
                            </div>
                        </div>
                        <audio id="lesson-audio" class="w-full h-10 rounded-xl" controls preload="metadata">
                            <source src="{{ $lesson->getAudioFileUrlAttribute() }}" type="audio/mpeg">
                            {{ __('Your browser does not support the audio element.') }}
                        </audio>

                        <!-- Active Sentence Status Bar -->
                        <div id="active-line-preview" class="rounded-2xl border border-dashed border-[#0066E6]/30 bg-[#0066E6]/5 p-3.5 flex items-center justify-between text-xs font-semibold text-[#0066E6]">
                            <div class="flex items-center gap-2 truncate">
                                <span class="flex h-2 w-2 rounded-full bg-[#0066E6] animate-ping"></span>
                                <span id="active-line-status" class="truncate">{{ __('Play audio or click a line to begin...') }}</span>
                            </div>
                            <span id="active-line-time" class="font-mono text-[11px] shrink-0 ml-2">--:--</span>
                        </div>
                    @else
                        <!-- Notice when lesson relies on YouTube audio -->
                        {{-- <div class="rounded-2xl bg-base-200/60 p-3.5 text-xs text-base-content/70 flex items-center gap-2.5">
                            <svg class="h-4 w-4 text-[#0066E6] shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/>
                            </svg>
                            <span>{{ __('Audio is playing from the video player above. Click any sentence to jump to that moment in the video!') }}</span>
                        </div> --}}
                    @endif

                    <!-- Jump Controls (Replay 5s, Skip 5s) -->
                    <div class="flex items-center justify-center gap-3 pt-1">
                        <button
                            type="button"
                            onclick="skipAudio(-5)"
                            class="btn btn-sm btn-ghost rounded-xl text-xs font-bold text-base-content/70 hover:text-[#0066E6] hover:bg-[#0066E6]/10 flex items-center gap-1"
                            title="{{ __('Rewind 5 seconds') }}"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                            </svg>
                            <span>-5s</span>
                        </button>

                        <button
                            type="button"
                            onclick="togglePlayPause()"
                            id="master-play-btn"
                            class="btn btn-sm btn-primary rounded-xl px-5 font-bold text-white shadow-md shadow-[#0066E6]/25"
                        >
                            <svg id="play-icon" class="h-4 w-4 fill-current mr-1" viewBox="0 0 24 24">
                                <polygon points="6 4 20 12 6 20 6 4"></polygon>
                            </svg>
                            <span id="play-text">{{ __('Play') }}</span>
                        </button>

                        <button
                            type="button"
                            onclick="skipAudio(5)"
                            class="btn btn-sm btn-ghost rounded-xl text-xs font-bold text-base-content/70 hover:text-[#0066E6] hover:bg-[#0066E6]/10 flex items-center gap-1"
                            title="{{ __('Forward 5 seconds') }}"
                        >
                            <span>+5s</span>
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Playlist Navigation (if part of playlist) -->
                @if($lesson->playlist)
                    <div class="rounded-3xl border border-base-200 bg-base-100 p-5 shadow-sm dark:border-base-content/10">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold uppercase tracking-wider text-[#0066E6]">{{ __('Playlist') }}</span>
                            <span class="text-xs font-bold text-base-content/60">{{ $lesson->playlist->lessons->count() }} {{ __('lessons') }}</span>
                        </div>
                        <h4 class="text-sm font-extrabold text-base-content mb-3 truncate">{{ $lesson->playlist->localized_name }}</h4>
                        <div class="max-h-48 overflow-y-auto space-y-1.5 pr-1">
                            @foreach($lesson->playlist->lessons as $plItem)
                                <a
                                    href="{{ route('lessons.show', $plItem->slug) }}"
                                    class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-semibold transition-colors {{ $plItem->id === $lesson->id ? 'bg-[#0066E6] text-white shadow-xs' : 'text-base-content/75 hover:bg-base-200' }}"
                                >
                                    <span class="font-mono text-[11px] opacity-70">{{ $loop->iteration }}.</span>
                                    <span class="truncate flex-1">{{ $plItem->title }}</span>
                                    @if($plItem->id === $lesson->id)
                                        <span class="text-[10px] font-bold">ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã¢â‚¬Å“Ãƒâ€šÃ‚Â¶</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right Column: Interactive Synchronized Body Sentences (The Core Lesson) -->
            <div class="lg:col-span-7 xl:col-span-7 space-y-4">
                <div class="rounded-3xl border border-base-200 bg-base-100 shadow-md p-6 sm:p-8 dark:border-base-content/10">

                    <!-- Header & Filter -->
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-base-200 pb-5 dark:border-base-content/10">
                        <div>
                            <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#0066E6]">
                                <span class="flex h-2 w-2 rounded-full bg-[#0066E6]"></span>
                                {{ __('Synchronized Audio Transcript') }}
                            </div>
                            <h2 class="text-xl sm:text-2xl font-black text-base-content mt-1">
                                {{ __('Follow & Shadow Line-by-Line') }}
                            </h2>
                            <p class="text-xs text-base-content/60 mt-0.5">
                                {{ __('Text highlights and moves automatically as the audio plays. Click any line to listen and repeat.') }}
                            </p>
                        </div>

                        <!-- Search in transcript -->
                        <div class="relative w-full sm:w-60">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-base-content/40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                            <input
                                type="text"
                                id="transcript-search"
                                placeholder="{{ __('Search phrases in transcript...') }}"
                                class="w-full rounded-xl border border-base-300 bg-base-200/50 py-2 pl-9 pr-3 text-xs font-medium text-base-content placeholder:text-base-content/40 focus:border-[#0066E6] focus:bg-base-100 focus:outline-none"
                                onkeyup="filterTranscript()"
                            />
                        </div>
                    </div>

                    <!-- Transcript Lines Feed -->
                    @if(!empty($transcriptLines))
                        <div
                            id="transcript-scroll-area"
                            class="space-y-3.5 mt-5 max-h-[700px] overflow-y-auto pr-2 scroll-smooth"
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
                                    class="transcript-item group relative flex items-start gap-4 rounded-2xl border-2 border-transparent bg-base-200/40 p-4 sm:p-5 transition-all duration-300 hover:bg-base-200/80 cursor-pointer"
                                    data-index="{{ $index }}"
                                    data-start="{{ $start }}"
                                    data-end="{{ $end }}"
                                    data-text="{{ strtolower($text) }}"
                                    onclick="jumpToLine({{ $index }}, '{{ $start }}')"
                                >
                                    <!-- Index / Play Indicator Icon -->
                                    <div class="flex flex-col items-center shrink-0 pt-0.5">
                                        <span class="line-badge flex h-8 w-8 items-center justify-center rounded-xl bg-base-300/80 text-xs font-bold text-base-content/75 transition-all group-hover:bg-[#0066E6] group-hover:text-white">
                                            {{ sprintf('%02d', $lineIndex) }}
                                        </span>
                                    </div>

                                    <!-- Content -->
                                    <div class="flex-1 space-y-1.5">
                                        <!-- Timing Badge -->
                                        @if($start)
                                            <div class="flex items-center gap-2">
                                            <span dir="ltr" class="timing-pill inline-flex items-center gap-1.5 rounded-lg bg-base-200/80 border border-base-300 px-2.5 py-1 font-mono text-xs font-medium text-base-content/80 hover:bg-primary/10 hover:text-primary hover:border-primary/30 transition-all cursor-pointer" title="{{ $start }} - {{ $end }}">
                                                <svg class="h-3 w-3 fill-current text-primary" viewBox="0 0 24 24">
                                                    <polygon points="6 4 20 12 6 20 6 4"></polygon>
                                                </svg>
                                                <span>{{ $cleanStart }}</span>
                                                @if($cleanEnd)
                                                    <span class="opacity-40 text-[10px]">ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â</span>
                                                    <span class="opacity-75">{{ $cleanEnd }}</span>
                                                @endif
                                            </span>

                                                <!-- Animated Sound wave badge (visible only when active) -->
                                                <span class="active-equalizer hidden items-center gap-0.5 text-[#0066E6]">
                                                    <span class="h-3 w-1 bg-[#0066E6] rounded-full animate-bounce"></span>
                                                    <span class="h-4 w-1 bg-[#0066E6] rounded-full animate-bounce [animation-delay:0.15s]"></span>
                                                    <span class="h-2 w-1 bg-[#0066E6] rounded-full animate-bounce [animation-delay:0.3s]"></span>
                                                </span>
                                            </div>
                                        @endif

                                        <!-- Sentence Text (Large, Crystal Clear Typography for Learners) -->
                                        <p class="sentence-text text-base sm:text-xl font-medium leading-relaxed text-base-content transition-colors">
                                            {{ $text }}
                                        </p>
                                    </div>

                                    <!-- Individual Audio/TTS, Save & Copy Actions -->
                                    <div class="flex flex-col items-center gap-1 shrink-0 opacity-70 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity" onclick="event.stopPropagation()">
                                        <button
                                            type="button"
                                            onclick="speakSentence('{{ addslashes($text) }}')"
                                            class="btn btn-ghost btn-circle btn-sm hover:bg-[#0066E6]/10 hover:text-[#0066E6]"
                                            title="{{ __('Listen to pronunciation (TTS)') }}"
                                        >
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z"/>
                                            </svg>
                                        </button>
                                        <button
                                            type="button"
                                            onclick="saveSentenceToFlashcards(this, '{{ addslashes($text) }}')"
                                            class="btn btn-ghost btn-circle btn-sm hover:bg-[#0066E6]/10 hover:text-[#0066E6]"
                                            title="{{ __('Save to Flashcards') }}"
                                        >
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 3H7a2 2 0 00-2 2v16l7-3 7 3V5a2 2 0 00-2-2z"/>
                                            </svg>
                                        </button>
                                        <button
                                            type="button"
                                            onclick="copyPhrase(this, '{{ addslashes($text) }}')"
                                            class="btn btn-ghost btn-circle btn-sm hover:bg-[#0066E6]/10 hover:text-[#0066E6]"
                                            title="{{ __('Copy sentence') }}"
                                        >
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 8V6a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-2M4 8h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2z"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <!-- No Body transcript available -->
                        <div class="rounded-3xl border border-dashed border-base-300 p-12 text-center dark:border-base-content/20">
                            <span class="text-3xl mb-2 block"></span>
                            <h3 class="text-base font-bold text-base-content">{{ __('No sentence body transcript attached') }}</h3>
                            <p class="text-xs text-base-content/60 mt-1 max-w-sm mx-auto">
                                {{ __('Upload an audio file or SRT/VTT file in the admin panel to automatically generate synchronized text for this lesson.') }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Synchronized Active Highlight Styling */
    .transcript-item.active-speaking {
        border-color: #0066E6 !important;
        background-color: rgba(0, 102, 230, 0.08) !important;
        box-shadow: 0 10px 25px -5px rgba(0, 102, 230, 0.18) !important;
        transform: scale(1.015);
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

    .transcript-item.active-speaking .timing-pill {
        background-color: #0066E6 !important;
        color: #ffffff !important;
    }

    .transcript-item.active-speaking .active-equalizer {
        display: inline-flex !important;
    }
</style>
@endpush

@push('scripts')
<script>
    // State
    const audioElement = document.getElementById('lesson-audio');
    let ytPlayer = null;
    let currentActiveIndex = -1;
    let autoScrollEnabled = true;

    // Convert string timestamp (00:00:05.500 or 00:05.500 or 5.5) to seconds (float)
    function parseTimestampToSeconds(ts) {
        if (!ts) return 0;
        const parts = ts.trim().split(':');
        if (parts.length === 3) {
            return parseFloat(parts[0]) * 3600 + parseFloat(parts[1]) * 60 + parseFloat(parts[2]);
        } else if (parts.length === 2) {
            return parseFloat(parts[0]) * 60 + parseFloat(parts[1]);
        }
        return parseFloat(ts) || 0;
    }

    // Pre-calculate line intervals for fast O(1) or binary lookup
    const transcriptItems = [];
    document.querySelectorAll('.transcript-item').forEach((el, index) => {
        const startSec = parseTimestampToSeconds(el.getAttribute('data-start'));
        let endSec = parseTimestampToSeconds(el.getAttribute('data-end'));

        // If endSec is missing or equal to startSec, assume 4 seconds span
        if (endSec <= startSec) {
            endSec = startSec + 4.5;
        }

        transcriptItems.push({
            element: el,
            index: index,
            start: startSec,
            end: endSec,
            text: el.getAttribute('data-text') || ''
        });
    });

    // Toggle Auto-scroll
    const autoScrollCheckbox = document.getElementById('autoscroll-toggle');
    if (autoScrollCheckbox) {
        autoScrollCheckbox.addEventListener('change', (e) => {
            autoScrollEnabled = e.target.checked;
        });
    }

    // Time synchronization handler
    function onTimeUpdate(currentTime) {
        if (transcriptItems.length === 0) return;

        // Find matching item
        let matchedIndex = -1;
        for (let i = 0; i < transcriptItems.length; i++) {
            const item = transcriptItems[i];
            if (currentTime >= item.start && currentTime <= item.end) {
                matchedIndex = i;
                break;
            }
        }

        // If not in a specific interval, find the closest preceding item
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

    // Set Active Line with smooth highlight and auto-scroll
    function setActiveLine(index) {
        if (index < 0 || index >= transcriptItems.length) return;

        // Remove active class from previous
        if (currentActiveIndex >= 0 && transcriptItems[currentActiveIndex]) {
            transcriptItems[currentActiveIndex].element.classList.remove('active-speaking');
        }

        currentActiveIndex = index;
        const currentItem = transcriptItems[index];
        currentItem.element.classList.add('active-speaking');

        // Update preview status bar
        const statusEl = document.getElementById('active-line-status');
        const timeEl = document.getElementById('active-line-time');
        if (statusEl) {
            statusEl.textContent = currentItem.element.querySelector('.sentence-text')?.textContent.trim() || '';
        }
        if (timeEl) {
            const mins = Math.floor(currentItem.start / 60);
            const secs = Math.floor(currentItem.start % 60);
            timeEl.textContent = `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
        }

        // Auto-scroll to center
        if (autoScrollEnabled) {
            currentItem.element.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }
    }

    // Jump to Line on User Click - Only Audio plays! (Prevents video & audio collision)
    function jumpToLine(index, timestamp) {
        // Selecting text to translate should not start playback
        const selection = window.getSelection();
        if (selection && !selection.isCollapsed && selection.toString().trim().length > 0) {
            return;
        }

        const seconds = parseTimestampToSeconds(timestamp);

        // If audio track exists, ONLY play the audio and pause the video!
        if (audioElement) {
            if (ytPlayer && typeof ytPlayer.pauseVideo === 'function') {
                ytPlayer.pauseVideo();
            }
            audioElement.currentTime = seconds;
            audioElement.play().catch(() => {});
            updatePlayBtnState(true);
        } else if (ytPlayer && typeof ytPlayer.seekTo === 'function') {
            // Only fallback to YouTube if no audio track exists
            ytPlayer.seekTo(seconds, true);
            ytPlayer.playVideo();
        }

        setActiveLine(index);
    }

    // Audio Element Listener
    if (audioElement) {
        audioElement.addEventListener('play', () => {
            // When audio plays, always pause YouTube to prevent annoying double audio
            if (ytPlayer && typeof ytPlayer.pauseVideo === 'function') {
                ytPlayer.pauseVideo();
            }
            updatePlayBtnState(true);
        });

        audioElement.addEventListener('timeupdate', () => {
            onTimeUpdate(audioElement.currentTime);
        });

        audioElement.addEventListener('pause', () => updatePlayBtnState(false));
    }

    // Master Play/Pause Toggle
    function togglePlayPause() {
        if (audioElement) {
            if (ytPlayer && typeof ytPlayer.pauseVideo === 'function') {
                ytPlayer.pauseVideo();
            }
            if (audioElement.paused) {
                audioElement.play();
                updatePlayBtnState(true);
            } else {
                audioElement.pause();
                updatePlayBtnState(false);
            }
        } else if (ytPlayer && typeof ytPlayer.getPlayerState === 'function') {
            const state = ytPlayer.getPlayerState();
            if (state === 1) { // playing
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
            playText.textContent = '{{ __("Pause") }}';
            if (playIcon) {
                playIcon.innerHTML = '<rect x="6" y="4" width="4" height="16"></rect><rect x="14" y="4" width="4" height="16"></rect>';
            }
        } else {
            playText.textContent = '{{ __("Play") }}';
            if (playIcon) {
                playIcon.innerHTML = '<polygon points="6 4 20 12 6 20 6 4"></polygon>';
            }
        }
    }

    // Skip Forward/Back
    function skipAudio(seconds) {
        if (audioElement) {
            audioElement.currentTime = Math.max(0, audioElement.currentTime + seconds);
        } else if (ytPlayer && typeof ytPlayer.getCurrentTime === 'function') {
            const cur = ytPlayer.getCurrentTime();
            ytPlayer.seekTo(Math.max(0, cur + seconds), true);
        }
    }

    // Speed Selector (0.75x, 1x, 1.25x)
    function setPlaybackSpeed(speed, btn) {
        if (audioElement) {
            audioElement.playbackRate = speed;
        }
        if (ytPlayer && typeof ytPlayer.setPlaybackRate === 'function') {
            ytPlayer.setPlaybackRate(speed);
        }

        document.querySelectorAll('.speed-btn').forEach(b => {
            b.classList.remove('bg-white', 'dark:bg-slate-700', 'text-[#0066E6]', 'dark:text-white', 'shadow-xs');
            b.classList.add('text-base-content/70');
        });

        if (btn) {
            btn.classList.add('bg-white', 'dark:bg-slate-700', 'text-[#0066E6]', 'dark:text-white', 'shadow-xs');
            btn.classList.remove('text-base-content/70');
        }
    }

    // YouTube IFrame API Synchronization
    window.onYouTubeIframeAPIReady = function() {
        const iframe = document.getElementById('youtube-player');
        if (!iframe) return;

        ytPlayer = new YT.Player('youtube-player', {
            events: {
                'onStateChange': onPlayerStateChange
            }
        });
    };

    let ytInterval = null;
    function onPlayerStateChange(event) {
        if (event.data === YT.PlayerState.PLAYING) {
            // When user starts YouTube video, pause audio track so they never conflict
            if (audioElement && !audioElement.paused) {
                audioElement.pause();
            }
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

    // Load YouTube API script if iframe exists
    if (document.getElementById('youtube-player')) {
        const tag = document.createElement('script');
        tag.src = "https://www.youtube.com/iframe_api";
        const firstScriptTag = document.getElementsByTagName('script')[0];
        firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);
    }

    // Speech Synthesis for individual sentence
    function speakSentence(text) {
        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
            const utterance = new SpeechSynthesisUtterance(text);
            utterance.lang = 'en-US';
            utterance.rate = 0.85;
            window.speechSynthesis.speak(utterance);
        }
    }

    // Copy phrase
    function copyPhrase(btn, text) {
        navigator.clipboard.writeText(text).then(() => {
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<span class="text-xs font-bold text-emerald-600">ÃƒÆ’Ã‚Â¢Ãƒâ€¦Ã¢â‚¬Å“ÃƒÂ¢Ã¢â€šÂ¬Ã…â€œ</span>';
            setTimeout(() => {
                btn.innerHTML = originalHtml;
            }, 1800);
        });
    }

    // Copy current URL
    function copyCurrentUrl(btn) {
        navigator.clipboard.writeText(window.location.href).then(() => {
            const span = btn.querySelector('span');
            if (span) {
                const originalText = span.textContent;
                span.textContent = '{{ __("Copied!") }}';
                setTimeout(() => span.textContent = originalText, 1800);
            }
        });
    }

    // Filter Transcript in real time
    function filterTranscript() {
        const query = document.getElementById('transcript-search').value.toLowerCase().trim();
        const items = document.querySelectorAll('.transcript-item');

        items.forEach(el => {
            const text = el.getAttribute('data-text') || '';
            if (text.includes(query)) {
                el.style.display = 'flex';
            } else {
                el.style.display = 'none';
            }
        });
    }

    //
    // TRANSLATION POPUP & FLASHCARD SAVE SYSTEM
    //

    const LESSON_ID     = {{ $lesson->id }};
    const PAGE_LOCALE   = '{{ app()->getLocale() }}';
    const CSRF_TOKEN    = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const IS_AUTH       = {{ auth()->check() ? 'true' : 'false' }};
    const SIGN_IN_URL   = '{{ route('provider.redirect', 'google') }}';

    let selectedText      = '';
    let selectedTranslation = '';
    let translationAbortCtrl = null;

    const popup = document.getElementById('translation-popup');

    // ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ Detect text selection
    document.addEventListener('mouseup', handleSelectionChange);
    document.addEventListener('touchend', handleSelectionChange);

    function handleSelectionChange(event) {
        // Clicks inside the popup must not reset the current phrase/translation
        if (event && popup.contains(event.target)) {
            return;
        }

        const selection = window.getSelection();
        const text = selection?.toString().trim();

        if (!text || text.length < 2 || text.length > 500) {
            // Don't hide if user clicked inside popup
            return;
        }

        selectedText = text;
        selectedTranslation = '';

        document.getElementById('popup-original').textContent = text;
        setTranslationLoading(true);
        showPopup();
        positionPopup();

        // Cancel any in-flight request
        if (translationAbortCtrl) translationAbortCtrl.abort();
        translationAbortCtrl = new AbortController();

        // Determine target language (English lessons translate into learner's language)
        const targetLang = PAGE_LOCALE === 'en' ? 'ar' : PAGE_LOCALE;

        fetch(`/${PAGE_LOCALE}/translate`, {
            method:  'POST',
            signal:  translationAbortCtrl.signal,
            headers: {
                'Content-Type':  'application/json',
                'X-CSRF-TOKEN':  CSRF_TOKEN,
                'Accept':        'application/json',
            },
            body: JSON.stringify({ text, from: 'en', to: targetLang }),
        })
        .then(r => r.ok ? r.json() : Promise.reject())
        .then(data => {
            selectedTranslation = data.translation || '';
            document.getElementById('popup-translation').textContent = selectedTranslation || 'ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â';
            setTranslationLoading(false);
            positionPopup();
        })
        .catch(err => {
            if (err?.name !== 'AbortError') {
                document.getElementById('popup-translation').textContent = 'ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â';
                setTranslationLoading(false);
            }
        });
    }

    function positionPopup() {
        const selection = window.getSelection();
        if (!selection || selection.rangeCount === 0) return;

        const range = selection.getRangeAt(0);
        const rect  = range.getBoundingClientRect();

        const margin = 10;
        const popupW = popup.offsetWidth || 320;
        const popupH = popup.offsetHeight || 180;

        // The popup is position: fixed, so work in viewport coordinates only.
        let left = rect.left + (rect.width / 2) - (popupW / 2);
        let top  = rect.bottom + 8;

        // Clamp horizontally to the viewport
        left = Math.max(margin, Math.min(left, window.innerWidth - popupW - margin));

        // If it would go below the viewport, show it above the selection
        if (top + popupH + margin > window.innerHeight) {
            top = rect.top - popupH - 8;
        }

        // Never let the popup leave the viewport vertically
        top = Math.max(margin, Math.min(top, window.innerHeight - popupH - margin));

        popup.style.left = left + 'px';
        popup.style.top  = top + 'px';
    }

    function showPopup() {
        popup.classList.remove('hidden');
    }

    function hideTranslationPopup() {
        popup.classList.add('hidden');
        selectedText = '';
        selectedTranslation = '';
        window.getSelection()?.removeAllRanges();
    }

    function setTranslationLoading(loading) {
        const el = document.getElementById('popup-translation');
        if (loading) {
            el.innerHTML = `
                <span class="inline-flex gap-0.5 items-center text-base-content/40">
                    <span class="h-1.5 w-1.5 rounded-full bg-current animate-bounce" style="animation-delay:0s"></span>
                    <span class="h-1.5 w-1.5 rounded-full bg-current animate-bounce" style="animation-delay:0.15s"></span>
                    <span class="h-1.5 w-1.5 rounded-full bg-current animate-bounce" style="animation-delay:0.3s"></span>
                </span>`;
        }
    }

    // Hide popup when clicking outside
    document.addEventListener('mousedown', (e) => {
        if (!popup.contains(e.target)) {
            // small delay so selection is processed first
            setTimeout(() => {
                const sel = window.getSelection();
                if (!sel || !sel.toString().trim()) {
                    hideTranslationPopup();
                }
            }, 50);
        }
    });

    // ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ Speak selected text ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬
    function speakSelectedText() {
        if (!selectedText || !('speechSynthesis' in window)) return;
        window.speechSynthesis.cancel();
        const utter = new SpeechSynthesisUtterance(selectedText);
        utter.lang  = /[\u0600-\u06FF]/.test(selectedText) ? 'ar-SA' : 'en-US';
        utter.rate  = 0.85;
        window.speechSynthesis.speak(utter);
    }

    // ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ Save to Flashcard ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬
    async function saveToFlashcard() {
        if (!selectedText || !IS_AUTH) return;

        const btn   = document.getElementById('save-flashcard-btn');
        const label = document.getElementById('save-btn-label');
        if (!btn || btn.disabled) return;

        btn.disabled = true;
        label.textContent = '...';

        try {
            const resp = await fetch(`/${PAGE_LOCALE}/carts`, {
                method:  'POST',
                headers: {
                    'Content-Type':  'application/json',
                    'X-CSRF-TOKEN':  CSRF_TOKEN,
                    'Accept':        'application/json',
                },
                body: JSON.stringify({
                    phrase:      selectedText,
                    translation: selectedTranslation || null,
                    lesson_id:   LESSON_ID,
                    context:     null,
                }),
            });

            const data = await resp.json().catch(() => ({}));

            if (!resp.ok) {
                const firstError = data.errors
                    ? Object.values(data.errors).flat()[0]
                    : data.message;

                showFlashcardToast(firstError || '{{ __("Error saving. Try again.") }}', 'red');
                return;
            }

            if (data.status === 'duplicate') {
                showFlashcardToast('{{ __("Already saved!") }} ÃƒÆ’Ã‚Â¢Ãƒâ€¦Ã¢â‚¬Å“ÃƒÂ¢Ã¢â€šÂ¬Ã…â€œ', 'amber');
            } else {
                showFlashcardToast('{{ __("Saved to Flashcards!") }} ÃƒÆ’Ã‚Â°Ãƒâ€¦Ã‚Â¸Ãƒâ€ Ã¢â‚¬â„¢Ãƒâ€šÃ‚Â', 'emerald');
            }

            hideTranslationPopup();
        } catch (e) {
            showFlashcardToast('{{ __("Error saving. Try again.") }}', 'red');
        } finally {
            btn.disabled = false;
            label.textContent = '{{ __("Save to Flashcards") }}';
        }
    }

    // ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ Save a transcript line directly ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã‚ÂÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬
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
            // Translation is optional; a failure must never block saving the phrase.
            let translation = null;
            const targetLang = PAGE_LOCALE === 'en' ? 'ar' : PAGE_LOCALE;
            const abortCtrl = new AbortController();
            const abortTimer = setTimeout(() => abortCtrl.abort(), 4000);

            try {
                const translateResp = await fetch(`/${PAGE_LOCALE}/translate`, {
                    method:  'POST',
                    signal:  abortCtrl.signal,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept':       'application/json',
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
                method:  'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept':       'application/json',
                },
                body: JSON.stringify({
                    phrase:      phrase,
                    translation: translation,
                    lesson_id:   LESSON_ID,
                    context:     null,
                }),
            });

            const data = await resp.json().catch(() => ({}));

            if (!resp.ok) {
                const firstError = data.errors
                    ? Object.values(data.errors).flat()[0]
                    : data.message;

                showFlashcardToast(firstError || '{{ __("Error saving. Try again.") }}', 'red');
                return;
            }

            if (data.status === 'duplicate') {
                showFlashcardToast('{{ __("Already saved!") }} ÃƒÆ’Ã‚Â¢Ãƒâ€¦Ã¢â‚¬Å“ÃƒÂ¢Ã¢â€šÂ¬Ã…â€œ', 'amber');
            } else {
                showFlashcardToast('{{ __("Saved to Flashcards!") }} ÃƒÆ’Ã‚Â°Ãƒâ€¦Ã‚Â¸Ãƒâ€ Ã¢â‚¬â„¢Ãƒâ€šÃ‚Â', 'emerald');
            }
        } catch (e) {
            showFlashcardToast('{{ __("Error saving. Try again.") }}', 'red');
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        }
    }

    function showFlashcardToast(message, color = 'emerald') {
        const toast   = document.getElementById('flashcard-toast');
        const toastEl = toast?.querySelector('div');
        const msgEl   = document.getElementById('toast-message');

        if (!toast || !toastEl || !msgEl) return;

        const colorMap = {
            emerald: 'bg-emerald-600',
            amber:   'bg-amber-500',
            red:     'bg-red-500',
        };

        toastEl.className = `flex items-center gap-2 rounded-2xl ${colorMap[color] || colorMap.emerald} px-5 py-3 shadow-xl text-white text-sm font-bold`;
        msgEl.textContent = message;
        toast.classList.remove('hidden');

        setTimeout(() => toast.classList.add('hidden'), 2800);
    }
</script>
@endpush
@endsection

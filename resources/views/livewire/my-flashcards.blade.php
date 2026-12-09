<div class="py-6 sm:py-10">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#0066E6] mb-2">
                    <span class="text-lg">🃏</span>
                    <span>{{ __('My Flashcards') }}</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-base-content">{{ __('Saved Phrases & Words') }}</h1>
                <p class="text-sm text-base-content/60 mt-1">{{ __('Review, listen, and practice your saved vocabulary.') }}</p>
            </div>

            {{-- Stats badge --}}
            <div class="flex items-center gap-3">
                <div class="rounded-2xl bg-[#0066E6]/10 px-5 py-3 text-center">
                    <div class="text-2xl font-black text-[#0066E6]">{{ $cards->total() }}</div>
                    <div class="text-xs font-semibold text-[#0066E6]/80">{{ __('Total Cards') }}</div>
                </div>
            </div>
        </div>

        {{-- Search Bar --}}
        <div class="mb-6">
            <div class="relative max-w-sm">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-base-content/40"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                </svg>
                <input
                    type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="{{ __('Search your flashcards...') }}"
                    class="w-full rounded-xl border border-base-300 bg-base-200/50 py-2.5 pl-9 pr-4 text-sm font-medium text-base-content placeholder:text-base-content/40 focus:border-[#0066E6] focus:bg-base-100 focus:outline-none"
                />
            </div>
        </div>

        {{-- Cards Grid --}}
        @if($cards->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($cards as $card)
                    <div
                        class="group relative rounded-3xl border-2 border-base-200 bg-base-100 shadow-sm hover:shadow-lg hover:border-[#0066E6]/30 transition-all duration-300 dark:border-base-content/10 overflow-hidden"
                        x-data="{ flipped: false }"
                    >
                        {{-- Card flip container --}}
                        <div class="relative min-h-[200px] cursor-pointer select-none" @click="flipped = !flipped">
                            {{-- Front Face (English phrase) --}}
                            <div x-show="!flipped" x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                 class="p-6 flex flex-col justify-between min-h-[200px]">
                                <div>
                                    <div class="flex items-center justify-between mb-3">
                                        <span class="rounded-full bg-[#0066E6]/10 px-2.5 py-0.5 text-[10px] font-bold text-[#0066E6] uppercase tracking-wider">
                                            {{ strtoupper($card->source_locale ?? 'en') }}
                                        </span>
                                        <span class="text-[10px] font-semibold text-base-content/40">
                                            {{ __('Tap to flip') }} ↕
                                        </span>
                                    </div>
                                    <p class="text-lg sm:text-xl font-bold text-base-content leading-snug">
                                        {{ $card->phrase }}
                                    </p>
                                    @if($card->context)
                                        <p class="mt-2 text-xs text-base-content/50 italic line-clamp-2">
                                            "{{ $card->context }}"
                                        </p>
                                    @endif
                                </div>
                                <div class="mt-4 text-[11px] text-base-content/40">
                                    {{ $card->created_at->diffForHumans() }}
                                    @if($card->lesson)
                                        · <a href="{{ route('lessons.show', $card->lesson->slug) }}"
                                             class="text-[#0066E6] hover:underline"
                                             onclick="event.stopPropagation()">
                                            {{ Str::limit($card->lesson->title, 30) }}
                                        </a>
                                    @endif
                                </div>
                            </div>

                            {{-- Back Face (Translation) --}}
                            <div x-show="flipped" x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                 class="p-6 flex flex-col justify-between min-h-[200px] bg-[#0066E6]/5 dark:bg-[#0066E6]/10"
                                 style="display:none">
                                <div>
                                    <div class="flex items-center justify-between mb-3">
                                        <span class="rounded-full bg-emerald-500/10 px-2.5 py-0.5 text-[10px] font-bold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider">
                                            {{ strtoupper($card->target_locale ?? 'ar') }}
                                        </span>
                                        <span class="text-[10px] font-semibold text-base-content/40">
                                            {{ __('Translation') }} ✓
                                        </span>
                                    </div>
                                    <p class="text-xl sm:text-2xl font-black text-[#0066E6] leading-snug">
                                        {{ $card->translation ?: __('No translation saved') }}
                                    </p>
                                    <p class="mt-3 text-sm text-base-content/60 font-medium">
                                        {{ $card->phrase }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons (always visible at bottom) --}}
                        <div class="border-t border-base-200 dark:border-base-content/10 px-4 py-2.5 flex items-center justify-between bg-base-200/30 dark:bg-base-content/5">
                            {{-- TTS Speak Button --}}
                            <button
                                type="button"
                                onclick="speakFlashcard('{{ addslashes($card->phrase) }}', '{{ $card->source_locale ?? 'en' }}')"
                                class="btn btn-xs btn-ghost rounded-lg gap-1 text-[#0066E6] hover:bg-[#0066E6]/10 font-semibold"
                                title="{{ __('Listen to pronunciation') }}"
                            >
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z"/>
                                </svg>
                                <span>{{ __('Listen') }}</span>
                            </button>

                            <div class="flex items-center gap-2">
                                {{-- Translation speak --}}
                                @if($card->translation)
                                    <button
                                        type="button"
                                        onclick="speakFlashcard('{{ addslashes($card->translation) }}', '{{ $card->target_locale ?? 'ar' }}')"
                                        class="btn btn-xs btn-ghost rounded-lg gap-1 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-500/10 font-semibold"
                                        title="{{ __('Listen to translation') }}"
                                    >
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z"/>
                                        </svg>
                                        <span>{{ strtoupper($card->target_locale ?? 'ar') }}</span>
                                    </button>
                                @endif

                                {{-- Delete --}}
                                @if($deletingId === $card->id)
                                    <button wire:click="deleteCard({{ $card->id }})"
                                            class="btn btn-xs btn-error rounded-lg font-bold">
                                        {{ __('Confirm') }}
                                    </button>
                                    <button wire:click="cancelDelete"
                                            class="btn btn-xs btn-ghost rounded-lg">
                                        {{ __('Cancel') }}
                                    </button>
                                @else
                                    <button wire:click="confirmDelete({{ $card->id }})"
                                            class="btn btn-xs btn-ghost rounded-lg text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 font-semibold"
                                            title="{{ __('Delete flashcard') }}">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $cards->links() }}
            </div>

        @else
            {{-- Empty State --}}
            <div class="rounded-3xl border border-dashed border-base-300 dark:border-base-content/20 p-16 text-center">
                <div class="text-5xl mb-4">🃏</div>
                <h3 class="text-xl font-black text-base-content mb-2">{{ __('No flashcards yet!') }}</h3>
                <p class="text-sm text-base-content/60 max-w-md mx-auto mb-6">
                    {{ __('Open any lesson, select a word or sentence you want to remember, and save it here.') }}
                </p>
                <a href="{{ route('lessons.index') }}" class="btn btn-primary rounded-xl px-6">
                    {{ __('Browse Lessons') }}
                </a>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function speakFlashcard(text, locale) {
    if (!('speechSynthesis' in window)) return;
    window.speechSynthesis.cancel();
    const utter = new SpeechSynthesisUtterance(text);
    // Map locale code to language tag
    const langMap = { 'en': 'en-US', 'ar': 'ar-SA', 'es': 'es-ES', 'pt': 'pt-BR', 'fr': 'fr-FR', 'de': 'de-DE' };
    utter.lang = langMap[locale] || (locale + '-' + locale.toUpperCase());
    utter.rate = 0.85;
    window.speechSynthesis.speak(utter);
}
</script>
@endpush

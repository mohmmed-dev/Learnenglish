{{--
    View: Lessons Library Index
    UX rules:
    - No top intro text (requested) and no pagination (requested).
    - Controller returns a fresh random set of 25 lessons on every search/filter.
    - Mobile is full-bleed like YouTube; desktop uses rounded cards in a responsive grid.
--}}
@extends('layout.app')

@section('content')
<div class="pb-10 sm:pb-14">
    <div class="mx-auto max-w-[1600px] px-0 sm:px-6 lg:px-8">

        {{-- Compact sticky search & filter bar (full-bleed on mobile) --}}
        <div class="sticky top-[var(--navbar-offset)] z-30 border-b border-base-200 bg-base-100 sm:mt-6 sm:rounded-3xl sm:border sm:border-base-300 sm:p-4 sm:shadow-sm" style="top: var(--navbar-offset, calc(4.25rem + env(safe-area-inset-top, 0px)));">
            <form action="{{ route('lessons.index') }}" method="GET" class="p-3 sm:p-0 space-y-2.5">
                {{-- Search row --}}
                <div class="flex gap-2">
                    <label class="input input-bordered flex-1 rounded-xl sm:rounded-2xl bg-base-200/50 focus-within:border-primary focus-within:bg-base-100 focus-within:outline-none">
                        <svg class="h-4 w-4 sm:h-5 sm:w-5 text-base-content/40 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <input
                            type="text"
                            name="q"
                            value="{{ $search }}"
                            placeholder="{{ __('Search lessons...') }}"
                            class="w-full text-sm"
                            aria-label="{{ __('Search lessons') }}"
                        />
                    </label>
                    <button type="submit" data-loading-text="{{ __('Searching...') }}" class="btn btn-primary btn-sm sm:btn-md rounded-xl sm:rounded-2xl px-4 sm:px-6 font-bold shrink-0">
                        {{ __('Search') }}
                    </button>
                    @if(!empty($search) || !empty($categorySlug) || !empty($tagSlug) || !empty($playlistSlug))
                        <a href="{{ route('lessons.index') }}" class="btn btn-ghost btn-sm sm:btn-md rounded-xl sm:rounded-2xl shrink-0 text-xs font-semibold text-base-content/60 hover:text-error" title="{{ __('Clear Filters') }}">
                            {{ __('Clear') }}
                        </a>
                    @endif
                </div>

                {{-- Category chips (preserve active search/tag/playlist filters) --}}
                @if($categories->isNotEmpty())
                    <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5 no-scrollbar">
                        <a
                            href="{{ route('lessons.index', array_filter(['q' => $search, 'tag' => $tagSlug, 'playlist' => $playlistSlug])) }}"
                            class="btn btn-xs sm:btn-sm rounded-xl shrink-0 {{ empty($categorySlug) ? 'btn-primary' : 'btn-ghost bg-base-200/70' }}"
                        >
                            {{ __('All') }}
                        </a>
                        @foreach($categories as $cat)
                            <a
                                href="{{ route('lessons.index', array_filter(['category' => $cat->slug, 'q' => $search, 'tag' => $tagSlug, 'playlist' => $playlistSlug])) }}"
                                class="btn btn-xs sm:btn-sm rounded-xl shrink-0 {{ $categorySlug === $cat->slug ? 'btn-primary' : 'btn-ghost bg-base-200/70' }}"
                            >
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>
                @endif

                {{-- Tag / Level chips --}}
                @if($tags->isNotEmpty())
                    <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5 no-scrollbar">
                        <a
                            href="{{ route('lessons.index', array_filter(['q' => $search, 'category' => $categorySlug, 'playlist' => $playlistSlug])) }}"
                            class="btn btn-xs rounded-xl shrink-0 {{ empty($tagSlug) ? 'btn-neutral' : 'btn-ghost bg-base-200/60' }}"
                        >
                            {{ __('All Levels') }}
                        </a>
                        @foreach($tags as $t)
                            <a
                                href="{{ route('lessons.index', array_filter(['tag' => $t->slug, 'q' => $search, 'category' => $categorySlug, 'playlist' => $playlistSlug])) }}"
                                class="btn btn-xs rounded-xl shrink-0 {{ $tagSlug === $t->slug ? 'btn-neutral' : 'btn-ghost bg-base-200/60' }}"
                            >
                                #{{ $t->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </form>
        </div>

        {{-- Lessons Grid: no margins on mobile, 25 random items per request --}}
        @if($lessons->isNotEmpty())
            <div class="mt-2 sm:mt-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-y-2 sm:gap-6">
                @foreach ($lessons as $lesson)
                    <x-video-card :video="$lesson" :flush="true" />
                @endforeach
            </div>
        @else
            {{-- Empty State --}}
            <div class="m-4 sm:my-10 rounded-3xl border border-dashed border-base-300 p-12 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-primary/10 text-primary">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                </div>
                <h3 class="mt-4 text-xl font-bold text-base-content">{{ __('No lessons found') }}</h3>
                <p class="mt-2 text-sm text-base-content/65 max-w-md mx-auto">
                    {{ __('We could not find any lessons matching your criteria. Try adjusting your search term or clearing the filters.') }}
                </p>
                <div class="mt-6">
                    <a href="{{ route('lessons.index') }}" class="btn btn-primary btn-sm rounded-xl">
                        {{ __('View All Lessons') }}
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

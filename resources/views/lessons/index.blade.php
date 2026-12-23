{{--
    View: Lessons Library Index
    Displays searchable and filterable (category + tag/level) lesson cards.
    Uses daisyUI 5 `card`, `badge`, `input`, `btn`, and `x-video-card`.
--}}
@extends('layout.app')

@section('content')
<div class="py-10 sm:py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Page Header --}}
        <div class="mb-10 text-center sm:text-left sm:flex sm:items-end sm:justify-between">
            <div class="max-w-2xl space-y-3">
                <div class="badge badge-soft badge-primary gap-2 px-3.5 py-3 text-xs font-bold">
                    <span class="h-2 w-2 rounded-full bg-primary"></span>
                    {{ __('Lesson Library') }}
                </div>
                <h1 class="font-display text-3xl font-normal tracking-tight text-base-content sm:text-5xl">
                    {{ __('English Lessons & Videos') }}
                </h1>
                <p class="text-sm leading-relaxed text-base-content/65 sm:text-base">
                    {{ __('Real YouTube lessons equipped with synchronized audio transcripts and practical listening practice.') }}
                </p>
            </div>
            <div class="mt-4 sm:mt-0 text-sm font-semibold text-base-content/60 tabular-nums">
                {{ __('Showing') }} <span class="text-primary font-bold">{{ $lessons->total() }}</span> {{ trans_choice('Lesson|Lessons', $lessons->total()) }}
            </div>
        </div>

        {{-- Search & Filter Bar --}}
        <div class="card mb-8 rounded-3xl border border-base-300 bg-base-100 p-4 shadow-sm sm:p-6">
            <form action="{{ route('lessons.index') }}" method="GET" class="space-y-4">
                {{-- Search Input Row --}}
                <div class="flex flex-col sm:flex-row gap-3">
                    <label class="input input-bordered flex-1 rounded-2xl bg-base-200/50 focus-within:border-primary focus-within:bg-base-100 focus-within:outline-none">
                        <svg class="h-5 w-5 text-base-content/40 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <input
                            type="text"
                            name="q"
                            value="{{ $search }}"
                            placeholder="{{ __('Search lessons by keyword, topic, or phrase...') }}"
                            class="w-full text-sm"
                            aria-label="{{ __('Search lessons') }}"
                        />
                    </label>
                    <button type="submit" data-loading-text="{{ __('Searching...') }}" class="btn btn-primary rounded-2xl px-6 font-bold">
                        {{ __('Search') }}
                    </button>
                    @if(!empty($search) || !empty($categorySlug) || !empty($tagSlug) || !empty($playlistSlug))
                        <a href="{{ route('lessons.index') }}" class="btn btn-ghost rounded-2xl text-xs font-semibold text-base-content/60 hover:text-error">
                            {{ __('Clear Filters') }}
                        </a>
                    @endif
                </div>

                {{-- Category Filters Row --}}
                @if($categories->isNotEmpty())
                    <div class="flex items-center gap-2 overflow-x-auto pb-1 pt-2 no-scrollbar">
                        <span class="text-xs font-bold uppercase tracking-wider text-base-content/50 shrink-0 me-1">
                            {{ __('Category:') }}
                        </span>
                        <a
                            href="{{ route('lessons.index', array_filter(['q' => $search, 'tag' => $tagSlug])) }}"
                            class="btn btn-xs sm:btn-sm rounded-xl shrink-0 {{ empty($categorySlug) ? 'btn-primary' : 'btn-ghost bg-base-200/70' }}"
                        >
                            {{ __('All Categories') }}
                        </a>
                        @foreach($categories as $cat)
                            <a
                                href="{{ route('lessons.index', array_filter(['category' => $cat->slug, 'q' => $search, 'tag' => $tagSlug])) }}"
                                class="btn btn-xs sm:btn-sm rounded-xl shrink-0 {{ $categorySlug === $cat->slug ? 'btn-primary' : 'btn-ghost bg-base-200/70' }}"
                            >
                                {{ $cat->name }} ({{ $cat->lessons_count }})
                            </a>
                        @endforeach
                    </div>
                @endif

                {{-- Tag / Level Filters Row --}}
                @if($tags->isNotEmpty())
                    <div class="flex items-center gap-2 overflow-x-auto pb-1 pt-1 no-scrollbar">
                        <span class="text-xs font-bold uppercase tracking-wider text-base-content/50 shrink-0 me-1">
                            {{ __('Level / Tag:') }}
                        </span>
                        <a
                            href="{{ route('lessons.index', array_filter(['q' => $search, 'category' => $categorySlug])) }}"
                            class="btn btn-xs rounded-xl shrink-0 {{ empty($tagSlug) ? 'btn-neutral' : 'btn-ghost bg-base-200/60' }}"
                        >
                            {{ __('All') }}
                        </a>
                        @foreach($tags as $t)
                            <a
                                href="{{ route('lessons.index', array_filter(['tag' => $t->slug, 'q' => $search, 'category' => $categorySlug])) }}"
                                class="btn btn-xs rounded-xl shrink-0 {{ $tagSlug === $t->slug ? 'btn-neutral' : 'btn-ghost bg-base-200/60' }}"
                            >
                                #{{ $t->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </form>
        </div>

        {{-- Lessons Grid --}}
        @if($lessons->isNotEmpty())
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4">
                @foreach ($lessons as $lesson)
                    <div><x-video-card :video="$lesson" /></div>
                @endforeach
            </div>

            <div class="mt-12">
                {{ $lessons->links() }}
            </div>
        @else
            {{-- Empty State --}}
            <div class="rounded-3xl border border-dashed border-base-300 p-12 text-center">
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

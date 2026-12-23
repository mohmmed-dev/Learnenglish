{{--
    View: Playlists Index
    Displays searchable and category-filterable curated playlists.
    Uses daisyUI 5 `badge`, `input`, `btn`, and `x-playlist-card`.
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
                    {{ __('Learning Paths') }}
                </div>
                <h1 class="font-display text-3xl font-normal tracking-tight text-base-content sm:text-5xl">
                    {{ __('Curated Playlists') }}
                </h1>
                <p class="text-sm leading-relaxed text-base-content/65 sm:text-base">
                    {{ __('Follow clear, progressive learning journeys designed to level up your English step by step.') }}
                </p>
            </div>
            <div class="mt-4 sm:mt-0 text-sm font-semibold text-base-content/60 tabular-nums">
                {{ __('Showing') }} <span class="text-primary font-bold">{{ $playlists->total() }}</span> {{ trans_choice('Playlist|Playlists', $playlists->total()) }}
            </div>
        </div>

        {{-- Search and Category Filters Bar --}}
        <div class="card mb-8 rounded-3xl border border-base-300 bg-base-100 p-4 shadow-sm sm:p-6">
            <form action="{{ route('playlists.index') }}" method="GET" class="space-y-4">
                <div class="flex flex-col sm:flex-row gap-3">
                    <label class="input input-bordered flex-1 rounded-2xl bg-base-200/50 focus-within:border-primary focus-within:bg-base-100 focus-within:outline-none">
                        <svg class="h-5 w-5 text-base-content/40 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <input
                            type="text"
                            name="q"
                            value="{{ $search }}"
                            placeholder="{{ __('Search playlists by name or topic...') }}"
                            class="w-full text-sm"
                            aria-label="{{ __('Search playlists') }}"
                        />
                    </label>
                    <button type="submit" data-loading-text="{{ __('Searching...') }}" class="btn btn-primary rounded-2xl px-6 font-bold">
                        {{ __('Search') }}
                    </button>
                    @if(!empty($search) || !empty($categorySlug))
                        <a href="{{ route('playlists.index') }}" class="btn btn-ghost rounded-2xl text-xs font-semibold text-base-content/60 hover:text-error">
                            {{ __('Clear Filters') }}
                        </a>
                    @endif
                </div>

                @if($categories->isNotEmpty())
                    <div class="flex items-center gap-2 overflow-x-auto pb-1 pt-2 no-scrollbar">
                        <span class="text-xs font-bold uppercase tracking-wider text-base-content/50 shrink-0 me-1">
                            {{ __('Category:') }}
                        </span>
                        <a
                            href="{{ route('playlists.index', array_filter(['q' => $search])) }}"
                            class="btn btn-xs sm:btn-sm rounded-xl shrink-0 {{ empty($categorySlug) ? 'btn-primary' : 'btn-ghost bg-base-200/70' }}"
                        >
                            {{ __('All Categories') }}
                        </a>
                        @foreach($categories as $cat)
                            <a
                                href="{{ route('playlists.index', array_filter(['category' => $cat->slug, 'q' => $search])) }}"
                                class="btn btn-xs sm:btn-sm rounded-xl shrink-0 {{ $categorySlug === $cat->slug ? 'btn-primary' : 'btn-ghost bg-base-200/70' }}"
                            >
                                {{ $cat->name }} ({{ $cat->playlists_count }})
                            </a>
                        @endforeach
                    </div>
                @endif
            </form>
        </div>

        {{-- Playlists Grid --}}
        @if($playlists->isNotEmpty())
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 w-full">
                @foreach ($playlists as $playlist)
                    <div><x-playlist-card :playlist="$playlist" /></div>
                @endforeach
            </div>

            <div class="mt-12">
                {{ $playlists->links() }}
            </div>
        @else
            {{-- Empty State --}}
            <div class="rounded-3xl border border-dashed border-base-300 p-12 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-primary/10 text-primary">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z" />
                    </svg>
                </div>
                <h3 class="mt-4 text-xl font-bold text-base-content">{{ __('No playlists found') }}</h3>
                <p class="mt-2 text-sm text-base-content/65 max-w-md mx-auto">
                    {{ __('Try searching with another keyword or browse all our English playlists.') }}
                </p>
                <div class="mt-6">
                    <a href="{{ route('playlists.index') }}" class="btn btn-primary btn-sm rounded-xl">
                        {{ __('View All Playlists') }}
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

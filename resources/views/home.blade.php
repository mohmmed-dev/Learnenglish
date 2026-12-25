{{--
    View: Home Page
    UX rules (consistent with Lessons / Playlists index):
    - Mobile is full-bleed like YouTube (no side margins, flush cards).
    - 25 random lessons + 8 random playlists per request, refreshed by every filter.
    - Sticky top filter bar: Categories, color-coded CEFR levels A1-C2,
      and format chips (Audio / Transcripts). No tag chips (removed by request).
--}}
@extends('layout.app')

@section('content')
@php
    $activeCategory = $selectedCategory ?? null;
    $activeType = $filterType ?? null;
    $activeLevel = $selectedLevel ?? null;
    $hasActiveFilter = !empty($activeCategory) || !empty($activeType) || !empty($activeLevel);

    // Demo landing items are used only for an unfiltered empty database,
    // never as a fake fallback for an active search/filter.
    $videosList = (!empty($lessons) && $lessons->isNotEmpty())
        ? $lessons
        : ($hasActiveFilter ? collect() : collect(config('landing.videos')));
    $playlistsList = (!empty($playlists) && $playlists->isNotEmpty())
        ? $playlists
        : ($hasActiveFilter ? collect() : collect(config('landing.playlists')));

    // Build filter URLs while preserving all other active filters.
    $homeUrl = function (array $overrides = []) use ($activeCategory, $activeType, $activeLevel) {
        return route('home', array_filter(array_merge([
            'category' => $activeCategory,
            'type' => $activeType,
            'level' => $activeLevel,
        ], $overrides)));
    };

    // Color palette for CEFR levels A1 -> C2 (progressive beginner to advanced).
    $levelColors = [
        'a1' => ['idle' => 'bg-emerald-500/12 text-emerald-700 border-emerald-500/30 dark:text-emerald-300', 'active' => 'bg-emerald-500 text-white border-emerald-500'],
        'a2' => ['idle' => 'bg-teal-500/12 text-teal-700 border-teal-500/30 dark:text-teal-300', 'active' => 'bg-teal-500 text-white border-teal-500'],
        'b1' => ['idle' => 'bg-sky-500/12 text-sky-700 border-sky-500/30 dark:text-sky-300', 'active' => 'bg-sky-500 text-white border-sky-500'],
        'b2' => ['idle' => 'bg-indigo-500/12 text-indigo-700 border-indigo-500/30 dark:text-indigo-300', 'active' => 'bg-indigo-500 text-white border-indigo-500'],
        'c1' => ['idle' => 'bg-violet-500/12 text-violet-700 border-violet-500/30 dark:text-violet-300', 'active' => 'bg-violet-500 text-white border-violet-500'],
        'c2' => ['idle' => 'bg-rose-500/12 text-rose-700 border-rose-500/30 dark:text-rose-300', 'active' => 'bg-rose-500 text-white border-rose-500'],
    ];
@endphp

<div class="min-h-screen pb-16">
    {{-- 1. Sticky Filter Bar: categories + CEFR levels + formats + tags --}}
    <div class="sticky top-[var(--navbar-offset)] z-40 border-b border-base-200 bg-base-100 transition-colors duration-300" style="top: var(--navbar-offset, calc(4.25rem + env(safe-area-inset-top, 0px)));">
        <div class="mx-auto max-w-[1600px] px-0 sm:px-6 lg:px-8 py-2.5 sm:py-3 space-y-2">

            {{-- Row 1: Categories + Audio/Transcript formats --}}
            <div class="flex items-center gap-1.5 overflow-x-auto px-3 sm:px-0 pb-0.5 no-scrollbar" role="navigation" aria-label="{{ __('Topic filters') }}">
                <a
                    href="{{ route('home') }}"
                    class="btn btn-xs sm:btn-sm rounded-full shrink-0 {{ empty($activeCategory) && empty($activeType) && empty($activeLevel) ? 'btn-neutral' : 'btn-ghost bg-base-200/70' }}"
                >
                    {{ __('All') }}
                </a>

                @foreach($categories as $cat)
                    <a
                        href="{{ $homeUrl(['category' => $cat->slug, 'type' => null, 'level' => null]) }}"
                        class="btn btn-xs sm:btn-sm rounded-full shrink-0 {{ $activeCategory === $cat->slug ? 'btn-neutral' : 'btn-ghost bg-base-200/70' }}"
                    >
                        <span>{{ $cat->name }}</span>
                    </a>
                @endforeach

                <span class="h-5 w-px bg-base-300 shrink-0 mx-1" aria-hidden="true"></span>

                <a
                    href="{{ $homeUrl(['type' => 'audio']) }}"
                    class="btn btn-xs sm:btn-sm rounded-full shrink-0 gap-1.5 border {{ $activeType === 'audio' ? 'bg-[#155EEF] text-white border-[#155EEF]' : 'bg-emerald-500/10 text-emerald-700 border-emerald-500/25 dark:text-emerald-300' }}"
                >
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z"/>
                    </svg>
                    <span>{{ __('Audio Track') }}</span>
                </a>

                <a
                    href="{{ $homeUrl(['type' => 'transcript']) }}"
                    class="btn btn-xs sm:btn-sm rounded-full shrink-0 gap-1.5 border {{ $activeType === 'transcript' ? 'bg-[#155EEF] text-white border-[#155EEF]' : 'bg-sky-500/10 text-sky-700 border-sky-500/25 dark:text-sky-300' }}"
                >
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                    </svg>
                    <span>{{ __('With Transcripts') }}</span>
                </a>
            </div>

            {{-- Row 2: Color-coded CEFR levels A1 -> C2 --}}
            <div class="flex items-center gap-1.5 overflow-x-auto px-3 sm:px-0 pb-0.5 no-scrollbar" role="navigation" aria-label="{{ __('CEFR levels') }}">
                <a
                    href="{{ $homeUrl(['level' => null]) }}"
                    class="btn btn-xs sm:btn-sm rounded-full shrink-0 {{ empty($activeLevel) ? 'btn-neutral' : 'btn-ghost bg-base-200/70' }}"
                >
                    {{ __('All Levels') }}
                </a>
                @foreach($levelColors as $lvl => $colors)
                    <a
                        href="{{ $homeUrl(['level' => $lvl]) }}"
                        class="btn btn-xs sm:btn-sm rounded-full shrink-0 border font-extrabold tracking-wide transition-all {{ $activeLevel === $lvl ? $colors['active'] . ' shadow-sm' : $colors['idle'] . ' hover:opacity-85' }}"
                        aria-pressed="{{ $activeLevel === $lvl ? 'true' : 'false' }}"
                    >
                        {{ strtoupper($lvl) }}
                    </a>
                @endforeach
            </div>

        </div>
    </div>

    <div class="mx-auto max-w-[1600px] px-0 sm:px-6 lg:px-8 pt-4 sm:pt-6 space-y-8 sm:space-y-10">

        {{-- 2. Main Video Grid Shelf (25 random videos) --}}
        <section class="space-y-4 sm:space-y-6" aria-labelledby="home-lessons-heading">
            <div class="flex items-center justify-between gap-4 px-4 sm:px-0">
                <h1 id="home-lessons-heading" class="font-display text-xl sm:text-2xl font-normal text-base-content">
                    @if($activeLevel)
                        {{ __('Level') }} {{ strtoupper($activeLevel) }}
                    @elseif($activeCategory)
                        {{ $categories->firstWhere('slug', $activeCategory)?->name ?? __('Lessons') }}
                    @elseif($activeType === 'audio')
                        {{ __('Lessons with Audio Tracks') }}
                    @elseif($activeType === 'transcript')
                        {{ __('Lessons with Sentence Transcripts') }}
                    @else
                        {{ __('Latest Uploads & Lessons') }}
                    @endif
                </h1>

                <a href="{{ route('lessons.index', array_filter(['category' => $activeCategory])) }}" class="btn btn-ghost btn-xs sm:btn-sm text-primary font-bold gap-1">
                    <span>{{ __('View all') }}</span>
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </a>
            </div>

            {{-- Full-bleed on mobile, rounded grid on desktop --}}
            @if($videosList->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-y-2 sm:gap-6">
                    @foreach($videosList as $video)
                        <x-video-card :video="$video" :flush="true" />
                    @endforeach
                </div>
            @else
                <div class="mx-4 sm:mx-0 rounded-3xl border border-dashed border-base-300 p-10 text-center">
                    <p class="text-base font-bold text-base-content">{{ __('No lessons found') }}</p>
                    <p class="mt-1 text-sm text-base-content/60">{{ __('Try another level or clear the filters.') }}</p>
                    <a href="{{ route('home') }}" class="btn btn-primary btn-sm rounded-xl mt-4">{{ __('Clear Filters') }}</a>
                </div>
            @endif
        </section>

        {{-- 3. Curated Playlists & Courses Shelf (8 random playlists) --}}
        @if($playlistsList->isNotEmpty())
            <section class="space-y-4 sm:space-y-6 pt-6 sm:pt-8 border-t border-base-200 px-0 sm:px-0" aria-labelledby="home-playlists-heading">
                <div class="flex items-center justify-between gap-4 px-4 sm:px-0">
                    <div class="flex items-center gap-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-primary text-primary-content shadow-sm">
                            <svg class="h-4 w-4 fill-none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z" />
                            </svg>
                        </span>
                        <h2 id="home-playlists-heading" class="font-display text-xl sm:text-2xl font-normal text-base-content">
                            {{ __('Curated Playlists & Courses') }}
                        </h2>
                    </div>

                    <a href="{{ route('playlists.index') }}" class="btn btn-ghost btn-xs sm:btn-sm text-primary font-bold gap-1">
                        <span>{{ __('View all playlists') }}</span>
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </a>
                </div>

                {{-- Full-bleed on mobile, rounded grid on desktop --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-y-2 sm:gap-6">
                    @foreach($playlistsList as $pl)
                        <x-playlist-card :playlist="$pl" :flush="true" />
                    @endforeach
                </div>
            </section>
        @endif

    </div>
</div>
@endsection

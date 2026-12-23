{{--
    View: Home Page
    Sections:
    1. Sticky Topic & Format Filter Chips Bar
    2. Quick Search Bar
    3. Latest Lessons Grid (uses reusable `x-video-card` or compact feed cards)
    4. Curated Playlists & Courses Shelf
--}}
@extends('layout.app')

@section('content')
@php
    $videosList = (!empty($lessons) && $lessons->isNotEmpty()) ? $lessons : collect(config('landing.videos'));
    $playlistsList = (!empty($playlists) && $playlists->isNotEmpty()) ? $playlists : collect(config('landing.playlists'));
    $activeCategory = $selectedCategory ?? null;
    $activeType = $filterType ?? null;
@endphp

<div class="min-h-screen pb-16">
    {{-- 1. Sticky Topic & Format Filter Chips Bar --}}
    <div class="sticky top-[4.25rem] z-40 border-b border-base-300/70 bg-base-100/95 backdrop-blur-xl transition-colors duration-300">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2 overflow-x-auto py-3 no-scrollbar" role="navigation" aria-label="{{ __('Topic filters') }}">
                {{-- All Chip --}}
                <a
                    href="{{ route('home') }}"
                    class="btn btn-xs sm:btn-sm rounded-full shrink-0 {{ empty($activeCategory) && empty($activeType) ? 'btn-neutral' : 'btn-ghost bg-base-200/70' }}"
                >
                    {{ __('All') }}
                </a>

                {{-- Category Chips --}}
                @foreach($categories as $cat)
                    <a
                        href="{{ route('home', ['category' => $cat->slug]) }}"
                        class="btn btn-xs sm:btn-sm rounded-full shrink-0 {{ $activeCategory === $cat->slug ? 'btn-neutral' : 'btn-ghost bg-base-200/70' }}"
                    >
                        <span>{{ $cat->name }}</span>
                        @if($cat->lessons_count > 0)
                            <span class="opacity-65 tabular-nums">({{ $cat->lessons_count }})</span>
                        @endif
                    </a>
                @endforeach

                <span class="h-5 w-px bg-base-300 shrink-0 mx-1" aria-hidden="true"></span>

                {{-- Audio Filter Chip --}}
                <a
                    href="{{ route('home', ['type' => 'audio']) }}"
                    class="btn btn-xs sm:btn-sm rounded-full shrink-0 gap-1.5 {{ $activeType === 'audio' ? 'btn-primary' : 'btn-ghost bg-base-200/70' }}"
                >
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z"/>
                    </svg>
                    <span>{{ __('Audio Track') }}</span>
                </a>

                {{-- Transcript Filter Chip --}}
                <a
                    href="{{ route('home', ['type' => 'transcript']) }}"
                    class="btn btn-xs sm:btn-sm rounded-full shrink-0 gap-1.5 {{ $activeType === 'transcript' ? 'btn-primary' : 'btn-ghost bg-base-200/70' }}"
                >
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                    </svg>
                    <span>{{ __('With Transcripts') }}</span>
                </a>
            </div>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-6 space-y-10">

        {{-- 2. Quick Search Bar --}}
        {{-- <div class="flex items-center justify-center">
            <form action="{{ route('lessons.index') }}" method="GET" class="w-full max-w-2xl">
                <div class="join w-full shadow-xs">
                    <label class="input input-bordered join-item flex-1 rounded-s-full bg-base-100 focus-within:border-primary focus-within:outline-none">
                        <svg class="h-4 w-4 text-base-content/45 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <input
                            type="text"
                            name="q"
                            placeholder="{{ __('Search videos, conversations, pronunciation, listening...') }}"
                            class="w-full text-sm"
                            aria-label="{{ __('Search lessons') }}"
                        />
                    </label>
                    <button
                        type="submit"
                        data-loading-text="{{ __('Searching...') }}"
                        class="btn btn-primary join-item rounded-e-full px-6 font-bold"
                    >
                        {{ __('Search') }}
                    </button>
                </div>
            </form>
        </div> --}}

        {{-- 3. Main Video Grid Shelf --}}
        <section class="space-y-6" aria-labelledby="home-lessons-heading">
            <div class="flex items-center justify-between gap-4">
                <h1 id="home-lessons-heading" class="font-display text-xl sm:text-2xl font-normal text-base-content">
                    @if($activeCategory)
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

            {{-- Responsive Lesson Cards Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-2">
                @foreach($videosList as $video)
                    <div><x-video-card :video="$video" /></div>
                @endforeach
            </div>
        </section>

        {{-- 4. Curated Playlists & Courses Shelf --}}
        @if($playlistsList->isNotEmpty())
            <section class="space-y-6 pt-8 border-t border-base-300" aria-labelledby="home-playlists-heading">
                <div class="flex items-center justify-between gap-4">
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

                {{-- Playlist Cards Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-5">
                    @foreach($playlistsList as $pl)
                        <div><x-playlist-card :playlist="$pl" /></div>
                    @endforeach
                </div>
            </section>
        @endif

    </div>
</div>
@endsection

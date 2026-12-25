{{--
    View: Category Show
    UX rules (consistent with other pages):
    - No pagination, no tags.
    - 8 random playlists + 25 random lessons per request.
    - Full-bleed on mobile like YouTube, rounded cards on desktop.
--}}
@extends('layout.app')

@section('content')
<div class="pb-10 sm:pb-14">
    <div class="mx-auto max-w-[1600px] px-0 sm:px-6 lg:px-8">

        {{-- Compact header (breadcrumbs + category title) --}}
        <div class="px-4 sm:px-0 pt-4 sm:pt-6 space-y-3">
            <div class="breadcrumbs text-xs font-semibold text-base-content/55 overflow-x-auto">
                <ul>
                    <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors">{{ __('Home') }}</a></li>
                    <li><a href="{{ route('categories.index') }}" class="hover:text-primary transition-colors">{{ __('Categories') }}</a></li>
                    <li class="text-base-content/80 font-bold truncate max-w-[12rem] sm:max-w-xs">{{ $category->name }}</li>
                </ul>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <h1 class="font-display text-2xl sm:text-3xl font-normal text-base-content">{{ $category->name }}</h1>
                <span class="badge badge-soft badge-primary font-bold text-xs tabular-nums">
                    {{ $category->lessons_count }} {{ trans_choice('Lesson|Lessons', $category->lessons_count) }}
                </span>
                <span class="badge badge-soft font-bold text-xs tabular-nums">
                    {{ $category->playlists_count }} {{ trans_choice('Playlist|Playlists', $category->playlists_count) }}
                </span>
            </div>
        </div>

        {{-- Playlists in this Category (up to 8) --}}
        @if($playlists->isNotEmpty())
            <section class="mt-5 sm:mt-8 space-y-4 sm:space-y-5" aria-labelledby="category-playlists-heading">
                <div class="flex items-center justify-between gap-4 px-4 sm:px-0">
                    <h2 id="category-playlists-heading" class="font-display text-lg sm:text-2xl font-normal text-base-content">
                        {{ __('Curated Playlists in') }} {{ $category->name }}
                    </h2>
                    <a href="{{ route('playlists.index', ['category' => $category->slug]) }}" class="btn btn-ghost btn-xs sm:btn-sm text-primary font-bold gap-1">
                        <span>{{ __('View all') }}</span>
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-y-2 sm:gap-6">
                    @foreach($playlists as $playlist)
                        <x-playlist-card :playlist="$playlist" :flush="true" />
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Lessons in this Category (up to 25, no pagination) --}}
        <section class="mt-8 sm:mt-10 space-y-4 sm:space-y-5" aria-labelledby="category-lessons-heading">
            <div class="flex items-center justify-between gap-4 px-4 sm:px-0">
                <h2 id="category-lessons-heading" class="font-display text-lg sm:text-2xl font-normal text-base-content">
                    {{ __('Category Lessons') }}
                </h2>
                <a href="{{ route('lessons.index', ['category' => $category->slug]) }}" class="btn btn-ghost btn-xs sm:btn-sm text-primary font-bold gap-1">
                    <span>{{ __('View all') }}</span>
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </a>
            </div>

            @if($lessons->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-y-2 sm:gap-6">
                    @foreach($lessons as $lesson)
                        <x-video-card :video="$lesson" :flush="true" />
                    @endforeach
                </div>
            @else
                <div class="mx-4 sm:mx-0 rounded-3xl border border-dashed border-base-300 p-12 text-center">
                    <p class="text-sm text-base-content/60">{{ __('No lessons published in this category yet.') }}</p>
                </div>
            @endif
        </section>
    </div>
</div>
@endsection

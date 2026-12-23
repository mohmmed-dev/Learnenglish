{{--
    View: Category Show
    Displays breadcrumbs, category hero banner, curated playlists in the category,
    and paginated lessons grid.
--}}
@extends('layout.app')

@section('content')
<div class="py-8 sm:py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumbs --}}
        <div class="breadcrumbs mb-6 text-xs font-semibold text-base-content/60">
            <ul>
                <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors">{{ __('Home') }}</a></li>
                <li><a href="{{ route('categories.index') }}" class="hover:text-primary transition-colors">{{ __('Categories') }}</a></li>
                <li class="text-base-content font-bold truncate max-w-xs">{{ $category->name }}</li>
            </ul>
        </div>

        {{-- Category Header Banner --}}
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 via-slate-950 to-slate-900 p-8 sm:p-12 text-white shadow-xl mb-12 border border-slate-800">
            <span class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full border-[32px] border-white/5"></span>
            <span class="pointer-events-none absolute -bottom-28 -left-12 h-64 w-64 rounded-full bg-primary/20 blur-3xl"></span>

            <div class="relative z-10 max-w-3xl space-y-4">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="badge badge-primary border-0 px-3.5 py-3 text-xs font-bold uppercase tracking-wider tabular-nums">
                        {{ $category->lessons_count }} {{ trans_choice('Lesson|Lessons', $category->lessons_count) }}
                    </span>
                    <span class="badge border-0 bg-white/10 px-3 py-3 text-xs font-semibold text-white backdrop-blur tabular-nums">
                        {{ $category->playlists_count }} {{ trans_choice('Playlist|Playlists', $category->playlists_count) }}
                    </span>
                </div>

                <h1 class="font-display text-3xl font-normal tracking-tight sm:text-5xl leading-tight">
                    {{ $category->name }}
                </h1>

                @if($category->description)
                    <p class="text-base leading-relaxed text-white/80 sm:text-lg">
                        {{ $category->description }}
                    </p>
                @endif
            </div>
        </div>

        {{-- Playlists in this Category --}}
        @if(!empty($playlists) && $playlists->isNotEmpty())
            <section class="mb-14 space-y-6">
                <h2 class="font-display text-xl font-normal text-base-content sm:text-2xl">
                    {{ __('Curated Playlists in') }} {{ $category->name }}
                </h2>
                <div class="grid gap-6 md:grid-cols-3">
                    @foreach($playlists as $playlist)
                        <x-playlist-card :playlist="$playlist" />
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Lessons in this Category --}}
        <section class="space-y-6">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-xl font-normal text-base-content sm:text-2xl">
                    {{ __('Category Lessons') }}
                </h2>
                <span class="text-xs text-base-content/60 font-semibold tabular-nums">
                    {{ __('Showing') }} {{ $lessons->total() }} {{ trans_choice('Lesson|Lessons', $lessons->total()) }}
                </span>
            </div>

            @if($lessons->isNotEmpty())
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($lessons as $lesson)
                        <x-video-card :video="$lesson" />
                    @endforeach
                </div>

                <div class="mt-12">
                    {{ $lessons->links() }}
                </div>
            @else
                <div class="rounded-3xl border border-dashed border-base-300 p-12 text-center">
                    <p class="text-sm text-base-content/60">
                        {{ __('No lessons published in this category yet.') }}
                    </p>
                </div>
            @endif
        </section>
    </div>
</div>
@endsection

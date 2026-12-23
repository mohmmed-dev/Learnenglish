{{--
    View: Categories Index
    Displays all English learning categories with lesson/playlist counts.
    Uses daisyUI 5 `card` and `badge` components.
--}}
@extends('layout.app')

@section('content')
<div class="py-10 sm:py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Page Header --}}
        <div class="mb-10 text-center max-w-2xl mx-auto space-y-3">
            <div class="badge badge-soft badge-primary gap-2 px-3.5 py-3 text-xs font-bold">
                <span class="h-2 w-2 rounded-full bg-primary"></span>
                {{ __('Topics & Levels') }}
            </div>
            <h1 class="font-display text-3xl font-normal tracking-tight text-base-content sm:text-5xl">
                {{ __('Explore by Category') }}
            </h1>
            <p class="text-sm leading-relaxed text-base-content/65 sm:text-base">
                {{ __('Find exactly what you need to study today — from casual small talk to business meetings and accent reduction.') }}
            </p>
        </div>

        {{-- Categories Grid --}}
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($categories as $category)
                <a
                    href="{{ route('categories.show', $category->slug) }}"
                    class="card group flex flex-col justify-between rounded-3xl border border-base-300 bg-base-100 p-7 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-primary/40 hover:shadow-xl"
                >
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-primary/10 text-primary group-hover:scale-110 group-hover:bg-primary group-hover:text-primary-content transition-all duration-300">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                </svg>
                            </span>
                            <span class="badge badge-soft font-bold text-xs tabular-nums">
                                {{ $category->lessons_count }} {{ trans_choice('Lesson|Lessons', $category->lessons_count) }}
                            </span>
                        </div>

                        <h2 class="text-xl font-bold text-base-content group-hover:text-primary transition-colors">
                            {{ $category->name }}
                        </h2>

                        <p class="text-sm leading-relaxed text-base-content/65 line-clamp-3">
                            {{ $category->description }}
                        </p>
                    </div>

                    <div class="mt-6 flex items-center justify-between border-t border-base-300 pt-4">
                        <span class="text-xs font-semibold text-base-content/55 tabular-nums">
                            {{ $category->playlists_count }} {{ trans_choice('Playlist|Playlists', $category->playlists_count) }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-primary">
                            {{ __('Explore') }}
                            <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg>
                        </span>
                    </div>
                </a>
            @empty
                <div class="col-span-full rounded-3xl border border-dashed border-base-300 p-12 text-center">
                    <p class="text-sm text-base-content/60">
                        {{ __('No categories found.') }}
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

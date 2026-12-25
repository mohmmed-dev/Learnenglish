{{--
    View: Categories Index
    UX rules (consistent with other pages):
    - No intro text at top, full-bleed on mobile like YouTube.
    - Compact category cards with lesson/playlist counts, no tags.
--}}
@extends('layout.app')

@section('content')
<div class="pb-10 sm:pb-14">
    <div class="mx-auto max-w-[1600px] px-0 sm:px-6 lg:px-8 pt-0 sm:pt-6">
        <div class="grid grid-cols-1 gap-y-2 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 sm:gap-6">
            @forelse($categories as $category)
                <a
                    href="{{ route('categories.show', $category->slug) }}"
                    class="card group flex flex-col justify-between rounded-none border-b border-base-200 bg-base-100 p-4 sm:rounded-3xl sm:border sm:border-base-300 sm:p-6 sm:shadow-sm transition-all duration-300 hover:border-primary/40 hover:shadow-xl"
                >
                    <div class="space-y-3 sm:space-y-4">
                        <div class="flex items-center justify-between gap-3">
                            <span class="flex h-10 w-10 sm:h-12 sm:w-12 shrink-0 items-center justify-center rounded-2xl bg-primary/10 text-primary group-hover:scale-105 group-hover:bg-primary group-hover:text-primary-content transition-all duration-300">
                                <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                </svg>
                            </span>
                            <span class="badge badge-soft font-bold text-xs tabular-nums">
                                {{ $category->lessons_count }} {{ trans_choice('Lesson|Lessons', $category->lessons_count) }}
                            </span>
                        </div>

                        <h2 class="text-lg sm:text-xl font-bold text-base-content group-hover:text-primary transition-colors">
                            {{ $category->name }}
                        </h2>

                        @if($category->description)
                            <p class="text-sm leading-relaxed text-base-content/65 line-clamp-3">
                                {{ $category->description }}
                            </p>
                        @endif
                    </div>

                    <div class="mt-4 sm:mt-6 flex items-center justify-between border-t border-base-200 pt-3 sm:pt-4">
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
                <div class="col-span-full m-4 sm:m-0 rounded-3xl border border-dashed border-base-300 p-12 text-center">
                    <p class="text-sm text-base-content/60">{{ __('No categories found.') }}</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

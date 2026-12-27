{{--
    View: Lesson Player Show
    UX layout (requested):
    1) Large screens: 2-column grid (player | transcript side-by-side).
    2) Small screens: full-bleed mobile layout like YouTube (no side margins).
    3) Transcript scrolls inside its own container, not the whole page.
    4) Lesson meta (breadcrumbs/title/description) below after scrolling.
    5) Previous/Next lesson navigation + related lessons with image + title.
--}}
@extends('layout.app')

@section('content')
    @include('lessons.partials.translation-popup')

    <div class="pb-10 sm:pb-14">
        {{--
            Mobile: full-bleed (no horizontal padding / no gap).
            Desktop: centered wide container with 2-column grid.
        --}}
        <div class="mx-auto max-w-[1600px] lg:px-6 lg:px-8">

            {{-- Two modes: synchronized transcript scrolling | interactive test --}}
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-base-200 bg-base-100 px-4 sm:px-6 lg:px-0 pt-3 sm:pt-5 pb-3">
                <div role="tablist" aria-label="{{ __('Learning mode') }}" class="tabs tabs-boxed bg-base-200/70 p-1 rounded-2xl gap-1">
                    <button
                        type="button"
                        role="tab"
                        id="lesson-tab-transcript"
                        aria-selected="true"
                        onclick="switchLessonMode('transcript')"
                        class="tab rounded-xl font-bold gap-1.5 tab-active bg-base-100 text-primary shadow-xs nav-tap"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h8.25" />
                        </svg>
                        <span>{{ __('Transcript') }}</span>
                    </button>
                    <button
                        type="button"
                        role="tab"
                        id="lesson-tab-test"
                        aria-selected="false"
                        onclick="switchLessonMode('test')"
                        class="tab rounded-xl font-bold gap-1.5 nav-tap"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                        </svg>
                        <span>{{ __('Test') }}</span>
                    </button>
                </div>
            </div>

            {{-- Single persistent YouTube player; only the panel below/beside it switches --}}
            <section aria-label="{{ __('Lesson player') }}" class="pt-0 lg:pt-4">
                <div class="grid grid-cols-1 gap-0 lg:grid-cols-12 lg:gap-6 lg:items-start">
                    <div id="lesson-player-slot" class="lg:col-span-7">
                        @include('lessons.partials.media-player')
                    </div>
                    <div id="transcript-mode-panel" class="lg:col-span-5">
                        @include('lessons.partials.transcript-panel')
                    </div>
                </div>
            </section>

            {{-- Interactive test (mode: test) --}}
            <div id="test-mode-panel" class="hidden">
                @include('lessons.partials.quiz-panel')
            </div>

            {{--
                Lesson details, prev/next and related lessons start below the learning area.
                Horizontal padding applies only on small screens (desktop grid already has padding).
            --}}
            <div class="px-4 sm:px-6 lg:px-0">
                <section class="mt-8 sm:mt-10 space-y-6" aria-label="{{ __('Lesson details') }}">
                    @include('lessons.partials.header')

                    {{-- Previous / Next lesson navigation (only rendered when available) --}}
                    @if($previousLesson || $nextLesson)
                        <nav class="grid grid-cols-1 sm:grid-cols-2 gap-3" aria-label="{{ __('Lesson navigation') }}">
                            @if($previousLesson)
                                <a href="{{ route('lessons.show', $previousLesson->slug) }}" class="group flex items-center gap-4 rounded-2xl border border-base-300 bg-base-100 p-4 hover:border-primary/40 hover:shadow-sm transition-all">
                                    @if($previousLesson->image_url)
                                        <img src="{{ $previousLesson->image_url }}" alt="{{ $previousLesson->localized_title }}" class="h-14 w-20 rounded-xl object-cover bg-base-200 shrink-0" loading="lazy">
                                    @endif
                                    <div class="min-w-0">
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-base-content/50">{{ __('Previous lesson') }}</p>
                                        <p class="mt-1 text-sm font-bold text-base-content group-hover:text-primary line-clamp-2">{{ $previousLesson->localized_title }}</p>
                                    </div>
                                </a>
                            @endif

                            @if($nextLesson)
                                <a href="{{ route('lessons.show', $nextLesson->slug) }}" class="group flex items-center gap-4 rounded-2xl border border-primary/25 bg-primary/5 p-4 hover:border-primary/50 hover:shadow-sm transition-all">
                                    @if($nextLesson->image_url)
                                        <img src="{{ $nextLesson->image_url }}" alt="{{ $nextLesson->localized_title }}" class="h-14 w-20 rounded-xl object-cover bg-base-200 shrink-0" loading="lazy">
                                    @endif
                                    <div class="min-w-0">
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-primary/70">{{ __('Next lesson') }}</p>
                                        <p class="mt-1 text-sm font-bold text-base-content group-hover:text-primary line-clamp-2">{{ $nextLesson->localized_title }}</p>
                                    </div>
                                </a>
                            @endif
                        </nav>
                    @endif
                </section>

                {{-- Related lessons --}}
                @if($relatedLessons->isNotEmpty())
                    <section class="mt-10 sm:mt-12" aria-labelledby="related-lessons-heading">
                        <div class="flex items-center justify-between gap-4 mb-5">
                            <h2 id="related-lessons-heading" class="font-display text-xl sm:text-2xl font-normal text-base-content">{{ __('More lessons') }}</h2>
                            <a href="{{ route('lessons.index') }}" class="btn btn-ghost btn-sm text-primary font-bold">{{ __('View all') }}</a>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            @foreach($relatedLessons as $related)
                                <a href="{{ route('lessons.show', $related->slug) }}" class="group rounded-2xl border border-base-300 bg-base-100 overflow-hidden hover:border-primary/35 hover:shadow-md transition-all">
                                    <div class="aspect-video bg-base-200 overflow-hidden">
                                        @if($related->image_url)
                                            <img src="{{ $related->image_url }}" alt="{{ $related->localized_title }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                                        @endif
                                    </div>
                                    <div class="p-3.5">
                                        <h3 class="text-sm font-bold leading-snug text-base-content group-hover:text-primary line-clamp-2">{{ $related->localized_title }}</h3>
                                        <p class="mt-2 text-xs font-semibold text-primary">{{ __('Start learning now') }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>
        </div>
    </div>

    @include('lessons.partials.player-scripts')
    @include('lessons.partials.quiz-scripts')
@endsection

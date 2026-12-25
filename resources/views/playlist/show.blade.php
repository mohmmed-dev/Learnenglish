{{--
    View: Playlist Show
    UX rules (consistent with other pages):
    - No tags, full-bleed on mobile like YouTube, compact header.
    - Learner-chosen lesson filter: start lesson "from" + number of lessons "limit"
      (up to 50 lessons at once). No pagination.
--}}
@extends('layout.app')

@section('content')
@php
    $maxLimit = max(0, (int) ($maxLimit ?? 0));
    $limitOptions = array_values(array_unique(array_filter(
        [10, 20, 25, 50, (int) $limit, $maxLimit],
        fn($v) => $v >= 1 && $v <= $maxLimit
    )));
    sort($limitOptions);
    if (empty($limitOptions)) {
        $limitOptions = [max(1, $maxLimit)];
    }
@endphp

<div class="pb-10 sm:pb-14">
    <div class="mx-auto max-w-[1600px] px-0 sm:px-6 lg:px-8">

        {{-- Compact header: breadcrumbs + title + counts --}}
        <div class="px-4 sm:px-0 pt-4 sm:pt-6 space-y-3">
            <div class="breadcrumbs text-xs font-semibold text-base-content/55 overflow-x-auto">
                <ul>
                    <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors">{{ __('Home') }}</a></li>
                    <li><a href="{{ route('playlists.index') }}" class="hover:text-primary transition-colors">{{ __('Playlists') }}</a></li>
                    <li class="text-base-content/80 font-bold truncate max-w-[12rem] sm:max-w-xs">{{ $playlist->localized_name }}</li>
                </ul>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <h1 class="font-display text-2xl sm:text-3xl font-normal text-base-content">{{ $playlist->localized_name }}</h1>
                <span class="badge badge-primary font-bold text-xs tabular-nums">
                    {{ $totalLessons }} {{ trans_choice('Lesson|Lessons', $totalLessons) }}
                </span>
                @if($playlist->category)
                    <a href="{{ route('categories.show', $playlist->category->slug) }}" class="badge badge-soft font-semibold text-xs">
                        {{ $playlist->category->name }}
                    </a>
                @endif
            </div>

            @if($playlist->description)
                <div class="collapse collapse-arrow bg-base-100 border border-base-200 rounded-2xl">
                    <input type="checkbox" />
                    <div class="collapse-title font-semibold text-sm py-3">{{ __('Description') }}</div>
                    <div class="collapse-content text-sm leading-relaxed text-base-content/75 [&_p]:mb-3 [&_p:last-child]:mb-0 [&_ul]:mb-3 [&_ul]:list-disc [&_ul]:pl-5 [&_li]:mb-1">
                        {!! $playlist->localized_description !!}
                    </div>
                </div>
            @endif
        </div>

        {{-- Sticky lesson filter: choose starting lesson and how many lessons (max 50) --}}
        @if($totalLessons > 0)
            <div class="sticky top-[var(--navbar-offset)] z-30 mt-4 sm:mt-6 border-y border-base-200 bg-base-100 px-4 sm:px-0 sm:rounded-2xl sm:border sm:py-3" style="top: var(--navbar-offset, calc(4.25rem + env(safe-area-inset-top, 0px)));">
                <form action="{{ route('playlists.show', $playlist->slug) }}" method="GET" class="flex flex-wrap items-center justify-between gap-2.5 py-2.5 sm:py-0">
                    <h2 class="font-display text-lg sm:text-xl font-normal text-base-content">{{ __('Playlist Lessons') }}</h2>

                    <div class="flex flex-wrap items-center gap-2">
                        <label class="flex items-center gap-1.5 text-xs font-semibold text-base-content/65">
                            <span>{{ __('From lesson') }}</span>
                            <input
                                type="number"
                                name="from"
                                min="1"
                                max="{{ max(1, $totalLessons) }}"
                                value="{{ $from }}"
                                class="input input-bordered input-xs sm:input-sm w-16 sm:w-20 rounded-xl text-center font-bold tabular-nums"
                                aria-label="{{ __('From lesson') }}"
                            />
                        </label>

                        <label class="flex items-center gap-1.5 text-xs font-semibold text-base-content/65">
                            <span>{{ __('Show') }}</span>
                            <select name="limit" onchange="this.form.submit()" class="select select-bordered select-xs sm:select-sm w-24 sm:w-28 rounded-xl font-bold" aria-label="{{ __('Number of lessons') }}">
                                @foreach($limitOptions as $opt)
                                    <option value="{{ $opt }}" @selected((int) $limit === (int) $opt)>{{ $opt }} {{ trans_choice('Lesson|Lessons', $opt) }}</option>
                                @endforeach
                            </select>
                        </label>

                        <button type="submit" class="btn btn-primary btn-xs sm:btn-sm rounded-xl px-3 sm:px-4 font-bold">
                            {{ __('Apply') }}
                        </button>
                    </div>
                </form>
            </div>
        @endif

        {{-- Lessons Sequence --}}
        <section class="mt-3 sm:mt-5" aria-label="{{ __('Playlist Lessons') }}">
            @if($playlist->lessons->isNotEmpty())
                <div class="grid gap-y-2 sm:gap-4">
                    @foreach($playlist->lessons as $index => $lesson)
                        @php
                            $hasTranscript = (bool) ($lesson->has_transcript ?? false) || (bool) ($lesson->transcript_exists ?? false) || !empty($lesson->body);
                            $lessonNumber = $from + $index;
                        @endphp
                        <a
                            href="{{ route('lessons.show', $lesson->slug) }}"
                            class="card group relative flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-5 rounded-none border-b border-base-200 bg-base-100 px-3 py-3 sm:rounded-3xl sm:border sm:border-base-300 sm:p-5 sm:shadow-sm transition-all duration-300 hover:border-primary/40 hover:shadow-xl"
                        >
                            {{-- Sequence Number Badge --}}
                            <div class="hidden sm:flex sm:flex-col items-center justify-center sm:w-12 shrink-0">
                                <span class="font-mono-ui flex h-10 w-10 items-center justify-center rounded-2xl bg-base-200 text-sm font-bold text-base-content/75 group-hover:bg-primary group-hover:text-primary-content transition-colors tabular-nums">
                                    {{ sprintf('%02d', $lessonNumber) }}
                                </span>
                            </div>

                            {{-- Thumbnail --}}
                            <div class="relative aspect-video sm:w-56 shrink-0 overflow-hidden sm:rounded-2xl bg-slate-900">
                                @if($lesson->image_url)
                                    <img src="{{ $lesson->image_url }}" alt="{{ $lesson->localized_title }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                                @else
                                    <div class="h-full w-full bg-gradient-to-br from-[#0066E6] to-[#003e8c] flex items-center justify-center text-white font-bold">
                                        EN
                                    </div>
                                @endif
                                <span class="absolute inset-0 bg-slate-950/20 group-hover:bg-slate-950/40 transition-colors"></span>
                                <span class="font-mono-ui absolute right-2 top-2 rounded-lg bg-black/70 px-1.5 py-0.5 text-[11px] font-bold text-white sm:hidden">
                                    #{{ $lessonNumber }}
                                </span>
                                <span class="absolute inset-0 flex items-center justify-center">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-base-100 text-primary shadow-lg transition-transform group-hover:scale-110 group-hover:bg-primary group-hover:text-primary-content">
                                        <svg class="ml-0.5 h-4 w-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                            <polygon points="6 4 20 12 6 20 6 4"></polygon>
                                        </svg>
                                    </span>
                                </span>
                            </div>

                            {{-- Lesson Details (no tags) --}}
                            <div class="flex-1 min-w-0 space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if(!empty($lesson->audio_url))
                                        <span class="badge badge-soft badge-success badge-sm font-bold">{{ __('Audio Included') }}</span>
                                    @endif
                                    @if($hasTranscript)
                                        <span class="badge badge-soft badge-primary badge-sm font-bold">{{ __('Transcript') }}</span>
                                    @endif
                                </div>

                                <h3 class="text-base sm:text-lg font-bold text-base-content group-hover:text-primary transition-colors leading-snug">
                                    {{ $lesson->localized_title }}
                                </h3>

                                <p class="text-xs sm:text-sm text-base-content/65 line-clamp-2 leading-relaxed">
                                    {{ strip_tags($lesson->localized_description) }}
                                </p>
                            </div>

                            {{-- Play Action Button --}}
                            <div class="hidden sm:block sm:px-3 shrink-0">
                                <span class="btn btn-sm btn-ghost group-hover:btn-primary rounded-xl font-bold transition-all">
                                    <span>{{ __('Start') }}</span>
                                    <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                    </svg>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="mx-4 sm:mx-0 rounded-3xl border border-dashed border-base-300 p-12 text-center">
                    <p class="text-sm text-base-content/60">{{ __('No lessons have been added to this playlist yet.') }}</p>
                </div>
            @endif
        </section>
    </div>
</div>
@endsection

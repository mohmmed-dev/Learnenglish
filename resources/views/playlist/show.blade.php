{{--
    View: Playlist Show
    Displays breadcrumbs, playlist hero banner with collapsible description,
    and ordered sequence of lessons.
--}}
@extends('layout.app')

@section('content')
<div class="py-8 sm:py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumbs --}}
        <div class="breadcrumbs mb-6 text-xs font-semibold text-base-content/60">
            <ul>
                <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors">{{ __('Home') }}</a></li>
                <li><a href="{{ route('playlists.index') }}" class="hover:text-primary transition-colors">{{ __('Playlists') }}</a></li>
                <li class="text-base-content font-bold truncate max-w-xs">{{ $playlist->localized_name }}</li>
            </ul>
        </div>

        {{-- Playlist Hero Banner --}}
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#0066E6] via-[#0052b8] to-[#003e8c] p-8 sm:p-12 text-white shadow-xl brand-glow-lg mb-12">
            <span class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full border-[32px] border-white/10"></span>
            <span class="pointer-events-none absolute -bottom-28 -left-12 h-64 w-64 rounded-full bg-sky-300/15 blur-2xl"></span>

            <div class="relative z-10 max-w-3xl space-y-4">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="badge border-0 bg-white/20 px-3.5 py-3 text-xs font-bold uppercase tracking-wider text-white backdrop-blur tabular-nums">
                        {{ $playlist->lessons_count }} {{ trans_choice('Lesson|Lessons', $playlist->lessons_count) }}
                    </span>
                    @if($playlist->category)
                        <a href="{{ route('categories.show', $playlist->category->slug) }}" class="badge border-0 bg-black/25 px-3 py-3 text-xs font-semibold text-white backdrop-blur hover:bg-black/40 transition-colors">
                            {{ $playlist->category->name }}
                        </a>
                    @endif
                </div>

                <h1 class="font-display text-3xl font-normal tracking-tight sm:text-5xl leading-tight">
                    {{ $playlist->localized_name }}
                </h1>

                @if($playlist->description)
                    <div class="collapse collapse-arrow bg-white/10 rounded-2xl">
                        <input type="checkbox" />
                        <div class="collapse-title font-semibold text-sm">{{ __('Description') }}</div>
                        <div class="collapse-content text-sm leading-relaxed text-white/90 [&_p]:mb-3 [&_p:last-child]:mb-0 [&_ul]:mb-3 [&_ul]:list-disc [&_ul]:pl-5 [&_li]:mb-1 [&_strong]:text-white">
                            {!! $playlist->localized_description !!}
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Lessons Sequence --}}
        <section class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <h2 class="font-display text-xl font-normal text-base-content sm:text-2xl">
                    {{ __('Playlist Lessons') }}
                </h2>
                <span class="text-xs text-base-content/60 font-semibold">
                    {{ __('Complete the lessons in order for optimal progression') }}
                </span>
            </div>

            @if($playlist->lessons->isNotEmpty())
                <div class="grid gap-4 sm:gap-5">
                    @foreach($playlist->lessons as $index => $lesson)
                        @php
                            $hasTranscript = (bool) ($lesson->has_transcript ?? false) || (bool) ($lesson->transcript_exists ?? false) || !empty($lesson->body);
                        @endphp
                        <a
                            href="{{ route('lessons.show', $lesson->slug) }}"
                            class="card group relative flex flex-col sm:flex-row sm:items-center gap-5 rounded-3xl border border-base-300 bg-base-100 p-5 shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-xl"
                        >
                            {{-- Sequence Number Badge --}}
                            <div class="flex sm:flex-col items-center gap-2 sm:justify-center sm:w-12 shrink-0">
                                <span class="font-mono-ui flex h-10 w-10 items-center justify-center rounded-2xl bg-base-200 text-sm font-bold text-base-content/75 group-hover:bg-primary group-hover:text-primary-content transition-colors tabular-nums">
                                    {{ sprintf('%02d', $index + 1) }}
                                </span>
                            </div>

                            {{-- Thumbnail --}}
                            <div class="relative aspect-video sm:w-56 shrink-0 overflow-hidden rounded-2xl bg-slate-900">
                                @if($lesson->image_url)
                                    <img src="{{ $lesson->image_url }}" alt="{{ $lesson->localized_title }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                                @else
                                    <div class="h-full w-full bg-gradient-to-br from-[#0066E6] to-[#003e8c] flex items-center justify-center text-white font-bold">
                                        EN
                                    </div>
                                @endif
                                <span class="absolute inset-0 bg-slate-950/20 group-hover:bg-slate-950/40 transition-colors"></span>
                                <span class="absolute inset-0 flex items-center justify-center">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-base-100 text-primary shadow-lg transition-transform group-hover:scale-110 group-hover:bg-primary group-hover:text-primary-content">
                                        <svg class="ml-0.5 h-4 w-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                            <polygon points="6 4 20 12 6 20 6 4"></polygon>
                                        </svg>
                                    </span>
                                </span>
                            </div>

                            {{-- Lesson Details --}}
                            <div class="flex-1 min-w-0 space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if($lesson->tags->isNotEmpty())
                                        <span class="badge badge-soft badge-sm font-semibold">
                                            {{ $lesson->tags->first()->name }}
                                        </span>
                                    @endif
                                    @if(!empty($lesson->audio_url))
                                        <span class="badge badge-soft badge-success badge-sm font-bold">
                                            {{ __('Audio Included') }}
                                        </span>
                                    @endif
                                    @if($hasTranscript)
                                        <span class="badge badge-soft badge-primary badge-sm font-bold">
                                            {{ __('Transcript') }}
                                        </span>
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
                            <div class="sm:px-3 shrink-0">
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
                <div class="rounded-3xl border border-dashed border-base-300 p-12 text-center">
                    <p class="text-sm text-base-content/60">
                        {{ __('No lessons have been added to this playlist yet.') }}
                    </p>
                </div>
            @endif
        </section>
    </div>
</div>
@endsection

{{--
    Component: Playlist Card
    - Shows playlist cover (uses first lesson image when available, as requested).
    - Keeps content minimal and action clear.
--}}
@props([
    'playlist',
    'channelUrl' => null,
    // Full-bleed on small screens (YouTube-style), rounded card on sm+.
    'flush' => false,
])

@php
    $isModel = $playlist instanceof \App\Models\Playlist;

    $title = $isModel ? $playlist->localized_name : ($playlist['title'] ?? '');
    $slug = $isModel ? $playlist->slug : ($playlist['slug'] ?? null);
    $countText = $isModel
        ? ($playlist->lessons_count . ' ' . trans_choice('Lesson|Lessons', $playlist->lessons_count))
        : ($playlist['count'] ?? '');
    $categoryName = $isModel ? $playlist->category?->name : null;

    // Use first lesson image as playlist cover (requested UX change).
    $firstLesson = $isModel ? $playlist->lessons->first() : null;
    $imageUrl = $firstLesson?->image_url;

    $playlistUrl = $slug ? route('playlists.show', $slug) : ($channelUrl ?? config('services.youtube.channel_url'));
@endphp

<a
    href="{{ $playlistUrl }}"
    class="card group block overflow-hidden bg-base-100 transition-all duration-300 {{ $flush ? 'rounded-none border-0 shadow-none sm:rounded-3xl sm:border sm:border-base-300 sm:shadow-sm' : 'rounded-3xl border border-base-300 shadow-sm' }} hover:border-primary/35 hover:shadow-xl"
    aria-label="{{ __('Open playlist') }}: {{ $title }}"
>
    {{-- Cover image (first lesson in playlist) --}}
    <figure class="relative aspect-[4/3] overflow-hidden bg-base-200">
        @if($imageUrl)
            <img
                src="{{ $imageUrl }}"
                alt="{{ $title }}"
                loading="lazy"
                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
            />
        @else
            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-[#155EEF] to-[#0f3f9e] text-white">
                <svg class="h-12 w-12 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75Z" />
                </svg>
            </div>
        @endif

        <span class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/55 via-black/10 to-transparent"></span>

        <div class="absolute left-3 top-3 flex flex-wrap items-center gap-2">
            <span class="badge badge-sm border-0 bg-white/90 text-slate-900 font-bold shadow-sm tabular-nums">
                {{ $countText }}
            </span>
            @if($categoryName)
                <span class="badge badge-sm border-0 bg-black/45 text-white backdrop-blur">{{ $categoryName }}</span>
            @endif
        </div>
    </figure>

    <div class="card-body {{ $flush ? 'px-3 pb-5 pt-3 sm:p-5' : 'p-4 sm:p-5' }}">
        <h3 class="text-base sm:text-lg font-bold leading-snug text-base-content group-hover:text-primary transition-colors line-clamp-2">
            {{ $title }}
        </h3>
        <div class="mt-2 inline-flex items-center gap-2 text-sm font-bold text-primary">
            <span>{{ __('Start playlist') }}</span>
            <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14"></path>
                <path d="m12 5 7 7-7 7"></path>
            </svg>
        </div>
    </div>
</a>

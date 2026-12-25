{{--
    Component: Video / Lesson Card
    UX: keep card content focused (title only) and make action explicit ("Start learning now").
--}}
@props([
    'video',
    'channelUrl' => null,
    // Full-bleed on small screens (YouTube-style), rounded card on sm+.
    'flush' => false,
])

@php
    $isModel = $video instanceof \App\Models\Lesson;

    $title = $isModel ? $video->localized_title : ($video['title'] ?? '');
    $slug = $isModel ? $video->slug : ($video['slug'] ?? null);
    $duration = $isModel ? ($video->formatted_time ?: null) : ($video['duration'] ?? null);
    $imageUrl = $isModel ? $video->image_url : null;
    $hasAudio = $isModel ? !empty($video->audio_url) : false;
    $hasBody = $isModel
        ? ((bool) ($video->has_transcript ?? false) || (bool) ($video->transcript_exists ?? false) || ($video->relationLoaded('transcript') && $video->transcript !== null))
        : false;

    $youtubeId = null;
    if ($isModel && !empty($video->youtube_url)) {
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $video->youtube_url, $matches)) {
            $youtubeId = $matches[1];
        }
    } elseif (!$isModel) {
        $youtubeId = $video['youtube_id'] ?? null;
    }

    $lessonUrl = $slug ? route('lessons.show', $slug) : ($youtubeId ? "https://www.youtube.com/watch?v={$youtubeId}" : '#');
@endphp

<a
    href="{{ $lessonUrl }}"
    class="card group block h-full overflow-hidden bg-base-100 transition-all duration-300 {{ $flush ? 'rounded-none border-0 shadow-none sm:rounded-3xl sm:border sm:border-base-300 sm:shadow-sm' : 'rounded-3xl border border-base-300 shadow-sm' }} hover:border-primary/40 hover:shadow-xl"
    aria-label="{{ __('Start learning') }}: {{ $title }}"
>
    {{-- Thumbnail --}}
    <figure class="relative aspect-video overflow-hidden bg-base-200">
        @if ($imageUrl)
            <img src="{{ $imageUrl }}" alt="{{ $title }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
        @elseif ($youtubeId)
            <img src="https://i.ytimg.com/vi/{{ $youtubeId }}/hqdefault.jpg" alt="{{ $title }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
        @endif

        <span class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent"></span>

        {{-- Media availability badges --}}
        <div class="absolute left-3 top-3 flex gap-1.5">
            @if($hasAudio)
                <span class="badge badge-sm border-0 bg-emerald-500/90 text-white font-bold shadow-sm">{{ __('Audio') }}</span>
            @endif
            @if($hasBody)
                <span class="badge badge-sm border-0 bg-white/90 text-slate-900 font-bold shadow-sm">{{ __('Transcript') }}</span>
            @endif
        </div>

        @if(!empty($duration))
            <span class="font-mono-ui absolute bottom-3 right-3 rounded-lg bg-black/75 px-2 py-0.5 text-[11px] font-semibold text-white backdrop-blur tabular-nums">
                {{ $duration }}
            </span>
        @endif

        {{-- Play affordance --}}
        <span class="absolute inset-0 flex items-center justify-center">
            <span class="flex h-12 w-12 items-center justify-center rounded-full bg-white/95 text-[#155EEF] shadow-xl transition-all duration-300 group-hover:scale-110 group-hover:bg-[#155EEF] group-hover:text-white">
                <svg class="ml-0.5 h-5 w-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                    <polygon points="6 4 20 12 6 20 6 4"></polygon>
                </svg>
            </span>
        </span>
    </figure>

    {{-- Body: title only + clear CTA (requested) --}}
    <div class="card-body {{ $flush ? 'px-3 pb-5 pt-3 sm:p-5' : 'p-4 sm:p-5' }} gap-3">
        <h3 class="text-base sm:text-lg font-bold leading-snug text-base-content transition-colors group-hover:text-primary line-clamp-2">
            {{ $title }}
        </h3>

        <div class="mt-auto pt-1">
            <span class="inline-flex items-center gap-2 rounded-xl bg-[#155EEF]/10 px-3 py-2 text-sm font-bold text-[#155EEF] transition-colors group-hover:bg-[#155EEF] group-hover:text-white">
                {{ __('Start learning now') }}
                <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14"></path>
                    <path d="m12 5 7 7-7 7"></path>
                </svg>
            </span>
        </div>
    </div>
</a>

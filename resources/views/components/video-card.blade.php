{{--
    Component: Video / Lesson Card
    Displays a lesson thumbnail (16:9), level badge, audio/transcript availability badges,
    duration pill, localized title, description, and playlist link.
    Uses daisyUI 5 `card` and `badge` components with responsive hover transitions.
--}}
@props([
    'video',
    'channelUrl' => null,
])

@php
    $isModel = $video instanceof \App\Models\Lesson;

    $title = $isModel ? $video->localized_title : ($video['title'] ?? '');
    $description = $isModel ? strip_tags($video->localized_description) : ($video['description'] ?? '');
    $slug = $isModel ? $video->slug : ($video['slug'] ?? null);
    $categoryName = $isModel ? ($video->category?->name ?? __('English')) : ($video['topic'] ?? __('English'));
    $level = $isModel ? ($video->tags->first()?->name ?? __('Lesson')) : ($video['level'] ?? __('Lesson'));
    $duration = $isModel ? ($video->formatted_time ?: null) : ($video['duration'] ?? '10:00');
    $posterClass = !$isModel ? ($video['poster'] ?? 'poster-brand') : 'poster-brand';
    $imageUrl = $isModel ? $video->image_url : null;
    $hasAudio = $isModel ? !empty($video->audio_url) : false;
    $hasBody = $isModel
        ? ((bool) ($video->has_transcript ?? false) || (bool) ($video->transcript_exists ?? false) || ($video->relationLoaded('transcript') && $video->transcript !== null) || !empty($video->body))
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
    class="card group h-full overflow-hidden rounded-3xl border border-base-300 bg-base-100 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-primary/40 hover:shadow-xl"
    aria-label="{{ __('Watch lesson') }}: {{ $title }}"
>
    {{-- Thumbnail Header --}}
    <figure class="relative aspect-video overflow-hidden {{ $posterClass }}">
        @if ($imageUrl)
            <img
                src="{{ $imageUrl }}"
                alt="{{ $title }}"
                loading="lazy"
                class="h-full w-full object-cover opacity-95 transition-transform duration-500 group-hover:scale-105"
            >
        @elseif ($youtubeId)
            <img
                src="https://i.ytimg.com/vi/{{ $youtubeId }}/hqdefault.jpg"
                alt="{{ $title }}"
                loading="lazy"
                class="h-full w-full object-cover opacity-95 transition-transform duration-500 group-hover:scale-105"
            >
        @endif

        <span class="pointer-events-none absolute inset-0 bg-gradient-to-t from-slate-950/65 via-transparent to-transparent"></span>

        {{-- Level Badge --}}
        <span class="badge badge-sm absolute left-3.5 top-3.5 border-0 bg-base-100/90 font-bold text-primary shadow-sm backdrop-blur">
            {{ $level }}
        </span>

        {{-- Feature Badges (Audio & Transcript) --}}
        <div class="absolute right-3.5 top-3.5 flex gap-1.5">
            @if($hasAudio)
                <span class="badge badge-sm badge-success gap-1 border-0 text-[10px] font-bold text-white shadow-sm" title="{{ __('Audio available') }}">
                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z"/>
                    </svg>
                    <span>{{ __('Audio') }}</span>
                </span>
            @endif
            @if($hasBody)
                <span class="badge badge-sm badge-secondary gap-1 border-0 text-[10px] font-bold shadow-sm" title="{{ __('Interactive transcript') }}">
                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                    </svg>
                    <span>{{ __('Transcript') }}</span>
                </span>
            @endif
        </div>

        {{-- Duration Pill --}}
        @if(!empty($duration))
            <span class="font-mono-ui absolute bottom-3 right-3.5 rounded-lg bg-black/75 px-2 py-0.5 text-[11px] font-semibold text-white backdrop-blur tabular-nums">
                {{ $duration }}
            </span>
        @endif

        {{-- Center Play Overlay --}}
        <span class="absolute inset-0 flex items-center justify-center">
            <span class="flex h-12 w-12 items-center justify-center rounded-full bg-base-100 text-primary shadow-xl transition-all duration-300 group-hover:scale-110 group-hover:bg-primary group-hover:text-primary-content">
                <svg class="ml-0.5 h-5 w-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                    <polygon points="6 4 20 12 6 20 6 4"></polygon>
                </svg>
            </span>
        </span>
    </figure>

    {{-- Card Body --}}
    <div class="card-body flex-1 p-5 sm:p-6">
        <p class="text-xs font-bold uppercase tracking-wider text-primary">
            {{ $categoryName }}
        </p>
        <h3 class="card-title text-base sm:text-lg font-bold leading-snug text-base-content transition-colors group-hover:text-primary line-clamp-2">
            {{ $title }}
        </h3>
        <p class="flex-1 text-sm leading-relaxed text-base-content/65 line-clamp-2">
            {{ $description }}
        </p>
        <div class="card-actions mt-4 items-center justify-between border-t border-base-300 pt-3.5">
            <span class="inline-flex items-center gap-1.5 text-sm font-bold text-primary">
                {{ __('Practice lesson') }}
                <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14"></path>
                    <path d="m12 5 7 7-7 7"></path>
                </svg>
            </span>
            @if($isModel && $video->playlist)
                <span class="text-xs text-base-content/55 truncate max-w-[140px]" title="{{ $video->playlist->localized_name }}">
                    {{ $video->playlist->localized_name }}
                </span>
            @endif
        </div>
    </div>
</a>

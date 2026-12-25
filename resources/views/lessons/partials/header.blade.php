{{--
    Partial: Lesson details (below player/transcript)
    Contains breadcrumbs, title, tags/category, share, and description.
--}}
<div class="space-y-4">
    {{-- Breadcrumbs --}}
    <div class="breadcrumbs text-xs font-semibold text-base-content/55 py-0 overflow-x-auto">
        <ul>
            <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors">{{ __('Home') }}</a></li>
            <li><a href="{{ route('lessons.index') }}" class="hover:text-primary transition-colors">{{ __('Lessons') }}</a></li>
            @if($lesson->category)
                <li><a href="{{ route('categories.show', $lesson->category->slug) }}" class="hover:text-primary transition-colors">{{ $lesson->category->name }}</a></li>
            @endif
            <li class="text-base-content/80 font-bold truncate max-w-[14rem] sm:max-w-xs">{{ $lesson->localized_title }}</li>
        </ul>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
        <div class="space-y-3 min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                @if($lesson->category)
                    <span class="badge badge-soft badge-primary font-bold text-xs">{{ $lesson->category->name }}</span>
                @endif
                @if($lesson->playlist)
                    <a href="{{ route('playlists.show', $lesson->playlist->slug) }}" class="badge badge-soft badge-secondary font-bold text-xs hover:opacity-80 transition-opacity">
                        {{ $lesson->playlist->localized_name }}
                    </a>
                @endif
                <span class="text-xs text-base-content/50 tabular-nums">{{ $lesson->created_at->format('M d, Y') }}</span>
            </div>

            <h1 class="font-display text-2xl sm:text-3xl lg:text-4xl font-normal text-base-content tracking-tight leading-snug">
                {{ $lesson->localized_title }}
            </h1>
        </div>

        <button
            type="button"
            onclick="copyCurrentUrl(this)"
            class="btn btn-sm btn-outline rounded-xl border-base-300 text-xs font-semibold shrink-0 self-start"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />
            </svg>
            <span>{{ __('Share') }}</span>
        </button>
    </div>

    @if(!empty($lesson->localized_description))
        <div class="collapse collapse-arrow bg-base-100 border border-base-300 rounded-2xl">
            <input type="checkbox" />
            <div class="collapse-title font-semibold text-sm">{{ __('Description') }}</div>
            <div class="collapse-content text-sm leading-relaxed text-base-content/75 [&_p]:mb-3 [&_p:last-child]:mb-0 [&_ul]:mb-3 [&_ul]:list-disc [&_ul]:pl-5 [&_li]:mb-1">
                {!! $lesson->localized_description !!}
            </div>
        </div>
    @endif
</div>

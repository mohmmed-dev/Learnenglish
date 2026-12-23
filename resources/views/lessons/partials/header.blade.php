{{--
    Partial: Lesson Header & Description
    Includes breadcrumbs, auto-follow toggle, category/playlist badges,
    lesson title, share button, and collapsible lesson description.
--}}
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    {{-- Breadcrumbs --}}
    <div class="breadcrumbs text-xs font-semibold text-base-content/60 py-1">
        <ul>
            <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors">{{ __('Home') }}</a></li>
            <li><a href="{{ route('lessons.index') }}" class="hover:text-primary transition-colors">{{ __('Lessons') }}</a></li>
            @if($lesson->category)
                <li>
                    <a href="{{ route('categories.show', $lesson->category->slug) }}" class="hover:text-primary transition-colors">
                        {{ $lesson->category->name }}
                    </a>
                </li>
            @endif
            <li class="text-base-content font-bold truncate max-w-xs">{{ $lesson->localized_title }}</li>
        </ul>
    </div>

    {{-- Auto-follow Transcript Toggle --}}
    <label class="flex items-center gap-2 cursor-pointer select-none text-xs font-semibold text-base-content/75 bg-base-200/80 hover:bg-base-200 px-3 py-1.5 rounded-full transition-colors">
        <input type="checkbox" id="autoscroll-toggle" checked class="checkbox checkbox-xs checkbox-primary" />
        <span>{{ __('Auto-follow speech') }}</span>
    </label>
</div>

{{-- Title, Meta Badges & Share Button --}}
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div class="space-y-2 max-w-4xl">
        <div class="flex flex-wrap items-center gap-2">
            @if($lesson->category)
                <span class="badge badge-soft badge-primary font-bold text-xs">
                    {{ $lesson->category->name }}
                </span>
            @endif
            @if($lesson->playlist)
                <a href="{{ route('playlists.show', $lesson->playlist->slug) }}" class="badge badge-soft badge-secondary font-bold text-xs hover:opacity-80 transition-opacity">
                    {{ $lesson->playlist->localized_name }}
                </a>
            @endif
            <span class="text-xs text-base-content/55 tabular-nums">
                {{ $lesson->created_at->format('M d, Y') }}
            </span>
        </div>
        <h1 class="font-display text-2xl sm:text-3xl font-normal text-base-content tracking-tight leading-snug">
            {{ $lesson->localized_title }}
        </h1>
    </div>

    <div class="flex items-center gap-2">
        <button
            type="button"
            onclick="copyCurrentUrl(this)"
            class="btn btn-sm btn-outline rounded-xl border-base-300 text-xs font-semibold"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />
            </svg>
            <span>{{ __('Share') }}</span>
        </button>
    </div>
</div>

{{-- Collapsible Description --}}
@if(!empty($lesson->localized_description))
    <div class="collapse collapse-arrow bg-base-100 border border-base-300 rounded-2xl mb-6">
        <input type="checkbox" />
        <div class="collapse-title font-semibold text-sm">{{ __('Description') }}</div>
        <div class="collapse-content text-sm leading-relaxed text-base-content/80 [&_p]:mb-3 [&_p:last-child]:mb-0 [&_ul]:mb-3 [&_ul]:list-disc [&_ul]:pl-5 [&_li]:mb-1 [&_strong]:text-base-content">
            {!! $lesson->localized_description !!}
        </div>
    </div>
@endif

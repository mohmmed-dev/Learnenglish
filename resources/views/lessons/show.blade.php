{{--
    View: Lesson Player Show
    Modularized into focused partials for maintainability:
    - translation-popup: Selection translation & flashcard saving
    - header: Breadcrumbs, auto-follow toggle, title, share & description
    - media-player: Video/Audio player, speed controls, jump buttons, playlist queue
    - transcript-panel: Searchable synchronized transcript feed
    - player-scripts: Synchronized playback & translation JS
--}}
@extends('layout.app')

@section('content')
    @include('lessons.partials.translation-popup')

    <div class="py-6 sm:py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @include('lessons.partials.header')

            {{-- 2-Column Responsive Focus Grid --}}
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 items-start">
                @include('lessons.partials.media-player')
                @include('lessons.partials.transcript-panel')
            </div>
        </div>
    </div>

    @include('lessons.partials.player-scripts')
@endsection

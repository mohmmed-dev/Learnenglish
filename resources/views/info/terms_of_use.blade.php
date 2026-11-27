@extends('layout.app')

@section('content')
<div class="py-10 sm:py-16">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumbs --}}
        <nav class="mb-6 flex items-center gap-2 text-xs font-semibold text-base-content/60" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-[#0066E6] transition-colors">{{ __('Home') }}</a>
            <span class="text-base-content/30">/</span>
            <span class="text-base-content font-bold">{{ __('Terms of Use') }}</span>
        </nav>

        {{-- Header --}}
        <div class="mb-10 text-center sm:text-left">
            <div class="inline-flex items-center gap-2 rounded-full bg-emerald-500/10 px-3.5 py-1 text-xs font-bold text-emerald-600 dark:text-emerald-400 mb-3">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                </svg>
                <span>{{ __('Community & Learning Guidelines') }}</span>
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-base-content">
                {{ __('Terms of Use') }}
            </h1>
            <p class="mt-2 text-sm text-base-content/65">
                {{ __('Last updated') }}: <span class="font-semibold text-base-content">{{ __('November 2026') }}</span> &bull; 
                {{ __('learnenglishaudio.com') }}
            </p>
        </div>

        {{-- Main Document Card --}}
        <div class="rounded-3xl border border-base-200 bg-base-100 p-6 sm:p-10 shadow-md dark:border-base-content/10 space-y-8 text-sm sm:text-base leading-relaxed text-base-content/85">

            {{-- Welcome Note --}}
            <div class="rounded-2xl bg-linear-to-r from-emerald-500/10 to-teal-500/10 p-5 sm:p-6 border border-emerald-500/15">
                <h2 class="text-base sm:lg font-bold text-emerald-700 dark:text-emerald-400 mb-2">
                    {{ __('Welcome to LearnEnglish Audio!') }}
                </h2>
                <p class="text-xs sm:text-sm text-base-content/80 leading-relaxed">
                    {{ __('LearnEnglish Audio (learnenglishaudio.com) is built to help ambitious learners around the world speak and understand real English through daily stories, podcasts, conversations, and interactive transcripts. By exploring and using this website, you agree to these fair and friendly terms.') }}
                </p>
            </div>

            {{-- 1. Using Our Educational Content --}}
            <section class="space-y-3">
                <div class="flex items-center gap-3">
                    <span class="flex h-7 w-7 items-center justify-center rounded-xl bg-emerald-600 text-xs font-bold text-white shadow-xs">1</span>
                    <h2 class="text-lg sm:text-xl font-bold text-base-content">{{ __('Educational Purpose & Personal Use') }}</h2>
                </div>
                <p class="text-base-content/75">
                    {{ __('All lessons, audio tracks, dialogues, stories, and timestamped transcripts provided on this website are designed for your personal English learning, shadowing, and listening practice. You are encouraged to:') }}
                </p>
                <ul class="list-disc list-inside space-y-2 pl-2 text-base-content/75">
                    <li>{{ __('Listen, repeat, and shadow sentences to improve pronunciation and natural conversation flow.') }}</li>
                    <li>{{ __('Adjust playback speeds, follow synchronized transcripts, and practice anywhere on mobile or desktop.') }}</li>
                    <li>{{ __('Share direct links to your favorite lessons with friends, study partners, or students.') }}</li>
                </ul>
            </section>

            <div class="h-px bg-base-200 dark:bg-base-content/10"></div>

            {{-- 2. Respectful Conduct & Prohibited Activities --}}
            <section class="space-y-3">
                <div class="flex items-center gap-3">
                    <span class="flex h-7 w-7 items-center justify-center rounded-xl bg-emerald-600 text-xs font-bold text-white shadow-xs">2</span>
                    <h2 class="text-lg sm:text-xl font-bold text-base-content">{{ __('Fair Use & Platform Respect') }}</h2>
                </div>
                <p class="text-base-content/75">
                    {{ __('To keep the platform fast, accessible, and enjoyable for all learners, we kindly ask you not to:') }}
                </p>
                <ul class="list-disc list-inside space-y-2 pl-2 text-base-content/75">
                    <li>{{ __('Use malicious bots, scrapers, or automated tools that overwhelm server resources or degrade audio streaming for others.') }}</li>
                    <li>{{ __('Re-package, re-sell, or re-distribute our proprietary synchronized transcripts for commercial gain without written consent.') }}</li>
                    <li>{{ __('Attempt to breach, tamper with, or circumvent website security, authentication, or admin areas.') }}</li>
                </ul>
            </section>

            <div class="h-px bg-base-200 dark:bg-base-content/10"></div>

            {{-- 3. Audio & YouTube Video Intellectual Property --}}
            <section class="space-y-3">
                <div class="flex items-center gap-3">
                    <span class="flex h-7 w-7 items-center justify-center rounded-xl bg-emerald-600 text-xs font-bold text-white shadow-xs">3</span>
                    <h2 class="text-lg sm:text-xl font-bold text-base-content">{{ __('Intellectual Property & YouTube Attribution') }}</h2>
                </div>
                <p class="text-base-content/75">
                    {{ __('Video lessons displayed on LearnEnglish Audio originate from authentic YouTube channel content and creators. All rights, branding, and copyright of video productions belong to their respective creators. Our platform enhances the learning value by pairing them with precise synchronized transcripts, sentence breakdowns, and focused audio practice under fair educational principles.') }}
                </p>
            </section>

            <div class="h-px bg-base-200 dark:bg-base-content/10"></div>

            {{-- 4. Continuous Improvement & Availability --}}
            <section class="space-y-3">
                <div class="flex items-center gap-3">
                    <span class="flex h-7 w-7 items-center justify-center rounded-xl bg-emerald-600 text-xs font-bold text-white shadow-xs">4</span>
                    <h2 class="text-lg sm:text-xl font-bold text-base-content">{{ __('Continuous Improvement & Availability') }}</h2>
                </div>
                <p class="text-base-content/75">
                    {{ __('We continually refine our transcripts, audio quality, and learning features. While we aim for 99.9% uptime and accurate transcriptions, the service is provided as-is, and we occasionally update or adjust content to maintain the best quality.') }}
                </p>
            </section>

            <div class="h-px bg-base-200 dark:bg-base-content/10"></div>

            {{-- 5. Inquiries & Feedback --}}
            <section class="space-y-3">
                <div class="flex items-center gap-3">
                    <span class="flex h-7 w-7 items-center justify-center rounded-xl bg-emerald-600 text-xs font-bold text-white shadow-xs">5</span>
                    <h2 class="text-lg sm:text-xl font-bold text-base-content">{{ __('Questions or Suggestions?') }}</h2>
                </div>
                <p class="text-base-content/75">
                    {{ __('If you have any questions regarding these terms or have ideas to make learning English even more exciting on learnenglishaudio.com, our team is always eager to hear from you.') }}
                </p>
            </section>

            {{-- Action Box --}}
            <div class="rounded-2xl border border-base-200 bg-base-200/50 p-6 flex flex-col sm:flex-row items-center justify-between gap-4 dark:border-base-content/10">
                <div>
                    <h3 class="font-bold text-base-content">{{ __('Have a suggestion or request?') }}</h3>
                    <p class="text-xs text-base-content/70 mt-0.5">{{ __('Send us a message anytime — we read every piece of learner feedback.') }}</p>
                </div>
                <a href="{{ route('contact.us') }}" class="btn btn-sm bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl px-4 text-xs font-bold">
                    {{ __('Contact Us') }}
                </a>
            </div>

        </div>
    </div>
</div>
@endsection

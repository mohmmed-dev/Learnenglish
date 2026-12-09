@extends('layout.app')

@section('content')
<div class="py-10 sm:py-16">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumbs --}}
        <nav class="mb-6 flex items-center gap-2 text-xs font-semibold text-base-content/60" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-[#0066E6] transition-colors">{{ __('Home') }}</a>
            <span class="text-base-content/30">/</span>
            <span class="text-base-content font-bold">{{ __('Privacy Policy') }}</span>
        </nav>

        {{-- Header --}}
        <div class="mb-10 text-center sm:text-left">
            <div class="inline-flex items-center gap-2 rounded-full bg-[#0066E6]/10 px-3.5 py-1 text-xs font-bold text-[#0066E6] mb-3">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                </svg>
                <span>{{ __('Privacy & Learner Trust') }}</span>
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-base-content">
                {{ __('Privacy Policy') }}
            </h1>
            <p class="mt-2 text-sm text-base-content/65">
                {{ __('Last updated') }}: <span class="font-semibold text-base-content">{{ __('November 2026') }}</span> &bull; 
                {{ __('learnenglishaudio.com') }}
            </p>
        </div>

        {{-- Main Document Card --}}
        <div class="rounded-3xl border border-base-200 bg-base-100 p-6 sm:p-10 shadow-md dark:border-base-content/10 space-y-8 text-sm sm:text-base leading-relaxed text-base-content/85">

            {{-- Welcome Note --}}
            <div class="rounded-2xl bg-linear-to-r from-[#0066E6]/10 to-indigo-500/10 p-5 sm:p-6 border border-[#0066E6]/15">
                <h2 class="text-base sm:text-lg font-bold text-[#0066E6] dark:text-blue-400 mb-2">
                    {{ __('Our Simple Promise to You') }}
                </h2>
                <p class="text-xs sm:text-sm text-base-content/80 leading-relaxed">
                    {{ __('At LearnEnglish Audio (learnenglishaudio.com), we believe learning English through real conversations, podcasts, and stories should be enjoyable, natural, and private. We respect your personal space and only collect the minimal details needed to deliver a smooth listening and shadowing experience.') }}
                </p>
            </div>

            {{-- 1. What We Collect --}}
            <section class="space-y-3">
                <div class="flex items-center gap-3">
                    <span class="flex h-7 w-7 items-center justify-center rounded-xl bg-[#0066E6] text-xs font-bold text-white shadow-xs">1</span>
                    <h2 class="text-lg sm:text-xl font-bold text-base-content">{{ __('Information We Collect') }}</h2>
                </div>
                <p class="text-base-content/75">
                    {{ __('We do not believe in intrusive tracking or harvesting personal profiles. We only handle information you voluntarily provide or that is technically necessary for audio playback:') }}
                </p>
                <ul class="list-disc list-inside space-y-2 pl-2 text-base-content/75">
                    <li><strong class="text-base-content">{{ __('Account Basics') }}:</strong> {{ __('If you sign in using Google, we only receive your public name, email address, and avatar to personalize your learning dashboard.') }}</li>
                    <li><strong class="text-base-content">{{ __('Learning Preferences') }}:</strong> {{ __('We store local preferences such as your chosen playback speed (e.g., 0.75x, 1x), theme mode (light/dark), and auto-scroll choices directly on your browser.') }}</li>
                    <li><strong class="text-base-content">{{ __('Contact Messages') }}:</strong> {{ __('When you reach out via our contact form, we save your name, email, and message solely to respond to your inquiry.') }}</li>
                </ul>
            </section>

            <div class="h-px bg-base-200 dark:bg-base-content/10"></div>

            {{-- 2. How We Use It --}}
            <section class="space-y-3">
                <div class="flex items-center gap-3">
                    <span class="flex h-7 w-7 items-center justify-center rounded-xl bg-[#0066E6] text-xs font-bold text-white shadow-xs">2</span>
                    <h2 class="text-lg sm:text-xl font-bold text-base-content">{{ __('How We Use Your Information') }}</h2>
                </div>
                <p class="text-base-content/75">
                    {{ __('Everything we do is designed to make your English listening practice effortless:') }}
                </p>
                <ul class="list-disc list-inside space-y-2 pl-2 text-base-content/75">
                    <li>{{ __('Stream podcasts, stories, and YouTube lessons with synchronized word-by-word and line-by-line transcripts.') }}</li>
                    <li>{{ __('Remember your progress, playback speed, and interface language (English, Arabic, Spanish, or Portuguese).') }}</li>
                    <li>{{ __('Protect the platform against abuse, bot attacks, and unauthorized automated scraping.') }}</li>
                    <li>{{ __('Respond promptly to your feedback, suggestions, or technical questions.') }}</li>
                </ul>
            </section>

            <div class="h-px bg-base-200 dark:bg-base-content/10"></div>

            {{-- 3. Third-Party Services --}}
            <section class="space-y-3">
                <div class="flex items-center gap-3">
                    <span class="flex h-7 w-7 items-center justify-center rounded-xl bg-[#0066E6] text-xs font-bold text-white shadow-xs">3</span>
                    <h2 class="text-lg sm:text-xl font-bold text-base-content">{{ __('Third-Party Services (YouTube & Cloud Storage)') }}</h2>
                </div>
                <p class="text-base-content/75">
                    {{ __('To give you the highest quality audio and authentic native speaker dialogues, we integrate standard trusted tools:') }}
                </p>
                <ul class="list-disc list-inside space-y-2 pl-2 text-base-content/75">
                    <li><strong class="text-base-content">YouTube:</strong> {{ __('Embedded video lessons use official YouTube player APIs adhering to YouTube Terms of Service and Google Privacy Policy.') }}</li>
                    <li><strong class="text-base-content">Cloud Audio Delivery (S3 / CDN):</strong> {{ __('Audio tracks and podcast recordings are delivered via secure cloud storage networks to ensure instant, buffer-free listening worldwide.') }}</li>
                    <li><strong class="text-base-content">Google OAuth:</strong> {{ __('For safe, password-less login without requiring you to create another insecure password.') }}</li>
                </ul>
            </section>

            <div class="h-px bg-base-200 dark:bg-base-content/10"></div>

            {{-- 4. Cookies & Local Storage --}}
            <section class="space-y-3">
                <div class="flex items-center gap-3">
                    <span class="flex h-7 w-7 items-center justify-center rounded-xl bg-[#0066E6] text-xs font-bold text-white shadow-xs">4</span>
                    <h2 class="text-lg sm:text-xl font-bold text-base-content">{{ __('Cookies & Local Storage') }}</h2>
                </div>
                <p class="text-base-content/75">
                    {{ __('We do not use intrusive advertising cookies. We only use functional cookies and browser storage to remember your preferred language (EN/AR/ES/PT), your active theme, and your authenticated session.') }}
                </p>
            </section>

            <div class="h-px bg-base-200 dark:bg-base-content/10"></div>

            {{-- 5. Your Rights & Control --}}
            <section class="space-y-3">
                <div class="flex items-center gap-3">
                    <span class="flex h-7 w-7 items-center justify-center rounded-xl bg-[#0066E6] text-xs font-bold text-white shadow-xs">5</span>
                    <h2 class="text-lg sm:text-xl font-bold text-base-content">{{ __('Your Rights & Data Control') }}</h2>
                </div>
                <p class="text-base-content/75">
                    {{ __('You are always in full control of your presence on learnenglishaudio.com. You can request access, correction, or complete deletion of your account and associated data at any time by contacting us.') }}
                </p>
            </section>

            {{-- Contact box --}}
            <div class="rounded-2xl border border-base-200 bg-base-200/50 p-6 flex flex-col sm:flex-row items-center justify-between gap-4 dark:border-base-content/10">
                <div>
                    <h3 class="font-bold text-base-content">{{ __('Have privacy questions or requests?') }}</h3>
                    <p class="text-xs text-base-content/70 mt-0.5">{{ __('We are genuine humans building this learning platform and we are happy to assist.') }}</p>
                </div>
                <a href="{{ route('contact.us') }}" class="btn btn-sm btn-primary rounded-xl px-4 text-xs font-bold">
                    {{ __('Contact Support') }}
                </a>
            </div>

        </div>
    </div>
</div>
@endsection

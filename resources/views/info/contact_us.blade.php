@extends('layout.app')

@section('content')
<div class="py-10 sm:py-16">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumbs --}}
        <nav class="mb-6 flex items-center gap-2 text-xs font-semibold text-base-content/60" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-[#0066E6] transition-colors">{{ __('Home') }}</a>
            <span class="text-base-content/30">/</span>
            <span class="text-base-content font-bold">{{ __('Contact Us') }}</span>
        </nav>

        {{-- Main Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            {{-- Left Column: Friendly Info & Encouragement --}}
            <div class="lg:col-span-5 space-y-6">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full bg-[#0066E6]/10 px-3.5 py-1 text-xs font-bold text-[#0066E6] mb-3">
                        <span class="flex h-2 w-2 rounded-full bg-[#0066E6] animate-pulse"></span>
                        <span>{{ __('We Are Here To Help') }}</span>
                    </div>
                    <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-base-content">
                        {{ __('Let\'s Talk & Learn Together') }}
                    </h1>
                    <p class="mt-3 text-sm leading-relaxed text-base-content/70">
                        {{ __('Have a suggestion for a new English story or podcast? Noticed an issue with a transcript? Or just want to say hi? We love connecting with learners and will get back to you personally.') }}
                    </p>
                </div>

                {{-- Contact Info Cards --}}
                <div class="space-y-3.5">
                    <div class="flex items-start gap-3.5 rounded-2xl border border-base-200 bg-base-100 p-4 shadow-xs dark:border-base-content/10">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#0066E6]/10 text-[#0066E6]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-base-content/50">{{ __('Direct Email') }}</h3>
                            <a href="mailto:support@learnenglishaudio.com" class="text-sm font-bold text-base-content hover:text-[#0066E6] transition-colors">
                                support@learnenglishaudio.com
                            </a>
                            <p class="text-[11px] text-base-content/60 mt-0.5">{{ __('Expect a response within 24 hours') }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5 rounded-2xl border border-base-200 bg-base-100 p-4 shadow-xs dark:border-base-content/10">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-500/10 text-red-600">
                            <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24">
                                <path d="M23.5 6.2a3 3 0 0 0-2.1-2.2C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.2c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.2A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8ZM9.5 15.6V8.4L15.8 12l-6.3 3.6Z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-base-content/50">{{ __('YouTube Community') }}</h3>
                            <a href="{{ config('services.youtube.channel_url', 'https://www.youtube.com/') }}" target="_blank" rel="noopener noreferrer" class="text-sm font-bold text-base-content hover:text-[#0066E6] transition-colors">
                                {{ __('Visit LearnEnglish Channel') }} &rarr;
                            </a>
                            <p class="text-[11px] text-base-content/60 mt-0.5">{{ __('Leave comments on lessons and practice with fellow learners') }}</p>
                        </div>
                    </div>
                </div>

                {{-- Motivational Quote Box --}}
                <div class="rounded-2xl bg-base-200/60 p-5 border border-base-200 dark:border-base-content/10">
                    <p class="text-xs italic text-base-content/80 leading-relaxed">
                        &ldquo;{{ __('Consistency beats intensity. Listening to just 10 minutes of real English stories every day will transform your speaking fluency.') }}&rdquo;
                    </p>
                    <p class="mt-2 text-[11px] font-bold text-[#0066E6]">— {{ __('The LearnEnglish Audio Team') }}</p>
                </div>
            </div>

            {{-- Right Column: Interactive Contact Form --}}
            <div class="lg:col-span-7">
                <div class="rounded-3xl border border-base-200 bg-base-100 p-6 sm:p-9 shadow-md dark:border-base-content/10">
                    <h2 class="text-xl font-bold text-base-content mb-1">
                        {{ __('Send Us a Message') }}
                    </h2>
                    <p class="text-xs text-base-content/60 mb-6">
                        {{ __('Fill out this simple form and our team will get back to your inbox.') }}
                    </p>

                    @if(session('success'))
                        <div class="mb-6 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 p-4 text-xs font-bold text-emerald-700 dark:text-emerald-400 flex items-center gap-2.5">
                            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-base-content/70 mb-1.5">
                                    {{ __('Your Name') }} <span class="text-red-500">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name', auth()->user()?->name) }}"
                                    required
                                    placeholder="{{ __('e.g., Sarah Adam') }}"
                                    class="w-full rounded-xl border border-base-300 bg-base-200/40 px-3.5 py-2.5 text-sm text-base-content transition-colors focus:border-[#0066E6] focus:bg-base-100 focus:outline-none"
                                />
                                @error('name')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-base-content/70 mb-1.5">
                                    {{ __('Email Address') }} <span class="text-red-500">*</span>
                                </label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email', auth()->user()?->email) }}"
                                    required
                                    placeholder="{{ __('you@example.com') }}"
                                    class="w-full rounded-xl border border-base-300 bg-base-200/40 px-3.5 py-2.5 text-sm text-base-content transition-colors focus:border-[#0066E6] focus:bg-base-100 focus:outline-none"
                                />
                                @error('email')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="block text-xs font-bold uppercase tracking-wider text-base-content/70 mb-1.5">
                                {{ __('Subject') }}
                            </label>
                            <input
                                type="text"
                                id="subject"
                                name="subject"
                                value="{{ old('subject') }}"
                                placeholder="{{ __('e.g., Question about Beginner Podcast transcripts') }}"
                                class="w-full rounded-xl border border-base-300 bg-base-200/40 px-3.5 py-2.5 text-sm text-base-content transition-colors focus:border-[#0066E6] focus:bg-base-100 focus:outline-none"
                            />
                            @error('subject')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="message" class="block text-xs font-bold uppercase tracking-wider text-base-content/70 mb-1.5">
                                {{ __('Message') }} <span class="text-red-500">*</span>
                            </label>
                            <textarea
                                id="message"
                                name="message"
                                rows="5"
                                required
                                placeholder="{{ __('How can we help you on your English journey? Write your thoughts here...') }}"
                                class="w-full rounded-xl border border-base-300 bg-base-200/40 px-3.5 py-2.5 text-sm text-base-content transition-colors focus:border-[#0066E6] focus:bg-base-100 focus:outline-none resize-y"
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <button
                            type="submit"
                            class="w-full rounded-xl bg-[#0066E6] py-3 text-sm font-bold text-white shadow-md shadow-[#0066E6]/25 transition-all hover:bg-[#0052b8] active:scale-[0.99] cursor-pointer"
                        >
                            {{ __('Send Message') }} &rarr;
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

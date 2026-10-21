@extends('layouts.base')

@section('title', 'FAQ: Platforms, Limits, Prompts & Backup')
@section('meta_description', 'Answers about Softtools AI Folders: supported platforms, Free and Pro limits, prompt management, backup and restore, cloud sync, and search for ChatGPT, Claude, and Gemini.')
@section('breadcrumb', 'FAQ')

@push('structured-data')
    @include('partials.schema.faq', ['items' => config('faq')])
@endpush

@section('content')
    @include('partials.nav-dark')

    <section class="relative pt-32 pb-16 md:pt-40 md:pb-20 overflow-hidden bg-gradient-to-b from-slate-100 via-white to-white">
        <div
            class="absolute inset-0 bg-no-repeat bg-cover bg-center opacity-50 pointer-events-none"
            style="background-image: url('/images/home/hero-atmosphere.jpg');"
            aria-hidden="true"
        ></div>
        <div class="absolute inset-0 bg-gradient-to-b from-white/40 via-white/20 to-white pointer-events-none" aria-hidden="true"></div>

        <div class="container relative">
            <div class="text-center max-w-2xl mx-auto">
                <p class="text-2xl md:text-3xl font-bold tracking-tight text-primary">{{ config('seo.site_name') }}</p>
                <h1 class="md:text-5xl/tight text-4xl text-dark tracking-normal font-bold mb-4 mt-3">
                    Frequently Asked Questions
                </h1>
                <p class="text-base md:text-lg font-medium text-muted leading-7 mt-4">
                    Answers on platforms, limits, prompts, backup, and Pro pricing — before and after install.
                </p>
                <div class="flex flex-wrap items-center justify-center gap-3 mt-8">
                    @include('partials.store-badges', ['size' => 'lg'])
                </div>
            </div>
        </div>
    </section>

    @include('sections.faq')

    <section class="py-20">
        <div class="container text-center max-w-xl mx-auto">
            <h2 class="text-3xl font-semibold text-black">Still need help?</h2>
            <p class="text-muted mt-4 mb-8">Contact support or compare plans in detail before you upgrade.</p>
            <div class="flex flex-wrap justify-center gap-3">
                <a href="{{ route('contact') }}" class="py-2.5 px-6 rounded-md text-base text-white bg-primary hover:bg-primaryDark transition-all duration-500 font-medium inline-flex items-center gap-2">
                    Contact Support <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
                <a href="{{ route('pricing') }}" class="py-2.5 px-6 rounded-md text-base text-primary border border-primary hover:bg-primary hover:text-white transition-all duration-500 font-medium inline-flex items-center gap-2">
                    See Pro Pricing <i data-lucide="badge-dollar-sign" class="h-4 w-4"></i>
                </a>
            </div>
        </div>
    </section>

    @include('partials.footer')
@endsection

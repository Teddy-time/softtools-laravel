@extends('layouts.base')

@section('title', 'Reviews: What Users Say')
@section('meta_description', 'Read how developers, writers, researchers, and students use Softtools AI Folders to organize ChatGPT, Claude, and Gemini chats into folders and reuse their prompts.')
@section('breadcrumb', 'Reviews')

@section('content')
    @include('partials.nav-dark')

    <!-- Reviews Hero Start -->
    <section class="relative pt-32 pb-16 md:pt-40 md:pb-20 overflow-hidden bg-gradient-to-b from-slate-100 via-white to-white">
        <div
            class="absolute inset-0 bg-no-repeat bg-cover bg-center opacity-50 pointer-events-none"
            style="background-image: url('/images/home/hero-atmosphere.jpg');"
            aria-hidden="true"
        ></div>
        <div class="absolute inset-0 bg-gradient-to-b from-white/40 via-white/20 to-white pointer-events-none" aria-hidden="true"></div>

        <div class="container relative">
            <div class="max-w-2xl mx-auto text-center">
                <p class="text-2xl md:text-3xl font-bold tracking-tight text-primary">{{ config('seo.site_name') }}</p>
                <h1 class="md:text-5xl/tight text-4xl text-dark tracking-normal font-bold mb-4 mt-3">
                    What users say
                </h1>
                <p class="text-base md:text-lg font-medium text-muted leading-7 mt-4">
                    Built for people who live in AI chats — organize ChatGPT, Claude, and Gemini without leaving the sidebar.
                </p>
                <div class="flex items-center justify-center gap-3 mt-6">
                    <div class="flex text-yellow-400" aria-hidden="true">
                        <i data-lucide="star" class="h-6 w-6 fill-current"></i>
                        <i data-lucide="star" class="h-6 w-6 fill-current"></i>
                        <i data-lucide="star" class="h-6 w-6 fill-current"></i>
                        <i data-lucide="star" class="h-6 w-6 fill-current"></i>
                        <i data-lucide="star" class="h-6 w-6 fill-current"></i>
                    </div>
                    <p class="text-lg font-medium text-dark">4.8/5 average rating</p>
                </div>
                <div class="flex flex-wrap items-center justify-center gap-3 mt-8">
                    @include('partials.store-badges', ['size' => 'lg'])
                </div>
            </div>
        </div>
    </section>
    <!-- Reviews Hero End -->

    @include('sections.testimonials')
    @include('sections.cta-banner')

    @include('partials.footer')
@endsection

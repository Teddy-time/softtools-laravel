@extends('layouts.base')

@section('title', 'Reviews')

@section('content')
    <!-- Navbar Start -->
    @include('partials.nav-dark')
    <!-- Navbar End -->

    <!-- Chrome Web Store Rating -->
    <section class="pt-32 pb-10 bg-gray-50">
        <div class="container text-center max-w-2xl mx-auto">
            <span class="text-sm text-primary uppercase font-semibold tracking-wider">Verified Reviews</span>
            <h1 class="text-4xl md:text-5xl/tight font-semibold text-black mt-4">Loved by thousands of users</h1>
            <div class="flex items-center justify-center gap-4 mt-6">
                <div class="flex text-yellow-400">
                    <i data-lucide="star" class="h-6 w-6 fill-current"></i>
                    <i data-lucide="star" class="h-6 w-6 fill-current"></i>
                    <i data-lucide="star" class="h-6 w-6 fill-current"></i>
                    <i data-lucide="star" class="h-6 w-6 fill-current"></i>
                    <i data-lucide="star" class="h-6 w-6 fill-current"></i>
                </div>
                <p class="text-lg font-medium text-black">4.8/5 from 2,000+ Chrome Web Store reviews</p>
            </div>
            <div class="mt-8">
                <a href="{{ config('extension.chrome_store_url', '#') }}"
                   @if(config('extension.chrome_store_url', '#') !== '#') target="_blank" rel="noopener" @endif
                   class="py-2 px-6 rounded-md text-base text-white bg-primary hover:bg-primaryDark transition-all duration-500 font-medium inline-flex items-center gap-2">
                    <i data-lucide="download-cloud" class="h-4 w-4"></i>
                    Add to Chrome
                </a>
            </div>
        </div>
    </section>

    @include('sections.testimonials')
    @include('sections.clients')
    @include('sections.cta-banner')

    @include('partials.footer')
@endsection

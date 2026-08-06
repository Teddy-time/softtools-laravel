@extends('layouts.base')

@section('title', 'FAQ')

@section('content')
    <!-- Navbar Start -->
    @include('partials.nav-dark')
    <!-- Navbar End -->

    <section class="pt-32 pb-10 bg-gray-50">
        <div class="container text-center max-w-2xl mx-auto">
            <span class="text-sm text-primary uppercase font-semibold tracking-wider">Help Center</span>
            <h1 class="text-4xl md:text-5xl/tight font-semibold text-black mt-4">Frequently Asked Questions</h1>
            <p class="text-base text-muted mt-4">Everything you need to know before installing.</p>
        </div>
    </section>

    @include('sections.faq')

    <!-- Contact CTA -->
    <section class="py-20">
        <div class="container text-center max-w-xl mx-auto">
            <h2 class="text-3xl font-semibold text-black">Still have questions?</h2>
            <p class="text-muted mt-4 mb-8">Our team is here to help you get started.</p>
            <a href="{{ route('pages', 'contact') }}" class="py-2 px-6 rounded-md text-base text-white bg-primary hover:bg-primaryDark transition-all duration-500 font-medium inline-flex items-center gap-2">
                Contact Support <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
        </div>
    </section>

    @include('partials.footer')
@endsection

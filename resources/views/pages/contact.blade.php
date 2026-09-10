@extends('layouts.base')

@section('title', 'Contact')

@section('content')
    <!-- Navbar Start -->
    @include('partials.nav-dark')
    <!-- Navbar End -->

    <section class="pt-32 pb-10 bg-gray-50">
        <div class="container text-center max-w-2xl mx-auto">
            <span class="text-sm text-primary uppercase font-semibold tracking-wider">Get in Touch</span>
            <h1 class="text-4xl md:text-5xl/tight font-semibold text-black mt-4">Contact Support</h1>
            <p class="text-base text-muted mt-4">Have a question about AI Folders? Send us a message and we'll help you out.</p>
        </div>
    </section>

    @include('sections.contact')

    @include('partials.footer')
@endsection

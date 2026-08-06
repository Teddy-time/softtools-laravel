@extends('layouts.base')

@section('title', 'Blog')

@section('content')
    <!-- Navbar Start -->
    @include('partials.nav-dark')
    <!-- Navbar End -->

    <section class="pt-32 pb-10 bg-gray-50">
        <div class="container text-center max-w-2xl mx-auto">
            <span class="text-sm text-primary uppercase font-semibold tracking-wider">News & Updates</span>
            <h1 class="text-4xl md:text-5xl/tight font-semibold text-black mt-4">From the Blog</h1>
            <p class="text-base text-muted mt-4">Tips, product updates, and stories from our team.</p>
        </div>
    </section>

    @include('sections.blog-grid')

    @include('partials.footer')
@endsection

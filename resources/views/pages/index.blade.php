@extends('layouts.base')

@section('title', 'Home')

@section('content')
    <!-- Navbar Start -->
    @include('partials.nav-dark')
    <!-- Navbar End -->

    @include('sections.hero')
    @include('sections.feature-grid')
    @include('sections.how-it-works')
    @include('sections.testimonials')
    @include('sections.clients')
    @include('sections.cta-banner')
    @include('sections.pricing')
    @include('sections.faq')

    @include('partials.footer')
@endsection

@extends('layouts.base')

@section('title', 'Features')

@section('content')
    <!-- Navbar Start -->
    @include('partials.nav-dark')
    <!-- Navbar End -->

    @include('sections.feature-grid')
    @include('sections.feature-detail')
    @include('sections.cta-banner')
    @include('sections.pricing')

    @include('partials.footer')
@endsection

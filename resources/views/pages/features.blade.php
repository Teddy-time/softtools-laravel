@extends('layouts.base')

@section('title', 'Features')

@section('content')
    @include('partials.nav-dark')

    @include('sections.features-hero')
    @include('sections.features-deep-dive')
    @include('sections.free-vs-pro')
    @include('sections.cta-banner')

    @include('partials.footer')
@endsection

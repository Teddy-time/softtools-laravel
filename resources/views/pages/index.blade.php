@extends('layouts.base')

@section('title', 'Organize ChatGPT, Gemini & Claude')

@section('content')
    @include('partials.nav-dark')

    @include('sections.hero')
    @include('sections.platforms')
    @include('sections.feature-grid')
    @include('sections.how-it-works')
    @include('sections.pricing-plans', [
        'checkoutMonthly' => $checkoutMonthly,
        'checkoutYearly' => $checkoutYearly,
        'checkoutLifetime' => $checkoutLifetime,
    ])
    @include('sections.cta-banner')

    @include('partials.footer')
@endsection

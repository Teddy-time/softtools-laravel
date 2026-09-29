@extends('layouts.base')

@section('title', 'Folders for ChatGPT, Claude & Gemini Chats')
@section('meta_description', 'Organize ChatGPT, Claude, and Gemini chats into folders inside the sidebar. Save prompts, search titles, and back up your work. Free for Chrome and Edge.')

@push('structured-data')
    @include('partials.schema.software-application')
@endpush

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
        'gateProCheckout' => $gateProCheckout,
    ])
    @include('sections.cta-banner')

    @include('partials.footer')
@endsection

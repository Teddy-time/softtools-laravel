@extends('layouts.base')

@section('title', 'Pricing')

@section('content')
    @include('partials.nav-dark')

    @include('sections.pricing-hero')
    @include('sections.pricing-plans', [
        'sectionId' => 'plans',
        'checkoutMonthly' => $checkoutMonthly,
        'checkoutYearly' => $checkoutYearly,
        'checkoutLifetime' => $checkoutLifetime,
        'gateProCheckout' => $gateProCheckout,
    ])
    @include('sections.pricing-trust')
    @include('sections.cta-banner')

    @include('partials.footer')
@endsection

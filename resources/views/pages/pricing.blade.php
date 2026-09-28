@extends('layouts.base')

@section('title', 'Pricing')

@section('content')
    @include('partials.nav-dark')

    @include('sections.pricing-plans', [
        'sectionId' => 'plans',
        'sectionClass' => 'pt-32 pb-20 md:pt-40',
        'headingTag' => 'h1',
        'checkoutMonthly' => $checkoutMonthly,
        'checkoutYearly' => $checkoutYearly,
        'checkoutLifetime' => $checkoutLifetime,
        'gateProCheckout' => $gateProCheckout,
    ])
    @include('sections.pricing-trust')
    @include('sections.cta-banner')

    @include('partials.footer')
@endsection

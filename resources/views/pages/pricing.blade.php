@extends('layouts.base')

@section('title', 'Pricing: Free & Pro Plans')
@section('meta_description', 'Softtools AI Folders is free to install. Upgrade to Pro for unlimited folders, chats, and prompts: '.\App\Support\PlanPrices::format('monthly').' a month, '.\App\Support\PlanPrices::format('yearly').' a year, or '.\App\Support\PlanPrices::format('lifetime').' once for lifetime access.')
@section('breadcrumb', 'Pricing')

@push('structured-data')
    @include('partials.schema.software-application')
@endpush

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

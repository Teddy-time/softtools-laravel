@extends('layouts.base')

@section('title', 'Pricing')

@section('content')
    <!-- Navbar Start -->
    @include('partials.nav-dark')
    <!-- Navbar End -->

    @include('sections.pricing')

    <!-- Trust Badges -->
    <section class="py-10 bg-gray-50 border-y border-gray-200">
        <div class="container">
            <div class="grid md:grid-cols-3 gap-6 text-center">
                <div>
                    <i data-lucide="shield-check" class="h-10 w-10 text-primary mx-auto mb-3"></i>
                    <h4 class="text-lg font-semibold text-black">14-Day Money Back</h4>
                    <p class="text-sm text-muted mt-1">Try risk-free. Full refund if you're not happy.</p>
                </div>
                <div>
                    <i data-lucide="lock" class="h-10 w-10 text-primary mx-auto mb-3"></i>
                    <h4 class="text-lg font-semibold text-black">Secure Payments</h4>
                    <p class="text-sm text-muted mt-1">Encrypted checkout via trusted providers.</p>
                </div>
                <div>
                    <i data-lucide="eye-off" class="h-10 w-10 text-primary mx-auto mb-3"></i>
                    <h4 class="text-lg font-semibold text-black">Privacy First</h4>
                    <p class="text-sm text-muted mt-1">Your data stays in your browser.</p>
                </div>
            </div>
        </div>
    </section>

    @include('sections.faq')
    @include('sections.cta-banner')

    @include('partials.footer')
@endsection

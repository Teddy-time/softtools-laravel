@extends('layouts.base')

@section('title', 'Terms & Conditions')
@section('meta_description', 'The terms that govern your use of the Softtools AI Folders browser extension, Pro licenses and subscriptions, and the SoftTools website.')
@section('breadcrumb', 'Terms & Conditions')

@section('content')
    <!-- Navbar Start -->
    @include('partials.nav-dark')
    <!-- Navbar End -->

    <section class="pt-32 pb-20 bg-gray-50">
        <div class="container max-w-3xl mx-auto">
            <div class="text-center mb-12">
                <span class="text-sm text-primary uppercase font-semibold tracking-wider">Legal</span>
                <h1 class="text-4xl md:text-5xl/tight font-semibold text-black mt-4">Terms & Conditions</h1>
                <p class="text-muted mt-4">Last updated: {{ date('F d, Y') }}</p>
            </div>

            <div class="bg-white rounded-xl shadow p-8 md:p-12">
                <h2 class="text-2xl font-semibold text-black mb-4">1. Acceptance of Terms</h2>
                <p class="text-muted mb-6">By installing or using our browser extension, you agree to be bound by these Terms & Conditions and our <a href="{{ route('privacy-policy') }}" class="text-primary hover:underline">Privacy Policy</a>. If you do not agree, please do not use the extension.</p>

                <h2 class="text-2xl font-semibold text-black mb-4">2. License</h2>
                <p class="text-muted mb-6">We grant you a limited, non-exclusive, non-transferable license to use the extension for personal or business purposes according to your selected plan.</p>

                <h2 class="text-2xl font-semibold text-black mb-4">3. Payments & Subscriptions</h2>
                <p class="text-muted mb-6">Paid plans are billed according to the pricing displayed at checkout. Payments are processed by Polar (Polar Software, Inc.) as the merchant of record. Refund eligibility is described in our <a href="{{ route('refund-policy') }}" class="text-primary hover:underline">Refund Policy</a>. You may cancel recurring subscriptions at any time through the Polar customer portal linked in your purchase confirmation email to prevent future renewals.</p>

                <h2 class="text-2xl font-semibold text-black mb-4">4. Prohibited Use</h2>
                <p class="text-muted mb-6">You may not reverse-engineer, distribute, or resell the extension. You may not use the extension for illegal activities.</p>

                <h2 class="text-2xl font-semibold text-black mb-4">5. Limitation of Liability</h2>
                <p class="text-muted mb-6">To the maximum extent permitted by law, we are not liable for indirect, incidental, or consequential damages arising from your use of the extension.</p>

                <h2 class="text-2xl font-semibold text-black mb-4">6. Changes to These Terms</h2>
                <p class="text-muted">We may update these Terms & Conditions from time to time. Continued use of the extension after changes constitutes acceptance of the new terms.</p>
            </div>
        </div>
    </section>

    @include('partials.footer')
@endsection

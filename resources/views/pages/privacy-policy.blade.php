@extends('layouts.base')

@section('title', 'Privacy Policy')

@section('content')
    <!-- Navbar Start -->
    @include('partials.nav-dark')
    <!-- Navbar End -->

    <section class="pt-32 pb-20 bg-gray-50">
        <div class="container max-w-3xl mx-auto">
            <div class="text-center mb-12">
                <span class="text-sm text-primary uppercase font-semibold tracking-wider">Legal</span>
                <h1 class="text-4xl md:text-5xl/tight font-semibold text-black mt-4">Privacy Policy</h1>
                <p class="text-muted mt-4">Last updated: {{ date('F d, Y') }}</p>
            </div>

            <div class="bg-white rounded-xl shadow p-8 md:p-12">
                <h2 class="text-2xl font-semibold text-black mb-4">1. Information We Collect</h2>
                <p class="text-muted mb-6">We only collect the information necessary to provide and improve the extension. Conversation content stays in your browser and is not permanently stored on our servers.</p>

                <h2 class="text-2xl font-semibold text-black mb-4">2. How We Use Your Information</h2>
                <p class="text-muted mb-6">We use your information to deliver features, process payments, and provide customer support. We do not sell your personal data.</p>

                <h2 class="text-2xl font-semibold text-black mb-4">3. Data Security</h2>
                <p class="text-muted mb-6">We implement industry-standard security measures to protect your data during transmission and storage.</p>

                <h2 class="text-2xl font-semibold text-black mb-4">4. Your Rights</h2>
                <p class="text-muted mb-6">You may request access, correction, or deletion of your personal data by contacting us at <a href="mailto:{{ config('contact.email') }}" class="text-primary hover:underline">{{ config('contact.email') }}</a>.</p>

                <h2 class="text-2xl font-semibold text-black mb-4">5. Changes to This Policy</h2>
                <p class="text-muted">We may update this Privacy Policy from time to time. We will notify you of any significant changes.</p>
            </div>
        </div>
    </section>

    @include('partials.footer')
@endsection

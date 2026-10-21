@extends('layouts.base')

@section('title', 'Refund Policy')
@section('meta_description', 'First Softtools AI Folders Pro purchases can be refunded within 14 days, no reason needed. Renewals are not refundable, so cancel before your renewal date.')
@section('breadcrumb', 'Refund Policy')

@section('content')
    @include('partials.nav-dark')

    <section class="relative pt-32 pb-16 md:pt-40 md:pb-20 overflow-hidden bg-gradient-to-b from-slate-100 via-white to-white">
        <div
            class="absolute inset-0 bg-no-repeat bg-cover bg-center opacity-50 pointer-events-none"
            style="background-image: url('/images/home/hero-atmosphere.jpg');"
            aria-hidden="true"
        ></div>
        <div class="absolute inset-0 bg-gradient-to-b from-white/40 via-white/20 to-white pointer-events-none" aria-hidden="true"></div>

        <div class="container relative">
            <div class="text-center max-w-3xl mx-auto">
                <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-semibold bg-primary/10 text-primary uppercase tracking-wider">
                    Legal
                </span>
                <h1 class="md:text-5xl/tight text-4xl text-dark tracking-normal font-bold mb-4 mt-4">
                    Refund Policy
                </h1>
                <p class="text-base md:text-lg font-medium text-muted leading-7 max-w-2xl mx-auto">
                    First Pro purchases can be refunded within 14 days. Renewals are not refundable—cancel before your renewal date. Payments are processed by Polar as merchant of record.
                </p>
                <div class="mt-4 flex items-center justify-center gap-2 text-sm text-gray-500">
                    <i data-lucide="receipt" class="h-4 w-4 text-primary"></i>
                    <span>Effective Date: September 26, 2026</span>
                    <span class="text-gray-300">•</span>
                    <span>Version 1.1</span>
                </div>
            </div>
        </div>
    </section>

    <section class="pb-24 pt-4 bg-gray-50/50">
        <div class="container max-w-4xl mx-auto">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 md:p-10 space-y-10 text-muted leading-7">

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">1.</span> Overview
                    </h2>
                    <p class="mb-3">
                        SoftTools sells <strong class="text-gray-900">Softtools AI Folders</strong> Pro plans (Monthly, Yearly, and Lifetime). Purchases are processed by <strong class="text-gray-900">Polar Software, Inc.</strong> (“Polar”), who is the merchant of record for payment, invoicing, tax, and refunds.
                    </p>
                    <p>
                        This policy explains when refunds are available, how to request one, and what happens to your Pro license after a refund is approved.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">2.</span> Free Plan
                    </h2>
                    <p>
                        The Free plan has no charge. Refunds do not apply to Free use. You can evaluate core features on Free before upgrading to Pro.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">3.</span> 14-Day Money-Back Guarantee
                    </h2>
                    <p class="mb-3">
                        You may request a full refund within <strong class="text-gray-900">14 calendar days</strong> of your <strong class="text-gray-900">initial paid purchase</strong> of Pro Monthly, Pro Yearly, or Lifetime, without needing to provide a reason.
                    </p>
                    <p>
                        An initial purchase means the first payment on a new subscription, or a one-time Lifetime purchase. Renewal payments are not initial purchases and are not covered by this guarantee (see section 4).
                    </p>
                </section>

                <hr class="border-gray-100" />

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">4.</span> Renewal Charges
                    </h2>
                    <p class="mb-3">
                        Monthly and Yearly subscriptions renew automatically. Renewal charges are <strong class="text-gray-900">not refundable</strong> under the 14-day guarantee. To avoid a renewal charge, cancel before your renewal date through the Polar customer portal linked in your purchase confirmation email.
                    </p>
                    <p>
                        Cancellation stops future billing. You keep Pro access until the end of the period you already paid for, unless a refund is approved for that charge under this policy.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">5.</span> Other Refund Grounds
                    </h2>
                    <p class="mb-3">Outside the 14-day window, we consider refunds case by case when:</p>
                    <ul class="list-disc pl-5 space-y-2">
                        <li>Technical issues prevent use of paid features and we cannot resolve them.</li>
                        <li>The service does not match the description at purchase.</li>
                        <li>You were charged twice for the same period, or charged without authorization.</li>
                        <li>You canceled before renewal and were charged anyway.</li>
                        <li>Mandatory consumer protection law in your country of residence requires a refund.</li>
                    </ul>
                </section>

                <hr class="border-gray-100" />

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">6.</span> How to Request a Refund
                    </h2>
                    <ol class="list-decimal pl-5 space-y-2 mb-3">
                        <li>
                            Email <a href="mailto:{{ config('contact.email') }}" class="text-primary font-medium hover:underline">{{ config('contact.email') }}</a>
                            with the email used at checkout and your order or receipt details, <strong class="text-gray-900">and/or</strong>
                        </li>
                        <li>
                            You may also contact Polar support at
                            <a href="mailto:support@polar.sh" class="text-primary font-medium hover:underline">support@polar.sh</a>
                            regarding payment or invoice questions.
                        </li>
                    </ol>
                    <p>
                        We aim to respond within 5 business days. Approved refunds are processed by Polar to your original payment method and typically appear within 5–10 business days, depending on your bank or card issuer.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">7.</span> Pro License After a Refund
                    </h2>
                    <p>
                        When a refund or chargeback is approved, your Softtools AI Folders Pro license for that purchase is revoked and device activations for that license are cleared. You may continue using the Free plan.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">8.</span> Contact
                    </h2>
                    <p class="mb-4">Questions about this policy or a refund request:</p>
                    <div class="p-5 rounded-xl bg-slate-50 border border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <p class="font-semibold text-gray-900">SoftTools Support</p>
                            <p class="text-sm text-muted mt-0.5">Email: <a href="mailto:{{ config('contact.email') }}" class="text-primary font-medium hover:underline">{{ config('contact.email') }}</a></p>
                        </div>
                        <a href="{{ route('contact') }}" class="py-2 px-4 rounded-lg bg-primary text-white text-sm font-medium hover:bg-primaryDark transition-all inline-flex items-center gap-2 self-start sm:self-auto">
                            <span>Contact Support</span>
                            <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </a>
                    </div>
                </section>

                <p class="text-sm text-gray-500 pt-2">
                    Related:
                    <a href="{{ route('terms-and-conditions') }}" class="text-primary hover:underline">Terms &amp; Conditions</a>
                    ·
                    <a href="{{ route('privacy-policy') }}" class="text-primary hover:underline">Privacy Policy</a>
                </p>
            </div>
        </div>
    </section>

    @include('partials.footer')
@endsection

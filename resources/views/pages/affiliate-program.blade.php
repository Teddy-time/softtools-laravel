@extends('layouts.base')

@php
    use SoftTools\Affiliates\Enums\CommissionModel;
    use SoftTools\Affiliates\Support\Links;
    use SoftTools\Affiliates\Support\Money;

    $deal = CommissionModel::summary(
        CommissionModel::from((string) config('affiliates.defaults.model')),
        (int) config('affiliates.defaults.rate_bp'),
        (int) config('affiliates.defaults.recurring_months'),
    );
    $cookieDays = (int) config('affiliates.cookie.days');
    $holdDays = (int) config('affiliates.hold_days');
    $minimumPayout = Money::format((int) config('affiliates.minimum_payout'));
    $applyUrl = Links::apply();
    $loginUrl = Links::login();
@endphp

@section('title', 'Affiliate Program')
@section('meta_description', 'Earn commission by recommending Softtools AI Folders. Apply to the SoftTools affiliate program, share your link and get paid for every customer you refer.')
@section('breadcrumb', 'Affiliate Program')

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
                    Partners
                </span>
                <h1 class="md:text-5xl/tight text-4xl text-dark tracking-normal font-bold mb-4 mt-4">
                    Affiliate Program
                </h1>
                <p class="text-base md:text-lg font-medium text-muted leading-7 max-w-2xl mx-auto">
                    Recommend Softtools AI Folders to your audience and earn <strong class="text-gray-900">{{ $deal }}</strong> on every customer you refer.
                </p>
                <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                    @if ($applyUrl)
                        <a href="{{ $applyUrl }}" class="py-3 px-6 rounded-lg bg-primary text-white font-medium hover:bg-primaryDark transition-all inline-flex items-center gap-2">
                            <span>Apply now</span>
                            <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </a>
                    @endif
                    @if ($loginUrl)
                        <a href="{{ $loginUrl }}" class="py-3 px-6 rounded-lg border border-gray-200 bg-white text-gray-900 font-medium hover:border-primary hover:text-primary transition-all">
                            Affiliate login
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="pb-12 bg-white">
        <div class="container max-w-4xl mx-auto">
            <div class="grid md:grid-cols-3 gap-4">
                <div class="p-6 rounded-2xl border border-gray-100 bg-white shadow-sm">
                    <i data-lucide="user-plus" class="h-6 w-6 text-primary"></i>
                    <h2 class="font-semibold text-gray-900 mt-3 mb-1">1. Apply</h2>
                    <p class="text-sm text-muted leading-6">Tell us where you will share Softtools AI Folders. We review every application by hand.</p>
                </div>
                <div class="p-6 rounded-2xl border border-gray-100 bg-white shadow-sm">
                    <i data-lucide="link" class="h-6 w-6 text-primary"></i>
                    <h2 class="font-semibold text-gray-900 mt-3 mb-1">2. Share your link</h2>
                    <p class="text-sm text-muted leading-6">Visitors who buy within {{ $cookieDays }} days of clicking your link are credited to you.</p>
                </div>
                <div class="p-6 rounded-2xl border border-gray-100 bg-white shadow-sm">
                    <i data-lucide="wallet" class="h-6 w-6 text-primary"></i>
                    <h2 class="font-semibold text-gray-900 mt-3 mb-1">3. Get paid</h2>
                    <p class="text-sm text-muted leading-6">Track clicks, sales and earnings in your dashboard. We pay by PayPal, Wise or bank transfer.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="terms" class="pb-24 pt-4 bg-gray-50/50">
        <div class="container max-w-4xl mx-auto">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 md:p-10 space-y-10 text-muted leading-7">

                <div>
                    <h2 class="text-3xl font-bold text-gray-900">Affiliate Terms</h2>
                    <p class="text-sm text-gray-500 mt-2">Effective Date: October 7, 2026 • Version 1.0</p>
                </div>

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">1.</span> Joining the Program
                    </h2>
                    <p class="mb-3">
                        These terms apply between you and SoftTools when you take part in the Softtools AI Folders affiliate program. By applying, you agree to them, to our <a href="{{ route('terms-and-conditions') }}" class="text-primary font-medium hover:underline">Terms &amp; Conditions</a> and to our <a href="{{ route('privacy-policy') }}" class="text-primary font-medium hover:underline">Privacy Policy</a>.
                    </p>
                    <p>
                        We review each application and may accept or decline it at our discretion. You must be at least 18 years old and give accurate information about yourself and how you will promote Softtools AI Folders.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">2.</span> Commission
                    </h2>
                    <p class="mb-3">
                        Our standard commission is <strong class="text-gray-900">{{ $deal }}</strong> of each referred customer's payments. We may agree a different rate or duration with you; the deal that applies to you is shown in your affiliate dashboard. The deal in place when a customer first pays applies to that customer for as long as they earn you commission.
                    </p>
                    <p>
                        Commission is calculated on the amount the customer actually pays, excluding taxes. Free plans, discounts we do not receive and payments we never collect do not earn commission.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">3.</span> Tracking
                    </h2>
                    <p class="mb-3">
                        When someone clicks your referral link, we store your referral code in a first-party cookie for <strong class="text-gray-900">{{ $cookieDays }} days</strong>. If they buy within that time on the same browser, the sale is credited to you. If they click another affiliate's link afterwards, the most recent link wins.
                    </p>
                    <p>
                        We cannot credit sales when cookies are blocked or cleared, or when the purchase is made on another device. Our tracking records are final.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">4.</span> Refunds and the Holding Period
                    </h2>
                    <p class="mb-3">
                        New commissions stay <strong class="text-gray-900">pending for {{ $holdDays }} days</strong>, which covers our refund window. If the customer is refunded or files a chargeback, the commission is cancelled, or reduced in line with a partial refund.
                    </p>
                    <p>
                        If a refund happens after the commission was paid to you, the amount is deducted from your future commissions.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">5.</span> Payouts
                    </h2>
                    <ul class="list-disc pl-5 space-y-2">
                        <li>We pay owed commissions once your balance reaches <strong class="text-gray-900">{{ $minimumPayout }}</strong>. Smaller balances carry over.</li>
                        <li>Payouts are sent by PayPal, Wise or bank transfer to the details in your dashboard. Please keep them up to date; we are not responsible for payments sent to details you gave us.</li>
                        <li>Any fees charged by your payment provider are your responsibility.</li>
                        <li>You are responsible for any taxes on your commission income.</li>
                    </ul>
                </section>

                <hr class="border-gray-100" />

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">6.</span> What Is Not Allowed
                    </h2>
                    <p class="mb-3">The following are not allowed, and commissions earned this way are not paid:</p>
                    <ul class="list-disc pl-5 space-y-2">
                        <li><strong class="text-gray-900">Self-referrals:</strong> buying through your own link, or for yourself, your household or your business.</li>
                        <li><strong class="text-gray-900">Brand bidding:</strong> bidding on "Softtools AI Folders", "AI Folders", "SoftTools" or similar terms and misspellings in search or social ads, or using them in domain names or ad account names.</li>
                        <li>Spam, including unsolicited email, messages or comments.</li>
                        <li>Misleading claims about Softtools AI Folders, its features, pricing or discounts, or posting coupon codes we did not give you.</li>
                        <li>Cookie stuffing, forced clicks, pop-ups, hidden links or paying people to click.</li>
                        <li>Promoting Softtools AI Folders alongside illegal, hateful or adult content.</li>
                    </ul>
                </section>

                <hr class="border-gray-100" />

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">7.</span> Disclosure
                    </h2>
                    <p>
                        You must clearly tell your audience that you may earn a commission from your links, as required by consumer protection rules such as the FTC Endorsement Guides. You are an independent partner, not an employee or agent of SoftTools, and you may not make commitments on our behalf.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">8.</span> Suspension and Termination
                    </h2>
                    <p>
                        You may leave the program at any time by contacting us. We may suspend or close your affiliate account if you break these terms. Commissions you earned legitimately before your account was closed are still paid once they reach the minimum payout; commissions from activity that breaks these terms are forfeited.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">9.</span> Changes to These Terms
                    </h2>
                    <p>
                        We may update these terms, including standard commission rates, from time to time. We will update the effective date above and email active affiliates about material changes. Continuing to take part after a change means you accept the updated terms.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">10.</span> Contact
                    </h2>
                    <p>
                        Questions about the affiliate program: <a href="mailto:{{ config('contact.email') }}" class="text-primary font-medium hover:underline">{{ config('contact.email') }}</a>
                    </p>
                </section>
            </div>
        </div>
    </section>

    @include('partials.footer')
@endsection

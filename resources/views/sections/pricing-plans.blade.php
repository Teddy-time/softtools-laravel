@php
    $sectionId = $sectionId ?? 'pricing';
    $sectionClass = $sectionClass ?? 'py-20';
    $headingTag = $headingTag ?? 'h2';
    $chromeStoreUrl = config('extension.chrome_store_url', '#');
    $underVerification = config('extension.under_verification', false);
    $gateProCheckout = $gateProCheckout ?? ($underVerification);

    $checkoutMonthly = $checkoutMonthly ?? null;
    $checkoutYearly = $checkoutYearly ?? null;
    $checkoutLifetime = $checkoutLifetime ?? null;

    $planPrice = fn (string $plan) => \App\Support\PlanPrices::format($plan);
    $yearlySavings = \App\Support\PlanPrices::yearlySavingsPercent();
    $monthlyForAYear = \App\Support\PlanPrices::money(\App\Support\PlanPrices::monthlyForAYear());

    $proFeatures = [
        'Everything in Free',
        'Unlimited folders & sub-folders',
        'Unlimited chats in folders',
        'Unlimited prompts',
        'Priority access to future platforms',
    ];

    $btnOutline = 'py-2.5 px-4 inline-flex rounded-md text-sm items-center justify-center border-2 border-primary text-primary bg-white hover:bg-primary hover:text-white transition-all duration-500 font-semibold w-full';
    $btnSolid = 'py-2.5 px-4 inline-flex rounded-md text-sm items-center justify-center border-2 border-primary text-white bg-primary hover:bg-primaryDark hover:border-primaryDark transition-all duration-500 font-semibold w-full';
@endphp

<!-- Pricing Plans Start -->
<section id="{{ $sectionId }}" class="{{ $sectionClass }}">
    <div class="container">
        <div class="max-w-2xl mx-auto text-center">
            <span class="text-sm text-primary uppercase font-semibold tracking-wider">Pricing</span>
            <{{ $headingTag }} class="text-3xl md:text-4xl/tight font-semibold text-black mt-4">
                Free forever. Pro when you outgrow three folders.
            </{{ $headingTag }}>
            <p class="text-base font-medium mt-4 text-muted">
                Same Pro features on every paid plan — monthly, yearly (Save {{ $yearlySavings }}%), or pay once for lifetime.
            </p>
        </div>

        <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-6 mt-14 max-w-6xl mx-auto">
            {{-- Free --}}
            <div class="flex flex-col rounded-2xl border border-slate-200 bg-white shadow-lg overflow-hidden">
                <div class="px-6 pt-8 pb-5">
                    <h3 class="text-xl font-semibold text-black">Free</h3>
                    <p class="text-muted text-sm mt-1">Prove the workflow</p>
                    <div class="mt-5 flex items-baseline gap-1">
                        <span class="text-4xl font-bold text-black">$0</span>
                    </div>
                </div>
                <div class="px-6 pb-6 flex-1">
                    <ul class="space-y-2.5">
                        <li class="flex items-start gap-2">
                            <i data-lucide="check" class="h-4 w-4 text-primary shrink-0 mt-0.5"></i>
                            <span class="text-sm font-medium text-black">ChatGPT, Claude &amp; Gemini</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i data-lucide="check" class="h-4 w-4 text-primary shrink-0 mt-0.5"></i>
                            <span class="text-sm font-medium text-black">Up to 3 folders, 1 sub-folder</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i data-lucide="check" class="h-4 w-4 text-primary shrink-0 mt-0.5"></i>
                            <span class="text-sm font-medium text-black">Up to 25 chats assigned across all folders</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i data-lucide="check" class="h-4 w-4 text-primary shrink-0 mt-0.5"></i>
                            <span class="text-sm font-medium text-black">5 saved prompts (harvest &amp; reuse)</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i data-lucide="check" class="h-4 w-4 text-primary shrink-0 mt-0.5"></i>
                            <span class="text-sm font-medium text-black">Title search</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i data-lucide="check" class="h-4 w-4 text-primary shrink-0 mt-0.5"></i>
                            <span class="text-sm font-medium text-black">Backup between computers (same AI)</span>
                        </li>
                    </ul>
                </div>
                <div class="px-6 pb-8">
                    @if ($underVerification)
                        <button type="button"
                                class="{{ $btnOutline }}"
                                data-verification-modal-open>
                            Add to Chrome — Free
                        </button>
                    @else
                        <a href="{{ $chromeStoreUrl }}"
                           @if($chromeStoreUrl !== '#') target="_blank" rel="noopener" @endif
                           class="{{ $btnOutline }}">
                            Add to Chrome — Free
                        </a>
                    @endif
                </div>
            </div>

            {{-- Pro Monthly --}}
            <div class="flex flex-col rounded-2xl border-2 border-primary bg-white shadow-xl overflow-hidden relative">
                <div class="absolute top-0 right-0 z-10 bg-primary text-white text-xs font-semibold px-3 py-1 rounded-bl-lg">Most popular</div>
                <div class="px-6 pt-8 pb-5">
                    <h3 class="text-xl font-semibold text-black">Pro Monthly</h3>
                    <p class="text-muted text-sm mt-1">Flexible, cancel anytime</p>
                    <div class="mt-5 flex items-baseline gap-1">
                        <span class="text-4xl font-bold text-black">{{ $planPrice('monthly') }}</span>
                        <span class="text-sm font-medium text-muted">/ month</span>
                    </div>
                </div>
                <div class="px-6 pb-6 flex-1">
                    <ul class="space-y-2.5">
                        @foreach ($proFeatures as $feature)
                            <li class="flex items-start gap-2">
                                <i data-lucide="check" class="h-4 w-4 text-primary shrink-0 mt-0.5"></i>
                                <span class="text-sm font-medium text-black">{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="px-6 pb-8">
                    @if ($gateProCheckout)
                        <button type="button"
                                class="{{ $btnSolid }}"
                                data-verification-modal-open>
                            Get Pro — {{ $planPrice('monthly') }}/mo
                        </button>
                    @else
                        @include('payments.checkout-button', [
                            'checkout' => $checkoutMonthly,
                            'label' => 'Get Pro — '.$planPrice('monthly').'/mo',
                            'class' => $btnSolid,
                        ])
                    @endif
                </div>
            </div>

            {{-- Pro Yearly --}}
            <div class="flex flex-col rounded-2xl border border-slate-200 bg-white shadow-lg overflow-hidden relative">
                <div class="absolute top-0 right-0 z-10 bg-primary text-white text-xs font-semibold px-3 py-1 rounded-bl-lg">Save {{ $yearlySavings }}%</div>
                <div class="px-6 pt-8 pb-5">
                    <h3 class="text-xl font-semibold text-black">Pro Yearly</h3>
                    <p class="text-muted text-sm mt-1">Same Pro features, billed once a year</p>
                    <div class="mt-5 flex items-baseline gap-2 flex-wrap">
                        <span class="text-4xl font-bold text-black">{{ $planPrice('yearly') }}</span>
                        <span class="text-sm font-medium text-muted">/ year</span>
                    </div>
                    <p class="text-xs text-muted mt-2">
                        <span class="line-through">{{ $monthlyForAYear }}</span>
                        <span class="ml-1">Save {{ $yearlySavings }}% vs paying monthly</span>
                    </p>
                </div>
                <div class="px-6 pb-6 flex-1">
                    <ul class="space-y-2.5">
                        @foreach ($proFeatures as $feature)
                            <li class="flex items-start gap-2">
                                <i data-lucide="check" class="h-4 w-4 text-primary shrink-0 mt-0.5"></i>
                                <span class="text-sm font-medium text-black">{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="px-6 pb-8">
                    @if ($gateProCheckout)
                        <button type="button"
                                class="{{ $btnSolid }}"
                                data-verification-modal-open>
                            Get Pro — {{ $planPrice('yearly') }}/yr
                        </button>
                    @else
                        @include('payments.checkout-button', [
                            'checkout' => $checkoutYearly,
                            'label' => 'Get Pro — '.$planPrice('yearly').'/yr',
                            'class' => $btnSolid,
                        ])
                    @endif
                </div>
            </div>

            {{-- Lifetime --}}
            <div class="flex flex-col rounded-2xl border border-slate-200 bg-white shadow-lg overflow-hidden relative">
                <div class="absolute top-0 right-0 z-10 bg-black text-white text-xs font-semibold px-3 py-1 rounded-bl-lg" style="background-color:#191A15;color:#fff;">Best value</div>
                <div class="px-6 pt-8 pb-5">
                    <h3 class="text-xl font-semibold text-black">Lifetime</h3>
                    <p class="text-muted text-sm mt-1">Same Pro features — pay once</p>
                    <div class="mt-5 flex items-baseline gap-1">
                        <span class="text-4xl font-bold text-black">{{ $planPrice('lifetime') }}</span>
                        <span class="text-sm font-medium text-muted">one-time</span>
                    </div>
                    <p class="text-xs text-muted mt-2">One-off payment. No renewals.</p>
                </div>
                <div class="px-6 pb-6 flex-1">
                    <ul class="space-y-2.5">
                        @foreach ($proFeatures as $feature)
                            <li class="flex items-start gap-2">
                                <i data-lucide="check" class="h-4 w-4 text-primary shrink-0 mt-0.5"></i>
                                <span class="text-sm font-medium text-black">{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="px-6 pb-8">
                    @if ($gateProCheckout)
                        <button type="button"
                                class="{{ $btnSolid }}"
                                data-verification-modal-open>
                            Get Lifetime — {{ $planPrice('lifetime') }}
                        </button>
                    @else
                        @include('payments.checkout-button', [
                            'checkout' => $checkoutLifetime,
                            'label' => 'Get Lifetime — '.$planPrice('lifetime'),
                            'class' => $btnSolid,
                        ])
                    @endif
                </div>
            </div>
        </div>

        <p class="text-center text-sm text-muted mt-10">
            Want a feature-by-feature breakdown?
            <a href="{{ route('features') }}#compare" class="text-primary font-medium hover:underline underline-offset-4">Compare Free vs Pro</a>
        </p>
    </div>
</section>
<!-- Pricing Plans End -->

@extends('layouts.base')

@section('title', 'Purchase Complete')
@section('robots', 'noindex,nofollow')

@section('content')
    @include('partials.nav-dark')

    <section class="relative pt-32 pb-20 md:pt-40 md:pb-28 overflow-hidden bg-gradient-to-b from-slate-100 via-white to-white">
        <div
            class="absolute inset-0 bg-no-repeat bg-cover bg-center opacity-70 pointer-events-none"
            style="background-image: url('/images/home/hero-atmosphere.jpg');"
            aria-hidden="true"
        ></div>
        <div class="absolute inset-0 bg-gradient-to-b from-white/30 via-white/15 to-white pointer-events-none" aria-hidden="true"></div>

        <div class="container relative">
            <div class="max-w-2xl mx-auto text-center">
                <span class="text-sm text-primary uppercase font-semibold tracking-wider">You're Pro</span>
                <h1 class="text-4xl md:text-6xl/tight font-bold text-black mt-6">Thanks for upgrading</h1>
                <p class="text-lg text-muted mt-5">
                    Your payment went through. We’ve emailed your license key. To unlock Pro (up to 4 devices), open Softtools AI Folders on ChatGPT, Claude, or Gemini, click Activate at the top of the folder panel, and paste your key under “Already purchased?”.
                </p>

                @php
                    $copyButtonClass = 'shrink-0 inline-flex items-center gap-1.5 rounded-md border border-slate-300 bg-white px-3 py-1.5 text-sm font-semibold text-black hover:border-primary hover:text-primary transition-colors duration-300';
                @endphp

                <div id="license-panel" class="mt-8 rounded-lg border border-slate-200 bg-white/90 px-6 py-5 text-left shadow-sm">
                    <p class="text-sm font-semibold text-black">Your license key</p>
                    @if ($licenseKey)
                        <div id="license-key-row" class="mt-3 flex items-center gap-3">
                            <p id="license-key" class="flex-1 min-w-0 font-mono text-lg tracking-wide text-black break-all">{{ $licenseKey }}</p>
                            <button type="button" id="license-copy" class="{{ $copyButtonClass }}">
                                <i data-lucide="copy" class="h-4 w-4"></i>
                                <span data-copy-label aria-live="polite">Copy key</span>
                            </button>
                        </div>
                        <p id="license-hint" class="mt-2 text-sm text-muted">The same key was sent to your checkout email. Not in your inbox? Check your spam or junk folder.</p>
                    @elseif ($transactionId)
                        <div id="license-key-row" class="mt-3 flex items-center gap-3 hidden">
                            <p id="license-key" class="flex-1 min-w-0 font-mono text-lg tracking-wide text-black break-all"></p>
                            <button type="button" id="license-copy" class="{{ $copyButtonClass }}">
                                <i data-lucide="copy" class="h-4 w-4"></i>
                                <span data-copy-label aria-live="polite">Copy key</span>
                            </button>
                        </div>
                        <p id="license-pending" class="mt-3 text-sm text-muted">Preparing your key… this usually takes a few seconds.</p>
                        <p id="license-hint" class="mt-2 text-sm text-muted hidden">The same key was sent to your checkout email. Not in your inbox? Check your spam or junk folder.</p>
                        <p id="license-fallback" class="mt-3 text-sm text-muted hidden">
                            Check your email for the license key, including your spam or junk folder. If it hasn’t arrived in a few minutes, contact support with your purchase email.
                        </p>
                    @else
                        <p class="mt-3 text-sm text-muted">
                            Check your email for the license key, including your spam or junk folder. If it hasn’t arrived in a few minutes, contact support with your purchase email.
                        </p>
                    @endif
                </div>

                <div class="flex flex-wrap items-center justify-center gap-4 mt-9">
                    <a href="{{ route('download') }}"
                       class="py-2.5 px-6 inline-flex rounded-md text-sm items-center justify-center border-2 border-primary text-white bg-primary hover:bg-primaryDark hover:border-primaryDark transition-all duration-500 font-semibold">
                        Get the extension
                    </a>
                    <a href="{{ route('home') }}"
                       class="py-2.5 px-6 inline-flex rounded-md text-sm items-center justify-center border-2 border-primary text-primary bg-white hover:bg-primary hover:text-white transition-all duration-500 font-semibold">
                        Back to home
                    </a>
                </div>
            </div>
        </div>
    </section>

    @include('partials.footer')
@endsection

@if ($transactionId)
@push('head')
<!-- Purchase conversion (transaction id doubles as the ad-platform dedup event id) -->
<script>
(() => {
    const planPrices = @json(config('payments.plan_prices', []));
    let tracked = false;

    window.trackPurchase = (plan) => {
        if (tracked) return;
        tracked = true;

        const value = Number(planPrices[plan] ?? 1.0);

        @if (config('services.google_ads.id') && config('services.google_ads.purchase_label'))
        if (typeof gtag === 'function') {
            gtag('event', 'conversion', {
                'send_to': @json(config('services.google_ads.id').'/'.config('services.google_ads.purchase_label')),
                'value': value,
                'currency': @json(config('seo.currency')),
                'transaction_id': @json($transactionId),
            });
        }
        @endif

        window.SoftTrack?.track('purchase', {
            eventId: @json($transactionId),
            value: value,
            currency: @json(config('seo.currency')),
            itemCount: 1,
        });
    };

    @if ($licenseKey)
    window.trackPurchase(@json($plan));
    @endif
})();
</script>
@endpush
@endif

@if ($licenseKey || $transactionId)
@push('scripts')
<script>
(() => {
    const keyEl = document.getElementById('license-key');
    const copyBtn = document.getElementById('license-copy');
    const labelEl = copyBtn?.querySelector('[data-copy-label]');
    if (!keyEl || !copyBtn || !labelEl) return;

    const defaultLabel = labelEl.textContent;
    let resetTimer = null;

    function fallbackCopy(text) {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.setAttribute('readonly', '');
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();
        try {
            return document.execCommand('copy');
        } finally {
            textarea.remove();
        }
    }

    copyBtn.addEventListener('click', async () => {
        const key = keyEl.textContent.trim();
        if (!key) return;

        let copied = false;
        if (navigator.clipboard && window.isSecureContext) {
            try {
                await navigator.clipboard.writeText(key);
                copied = true;
            } catch (e) {}
        }
        if (!copied) {
            copied = fallbackCopy(key);
        }
        if (!copied) return;

        labelEl.textContent = 'Copied';
        clearTimeout(resetTimer);
        resetTimer = setTimeout(() => {
            labelEl.textContent = defaultLabel;
        }, 2000);
    });
})();
</script>
@endpush
@endif

@if (! $licenseKey && $transactionId)
@push('scripts')
<script>
(() => {
    const transactionId = @json($transactionId);
    const provider = @json($provider ?? config('payments.default', 'polar'));
    const keyEl = document.getElementById('license-key');
    const keyRowEl = document.getElementById('license-key-row');
    const pendingEl = document.getElementById('license-pending');
    const hintEl = document.getElementById('license-hint');
    const fallbackEl = document.getElementById('license-fallback');
    let attempts = 0;
    const maxAttempts = 15;

    async function poll() {
        attempts += 1;
        try {
            const params = new URLSearchParams({
                transaction_id: transactionId,
                provider: provider,
            });
            const res = await fetch(`/api/v1/license/checkout?${params}`, {
                headers: { 'Accept': 'application/json' },
            });
            const data = await res.json();
            if (data.ok && data.license?.key) {
                keyEl.textContent = data.license.key;
                keyRowEl.classList.remove('hidden');
                pendingEl?.classList.add('hidden');
                hintEl?.classList.remove('hidden');
                window.trackPurchase?.(data.license.plan);
                return;
            }
        } catch (e) {}

        if (attempts >= maxAttempts) {
            pendingEl?.classList.add('hidden');
            fallbackEl?.classList.remove('hidden');
            window.trackPurchase?.(null);
            return;
        }

        setTimeout(poll, 2000);
    }

    poll();
})();
</script>
@endpush
@endif

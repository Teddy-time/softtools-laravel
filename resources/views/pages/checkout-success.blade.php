@extends('layouts.base')

@section('title', 'Purchase Complete')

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
                    Your payment went through. We’ve emailed your license key — paste it into the AI Folders extension Settings to unlock Pro (up to 4 devices).
                </p>

                <div id="license-panel" class="mt-8 rounded-lg border border-slate-200 bg-white/90 px-6 py-5 text-left shadow-sm">
                    <p class="text-sm font-semibold text-black">Your license key</p>
                    @if ($licenseKey)
                        <p id="license-key" class="mt-3 font-mono text-lg tracking-wide text-black break-all">{{ $licenseKey }}</p>
                        <p id="license-hint" class="mt-2 text-sm text-muted">The same key was sent to your checkout email. Not in your inbox? Check your spam or junk folder.</p>
                    @elseif ($transactionId)
                        <p id="license-key" class="mt-3 font-mono text-lg tracking-wide text-black break-all hidden"></p>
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

@if (! $licenseKey && $transactionId)
@push('scripts')
<script>
(() => {
    const transactionId = @json($transactionId);
    const provider = @json($provider ?? config('payments.default', 'polar'));
    const keyEl = document.getElementById('license-key');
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
                keyEl.classList.remove('hidden');
                pendingEl?.classList.add('hidden');
                hintEl?.classList.remove('hidden');
                return;
            }
        } catch (e) {}

        if (attempts >= maxAttempts) {
            pendingEl?.classList.add('hidden');
            fallbackEl?.classList.remove('hidden');
            return;
        }

        setTimeout(poll, 2000);
    }

    poll();
})();
</script>
@endpush
@endif

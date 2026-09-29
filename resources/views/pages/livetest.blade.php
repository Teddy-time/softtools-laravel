@extends('layouts.base')

@section('title', 'Live payment test')
@section('robots', 'noindex,nofollow')

@section('content')
    <section class="min-h-screen flex items-center justify-center bg-slate-50 px-4">
        <div class="max-w-md w-full rounded-xl border border-slate-200 bg-white p-8 shadow-sm text-center">
            <h1 class="text-2xl font-bold text-black">Live payment test</h1>
            <p class="mt-3 text-sm text-slate-600">
                Unlisted page for smoke-testing Polar checkout. Use a cheap sandbox test product — cancel any subscription in the Polar customer portal immediately after testing.
            </p>

            <div class="mt-8">
                @include('payments.checkout-button', [
                    'checkout' => $checkout,
                    'label' => 'test checkout',
                    'class' => 'inline-flex w-full items-center justify-center rounded-lg bg-black px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800',
                ])
                @unless ($checkout?->isReady())
                    <p class="mt-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                        Not configured. Set <code class="font-mono">POLAR_PRODUCT_PRO_TEST</code> to a Polar product ID, then clear config cache.
                    </p>
                @endunless
            </div>
        </div>
    </section>
@endsection

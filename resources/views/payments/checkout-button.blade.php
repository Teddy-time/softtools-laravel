@php
    /** @var \App\Payments\CheckoutViewModel|null $checkout */
    $label = $label ?? 'Checkout';
    $class = $class ?? '';
@endphp

@if ($checkout?->isReady() && $checkout->provider === 'paddle')
    <x-paddle-button :checkout="$checkout->payload" class="{{ $class }}">
        {{ $label }}
    </x-paddle-button>
@elseif ($checkout?->isReady() && $checkout->provider === 'polar')
    <a href="{{ route('polar.checkout', ['plan' => $checkout->plan]) }}" class="{{ $class }}">
        {{ $label }}
    </a>
@elseif ($checkout?->isReady())
    {{-- Add a branch here when registering another payment provider. --}}
    <span class="{{ $class }} opacity-50 cursor-not-allowed" aria-disabled="true">
        {{ $label }}
    </span>
@else
    <span class="{{ $class }} opacity-50 cursor-not-allowed" aria-disabled="true">
        {{ $label }}
    </span>
@endif

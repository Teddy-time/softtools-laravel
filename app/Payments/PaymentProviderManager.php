<?php

namespace App\Payments;

use App\Payments\Contracts\PaymentProvider;
use InvalidArgumentException;
use RuntimeException;

class PaymentProviderManager
{
    /**
     * @param  array<string, PaymentProvider>  $providers
     */
    public function __construct(
        protected array $providers = [],
    ) {}

    public function register(PaymentProvider $provider): void
    {
        $this->providers[$provider->name()] = $provider;
    }

    /**
     * @return list<string>
     */
    public function enabledNames(): array
    {
        return array_values(array_filter(
            config('payments.providers', ['paddle']),
            fn (string $name) => $this->get($name)?->isEnabled() ?? false,
        ));
    }

    public function isEnabled(string $name): bool
    {
        return in_array(strtolower($name), $this->enabledNames(), true);
    }

    public function get(string $name): ?PaymentProvider
    {
        return $this->providers[strtolower($name)] ?? null;
    }

    public function default(): PaymentProvider
    {
        $name = strtolower((string) config('payments.default', 'paddle'));

        $provider = $this->get($name);

        if (! $provider || ! $provider->isEnabled()) {
            throw new RuntimeException(
                "Default payment provider [{$name}] is not enabled. Check PAYMENT_PROVIDERS and PAYMENT_DEFAULT."
            );
        }

        return $provider;
    }

    /**
     * @return list<PaymentProvider>
     */
    public function enabled(): array
    {
        return array_values(array_filter(
            $this->providers,
            fn (PaymentProvider $provider) => $provider->isEnabled(),
        ));
    }

    public function require(string $name): PaymentProvider
    {
        $provider = $this->get($name);

        if (! $provider) {
            throw new InvalidArgumentException("Unknown payment provider [{$name}].");
        }

        return $provider;
    }
}

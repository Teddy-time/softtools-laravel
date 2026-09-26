<?php

namespace App\Payments\Providers\Polar;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Thin Polar REST client. Uses Laravel HTTP against sandbox-api / api.polar.sh
 * (avoids the abandoned Speakeasy polar-sh/sdk Composer package).
 */
class PolarApiClient
{
    public function baseUrl(): string
    {
        return $this->isSandbox()
            ? 'https://sandbox-api.polar.sh'
            : 'https://api.polar.sh';
    }

    public function isSandbox(): bool
    {
        return config('payments.polar.server') === 'sandbox';
    }

    /**
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>
     */
    public function createCheckout(array $body): array
    {
        $response = $this->http()->post('/v1/checkouts/', $body);

        if (! $response->successful()) {
            throw new RuntimeException(
                'Polar checkout create failed: '.$response->status().' '.$response->body()
            );
        }

        /** @var array<string, mixed> $json */
        $json = $response->json();

        return $json;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getCheckout(string $checkoutId): ?array
    {
        $response = $this->http()->get('/v1/checkouts/'.$checkoutId);

        if ($response->status() === 404) {
            return null;
        }

        if (! $response->successful()) {
            throw new RuntimeException(
                'Polar checkout get failed: '.$response->status().' '.$response->body()
            );
        }

        /** @var array<string, mixed> $json */
        $json = $response->json();

        return $json;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getOrder(string $orderId): ?array
    {
        $response = $this->http()->get('/v1/orders/'.$orderId);

        if ($response->status() === 404) {
            return null;
        }

        if (! $response->successful()) {
            throw new RuntimeException(
                'Polar order get failed: '.$response->status().' '.$response->body()
            );
        }

        /** @var array<string, mixed> $json */
        $json = $response->json();

        return $json;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getCustomer(string $customerId): ?array
    {
        $response = $this->http()->get('/v1/customers/'.$customerId);

        if ($response->status() === 404) {
            return null;
        }

        if (! $response->successful()) {
            throw new RuntimeException(
                'Polar customer get failed: '.$response->status().' '.$response->body()
            );
        }

        /** @var array<string, mixed> $json */
        $json = $response->json();

        return $json;
    }

    protected function http(): PendingRequest
    {
        $token = (string) config('payments.polar.access_token');

        if ($token === '') {
            throw new RuntimeException('POLAR_ACCESS_TOKEN is not configured.');
        }

        return Http::baseUrl($this->baseUrl())
            ->withToken($token)
            ->acceptJson()
            ->asJson()
            ->timeout(20);
    }
}

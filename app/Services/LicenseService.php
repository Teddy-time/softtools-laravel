<?php

namespace App\Services;

use App\Mail\LicenseKeyMail;
use App\Models\License;
use App\Models\LicenseActivation;
use App\Models\User;
use App\Payments\DTOs\PaymentFulfilled;
use App\Payments\DTOs\PaymentRevoked;
use App\Payments\PaymentProviderManager;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class LicenseService
{
    public function __construct(
        protected PaymentProviderManager $providers,
    ) {}

    public function fulfill(PaymentFulfilled $event): ?License
    {
        return $this->ensureActiveLicense(
            provider: $event->provider,
            user: $event->user,
            plan: $event->plan,
            subscriptionId: $event->subscriptionId,
            transactionId: $event->transactionId,
            expiresAt: $event->expiresAt,
        );
    }

    public function revoke(PaymentRevoked $event): void
    {
        $license = null;

        if ($event->subscriptionId) {
            $license = License::query()
                ->where('provider', $event->provider)
                ->where('provider_subscription_id', $event->subscriptionId)
                ->where('status', License::STATUS_ACTIVE)
                ->first();
        }

        if (! $license && $event->transactionId) {
            $license = License::query()
                ->where('provider', $event->provider)
                ->where('provider_transaction_id', $event->transactionId)
                ->where('status', License::STATUS_ACTIVE)
                ->first();
        }

        if (! $license) {
            return;
        }

        $license->update(['status' => License::STATUS_REVOKED]);
        $license->activations()->delete();
    }

    public function attachTransactionId(string $provider, string $subscriptionId, string $transactionId): void
    {
        $license = License::query()
            ->where('provider', $provider)
            ->where('provider_subscription_id', $subscriptionId)
            ->where('status', License::STATUS_ACTIVE)
            ->first();

        if ($license && ! $license->provider_transaction_id) {
            $license->update(['provider_transaction_id' => $transactionId]);
        }
    }

    public function ensureActiveLicense(
        string $provider,
        User $user,
        string $plan,
        ?string $subscriptionId,
        ?string $transactionId,
        ?Carbon $expiresAt,
    ): License {
        $license = DB::transaction(function () use ($provider, $user, $plan, $subscriptionId, $transactionId, $expiresAt) {
            $license = null;

            if ($subscriptionId) {
                $license = License::query()
                    ->where('provider', $provider)
                    ->where('provider_subscription_id', $subscriptionId)
                    ->lockForUpdate()
                    ->first();
            }

            if (! $license && $transactionId) {
                $license = License::query()
                    ->where('provider', $provider)
                    ->where('provider_transaction_id', $transactionId)
                    ->lockForUpdate()
                    ->first();
            }

            if (! $license) {
                $license = License::query()
                    ->where('user_id', $user->id)
                    ->where('status', License::STATUS_ACTIVE)
                    ->lockForUpdate()
                    ->first();
            }

            if ($license) {
                $license->fill([
                    'status' => License::STATUS_ACTIVE,
                    'plan' => $plan,
                    'provider' => $provider,
                    'provider_subscription_id' => $subscriptionId ?? $license->provider_subscription_id,
                    'provider_transaction_id' => $transactionId ?? $license->provider_transaction_id,
                    'expires_at' => $plan === License::PLAN_LIFETIME ? null : $expiresAt,
                    'max_activations' => $license->max_activations ?: (int) config('extension.license_max_activations', 4),
                ]);
                $license->save();
            } else {
                $license = License::query()->create([
                    'user_id' => $user->id,
                    'key' => $this->generateKey(),
                    'status' => License::STATUS_ACTIVE,
                    'plan' => $plan,
                    'provider' => $provider,
                    'max_activations' => (int) config('extension.license_max_activations', 4),
                    'provider_subscription_id' => $subscriptionId,
                    'provider_transaction_id' => $transactionId,
                    'expires_at' => $plan === License::PLAN_LIFETIME ? null : $expiresAt,
                ]);

                Log::channel('activations')->info($license->key, [
                    'event' => 'issued',
                    'plan' => $license->plan,
                    'email' => $user->email,
                    'provider' => $provider,
                    'provider_subscription_id' => $subscriptionId,
                    'provider_transaction_id' => $transactionId,
                ]);
            }

            return $license;
        });

        // Outside the transaction: a mail failure must not roll back a paid license.
        $this->emailOnce($license->fresh(['user']));

        return $license->fresh(['user', 'activations']);
    }

    public function findByKey(string $key): ?License
    {
        return License::query()->where('key', trim($key))->first();
    }

    public function findByTransactionId(string $provider, string $transactionId): ?License
    {
        $license = License::query()
            ->where('provider', $provider)
            ->where('provider_transaction_id', $transactionId)
            ->where('status', License::STATUS_ACTIVE)
            ->first();

        if ($license) {
            return $license;
        }

        return $this->providers->get($provider)?->resolveLicenseByTransactionId($transactionId);
    }

    /**
     * @return array{ok: bool, error?: string, license?: License, activation?: LicenseActivation}
     */
    public function activate(string $key, string $deviceId): array
    {
        $license = $this->findByKey($key);

        if (! $license || ! $license->isActive()) {
            return ['ok' => false, 'error' => 'invalid_or_inactive_license'];
        }

        $deviceId = trim($deviceId);

        if ($deviceId === '') {
            return ['ok' => false, 'error' => 'device_id_required'];
        }

        return DB::transaction(function () use ($license, $deviceId) {
            $license = License::query()->whereKey($license->id)->lockForUpdate()->firstOrFail();

            $existing = $license->activations()
                ->where('device_id', $deviceId)
                ->first();

            if ($existing) {
                $existing->update(['last_seen_at' => now()]);

                return ['ok' => true, 'license' => $license->fresh('activations'), 'activation' => $existing->fresh()];
            }

            if ($license->activations()->count() >= $license->max_activations) {
                return ['ok' => false, 'error' => 'activation_limit_reached', 'license' => $license->fresh('activations')];
            }

            $activation = $license->activations()->create([
                'device_id' => $deviceId,
                'activated_at' => now(),
                'last_seen_at' => now(),
            ]);

            return ['ok' => true, 'license' => $license->fresh('activations'), 'activation' => $activation];
        });
    }

    /**
     * @return array{ok: bool, error?: string, license?: License}
     */
    public function deactivate(string $key, string $deviceId): array
    {
        $license = $this->findByKey($key);

        if (! $license) {
            return ['ok' => false, 'error' => 'invalid_or_inactive_license'];
        }

        $deleted = $license->activations()->where('device_id', trim($deviceId))->delete();

        if (! $deleted) {
            return ['ok' => false, 'error' => 'device_not_found', 'license' => $license->fresh('activations')];
        }

        return ['ok' => true, 'license' => $license->fresh('activations')];
    }

    public function emailOnce(License $license): void
    {
        if ($license->emailed_at) {
            return;
        }

        $user = $license->user;

        if (! $user?->email) {
            return;
        }

        try {
            Mail::to($user->email)->send(new LicenseKeyMail($license));
        } catch (\Throwable $e) {
            Log::error('License key email failed', [
                'license_id' => $license->id,
                'email' => $user->email,
                'message' => $e->getMessage(),
            ]);

            return;
        }

        $license->forceFill(['emailed_at' => now()])->save();
    }

    public function generateKey(): string
    {
        do {
            $key = 'AIF-'.Str::upper(Str::random(4)).'-'.Str::upper(Str::random(4)).'-'.Str::upper(Str::random(4));
        } while (License::query()->withoutGlobalScope('site')->where('key', $key)->exists());

        return $key;
    }

    /**
     * @return array{key: string, plan: string, status: string, expires_at: ?string, max_activations: int, activations_used: int}
     */
    public function toPublicArray(License $license): array
    {
        return [
            'key' => $license->key,
            'plan' => $license->plan,
            'status' => $license->isActive() ? License::STATUS_ACTIVE : $license->status,
            'expires_at' => $license->expires_at?->toIso8601String(),
            'max_activations' => $license->max_activations,
            'activations_used' => $license->activations()->count(),
        ];
    }
}

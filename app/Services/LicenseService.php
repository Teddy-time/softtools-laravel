<?php

namespace App\Services;

use App\Mail\LicenseKeyMail;
use App\Models\License;
use App\Models\LicenseActivation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Laravel\Paddle\Cashier;

class LicenseService
{
    public function issueFromSubscriptionPayload(array $payload): ?License
    {
        $data = $payload['data'] ?? [];
        $customerId = $data['customer_id'] ?? null;
        $subscriptionId = $data['id'] ?? null;

        if (! $customerId || ! $subscriptionId) {
            return null;
        }

        $billable = Cashier::findBillable($customerId);

        if (! $billable instanceof User) {
            return null;
        }

        $priceId = $data['items'][0]['price']['id'] ?? null;
        $plan = $this->planFromPriceId($priceId) ?? License::PLAN_MONTHLY;

        $expiresAt = null;
        if (! empty($data['current_billing_period']['ends_at'])) {
            $expiresAt = Carbon::parse($data['current_billing_period']['ends_at'], 'UTC');
        } elseif (! empty($data['next_billed_at'])) {
            $expiresAt = Carbon::parse($data['next_billed_at'], 'UTC');
        }

        return $this->ensureActiveLicense(
            user: $billable,
            plan: $plan,
            subscriptionId: $subscriptionId,
            transactionId: null,
            expiresAt: $expiresAt,
        );
    }

    public function issueFromTransactionPayload(array $payload): ?License
    {
        $data = $payload['data'] ?? [];
        $customerId = $data['customer_id'] ?? null;
        $transactionId = $data['id'] ?? null;

        if (! $customerId || ! $transactionId) {
            return null;
        }

        $lifetimePriceId = config('extension.paddle_price_pro_lifetime');
        $isLifetime = false;

        foreach ($data['items'] ?? [] as $item) {
            $priceId = $item['price']['id'] ?? $item['price_id'] ?? null;
            if ($lifetimePriceId && $priceId === $lifetimePriceId) {
                $isLifetime = true;
                break;
            }
            if ($this->planFromPriceId($priceId) === License::PLAN_LIFETIME) {
                $isLifetime = true;
                break;
            }
        }

        // Subscription renewals / first charges also emit transaction.completed.
        // Attach transaction id for checkout-success lookup; only issue for lifetime.
        if (! $isLifetime) {
            if (! empty($data['subscription_id'])) {
                $license = License::query()
                    ->where('paddle_subscription_id', $data['subscription_id'])
                    ->where('status', License::STATUS_ACTIVE)
                    ->first();

                if ($license && ! $license->paddle_transaction_id) {
                    $license->update(['paddle_transaction_id' => $transactionId]);
                }

                return $license;
            }

            return null;
        }

        $billable = Cashier::findBillable($customerId);

        if (! $billable instanceof User) {
            return null;
        }

        return $this->ensureActiveLicense(
            user: $billable,
            plan: License::PLAN_LIFETIME,
            subscriptionId: null,
            transactionId: $transactionId,
            expiresAt: null,
        );
    }

    public function revokeFromSubscriptionPayload(array $payload): void
    {
        $subscriptionId = $payload['data']['id'] ?? null;

        if (! $subscriptionId) {
            return;
        }

        $this->revokeActiveLicense(
            subscriptionId: $subscriptionId,
            transactionId: null,
        );
    }

    /**
     * Revoke Pro when Paddle approves a refund or chargeback.
     *
     * @param  array<string, mixed>  $payload
     */
    public function revokeFromAdjustmentPayload(array $payload): void
    {
        $data = $payload['data'] ?? [];
        $status = $data['status'] ?? null;
        $action = $data['action'] ?? null;

        if ($status !== 'approved') {
            return;
        }

        if (! in_array($action, ['refund', 'chargeback', 'chargeback_warning'], true)) {
            return;
        }

        $this->revokeActiveLicense(
            subscriptionId: $data['subscription_id'] ?? null,
            transactionId: $data['transaction_id'] ?? null,
        );
    }

    protected function revokeActiveLicense(?string $subscriptionId, ?string $transactionId): void
    {
        $license = null;

        if ($subscriptionId) {
            $license = License::query()
                ->where('paddle_subscription_id', $subscriptionId)
                ->where('status', License::STATUS_ACTIVE)
                ->first();
        }

        if (! $license && $transactionId) {
            $license = License::query()
                ->where('paddle_transaction_id', $transactionId)
                ->where('status', License::STATUS_ACTIVE)
                ->first();
        }

        if (! $license) {
            return;
        }

        $license->update(['status' => License::STATUS_REVOKED]);
        $license->activations()->delete();
    }

    public function ensureActiveLicense(
        User $user,
        string $plan,
        ?string $subscriptionId,
        ?string $transactionId,
        ?Carbon $expiresAt,
    ): License {
        return DB::transaction(function () use ($user, $plan, $subscriptionId, $transactionId, $expiresAt) {
            $license = null;

            if ($subscriptionId) {
                $license = License::query()
                    ->where('paddle_subscription_id', $subscriptionId)
                    ->lockForUpdate()
                    ->first();
            }

            if (! $license && $transactionId) {
                $license = License::query()
                    ->where('paddle_transaction_id', $transactionId)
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
                    'paddle_subscription_id' => $subscriptionId ?? $license->paddle_subscription_id,
                    'paddle_transaction_id' => $transactionId ?? $license->paddle_transaction_id,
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
                    'max_activations' => (int) config('extension.license_max_activations', 4),
                    'paddle_subscription_id' => $subscriptionId,
                    'paddle_transaction_id' => $transactionId,
                    'expires_at' => $plan === License::PLAN_LIFETIME ? null : $expiresAt,
                ]);

                Log::channel('activations')->info($license->key, [
                    'event' => 'issued',
                    'plan' => $license->plan,
                    'email' => $user->email,
                    'paddle_subscription_id' => $subscriptionId,
                    'paddle_transaction_id' => $transactionId,
                ]);
            }

            $this->emailOnce($license->fresh(['user']));

            return $license->fresh(['user', 'activations']);
        });
    }

    public function findByKey(string $key): ?License
    {
        return License::query()->where('key', trim($key))->first();
    }

    public function findByTransactionId(string $transactionId): ?License
    {
        $license = License::query()
            ->where('paddle_transaction_id', $transactionId)
            ->where('status', License::STATUS_ACTIVE)
            ->first();

        if ($license) {
            return $license;
        }

        $transaction = Cashier::$transactionModel::query()
            ->where('paddle_id', $transactionId)
            ->first();

        if (! $transaction?->billable) {
            return null;
        }

        return License::query()
            ->where('user_id', $transaction->billable->id)
            ->where('status', License::STATUS_ACTIVE)
            ->latest('id')
            ->first();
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

        Mail::to($user->email)->send(new LicenseKeyMail($license));

        $license->forceFill(['emailed_at' => now()])->save();
    }

    public function generateKey(): string
    {
        do {
            $key = 'AIF-'.Str::upper(Str::random(4)).'-'.Str::upper(Str::random(4)).'-'.Str::upper(Str::random(4));
        } while (License::query()->where('key', $key)->exists());

        return $key;
    }

    public function planFromPriceId(?string $priceId): ?string
    {
        if (! $priceId) {
            return null;
        }

        return match ($priceId) {
            config('extension.paddle_price_pro_monthly') => License::PLAN_MONTHLY,
            config('extension.paddle_price_pro_yearly') => License::PLAN_YEARLY,
            config('extension.paddle_price_pro_lifetime') => License::PLAN_LIFETIME,
            config('extension.paddle_price_pro_test') => License::PLAN_MONTHLY,
            default => null,
        };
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

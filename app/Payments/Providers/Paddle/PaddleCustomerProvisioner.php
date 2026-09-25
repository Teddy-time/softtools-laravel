<?php

namespace App\Payments\Providers\Paddle;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Paddle\Cashier;
use Laravel\Paddle\Customer;

class PaddleCustomerProvisioner
{
    /**
     * Ensure a local billable User + customers row exists for a Paddle customer id.
     */
    public function provision(string $paddleCustomerId): ?User
    {
        if ($existing = Cashier::findBillable($paddleCustomerId)) {
            return $existing;
        }

        $response = Cashier::api('GET', "customers/{$paddleCustomerId}")['data'] ?? null;

        if (! is_array($response) || empty($response['email'])) {
            return null;
        }

        $email = strtolower(trim($response['email']));
        $name = trim((string) ($response['name'] ?? '')) ?: Str::before($email, '@');

        $user = User::query()->where('email', $email)->first();

        if (! $user) {
            $user = User::query()->create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make(Str::password(32)),
            ]);
        }

        if ($user->customer?->paddle_id === $paddleCustomerId) {
            return $user;
        }

        if ($user->customer) {
            // Email already linked to a different Paddle customer — do not overwrite.
            return null;
        }

        if (Customer::query()->where('paddle_id', $paddleCustomerId)->exists()) {
            return Cashier::findBillable($paddleCustomerId);
        }

        $customer = $user->customer()->make();
        $customer->paddle_id = $paddleCustomerId;
        $customer->name = $response['name'] ?? $name;
        $customer->email = $response['email'];
        $customer->trial_ends_at = null;
        $customer->save();

        return $user->fresh(['customer']);
    }
}

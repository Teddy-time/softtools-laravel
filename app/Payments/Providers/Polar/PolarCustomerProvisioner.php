<?php

namespace App\Payments\Providers\Polar;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PolarCustomerProvisioner
{
    public function __construct(
        protected PolarApiClient $api,
    ) {}

    /**
     * Ensure a local User exists for a Polar customer payload or customer id.
     *
     * @param  array<string, mixed>|string|null  $customer
     */
    public function provisionFromCustomer(array|string|null $customer): ?User
    {
        if (is_string($customer) && $customer !== '') {
            try {
                $customer = $this->api->getCustomer($customer);
            } catch (\Throwable) {
                return null;
            }
        }

        if (! is_array($customer)) {
            return null;
        }

        $email = isset($customer['email']) ? strtolower(trim((string) $customer['email'])) : '';

        if ($email === '') {
            return null;
        }

        $name = trim((string) ($customer['name'] ?? '')) ?: Str::before($email, '@');

        $user = User::query()->where('email', $email)->first();

        if ($user) {
            return $user;
        }

        return User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make(Str::password(32)),
        ]);
    }
}

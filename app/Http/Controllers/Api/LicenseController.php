<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\LicenseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LicenseController extends Controller
{
    public function __construct(protected LicenseService $licenses) {}

    public function activate(Request $request): JsonResponse
    {
        $data = $request->validate([
            'key' => ['required', 'string', 'max:64'],
            'device_id' => ['required', 'string', 'max:191'],
        ]);

        $result = $this->licenses->activate($data['key'], $data['device_id']);

        if (! $result['ok']) {
            $status = ($result['error'] ?? '') === 'activation_limit_reached' ? 409 : 422;

            return response()->json([
                'ok' => false,
                'error' => $result['error'],
                'license' => isset($result['license'])
                    ? $this->licenses->toPublicArray($result['license'])
                    : null,
            ], $status);
        }

        return response()->json([
            'ok' => true,
            'license' => $this->licenses->toPublicArray($result['license']),
        ]);
    }

    public function status(Request $request): JsonResponse
    {
        $data = $request->validate([
            'key' => ['required', 'string', 'max:64'],
            'device_id' => ['nullable', 'string', 'max:191'],
        ]);

        $license = $this->licenses->findByKey($data['key']);

        if (! $license) {
            return response()->json([
                'ok' => false,
                'error' => 'invalid_or_inactive_license',
            ], 422);
        }

        $deviceActive = null;
        if (! empty($data['device_id'])) {
            $deviceActive = $license->activations()
                ->where('device_id', $data['device_id'])
                ->exists();

            if ($deviceActive) {
                $license->activations()
                    ->where('device_id', $data['device_id'])
                    ->update(['last_seen_at' => now()]);
            }
        }

        return response()->json([
            'ok' => true,
            'active' => $license->isActive(),
            'device_active' => $deviceActive,
            'license' => $this->licenses->toPublicArray($license->fresh('activations')),
        ]);
    }

    public function deactivate(Request $request): JsonResponse
    {
        $data = $request->validate([
            'key' => ['required', 'string', 'max:64'],
            'device_id' => ['required', 'string', 'max:191'],
        ]);

        $result = $this->licenses->deactivate($data['key'], $data['device_id']);

        if (! $result['ok']) {
            return response()->json([
                'ok' => false,
                'error' => $result['error'],
                'license' => isset($result['license'])
                    ? $this->licenses->toPublicArray($result['license'])
                    : null,
            ], 422);
        }

        return response()->json([
            'ok' => true,
            'license' => $this->licenses->toPublicArray($result['license']),
        ]);
    }

    public function checkoutLookup(Request $request): JsonResponse
    {
        $data = $request->validate([
            'transaction_id' => ['required', 'string', 'max:64'],
            'provider' => ['nullable', 'string', 'max:32'],
        ]);

        $provider = $data['provider'] ?? config('payments.default', 'paddle');
        $license = $this->licenses->findByTransactionId($provider, $data['transaction_id']);

        if (! $license || ! $license->isActive()) {
            return response()->json([
                'ok' => false,
                'pending' => true,
            ]);
        }

        return response()->json([
            'ok' => true,
            'pending' => false,
            'license' => $this->licenses->toPublicArray($license),
        ]);
    }
}

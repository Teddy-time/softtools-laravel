<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ExtensionLifecycleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ExtensionLifecycleController extends Controller
{
    public function __construct(protected ExtensionLifecycleService $lifecycle) {}

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'device_id' => ['required', 'string', 'max:191'],
            'event' => ['required', 'string', 'in:install,update,ping'],
            'extension_version' => ['required', 'string', 'max:32'],
            'previous_version' => ['nullable', 'string', 'max:32'],
        ]);

        if ($validator->fails()) {
            $message = $validator->errors()->first() ?: 'Invalid lifecycle payload.';

            return response()->json([
                'ok' => false,
                'error' => 'validation_error',
                'message' => $message,
            ], 422);
        }

        $data = $validator->validated();

        if (trim((string) $data['device_id']) === '' || trim((string) $data['extension_version']) === '') {
            return response()->json([
                'ok' => false,
                'error' => 'validation_error',
                'message' => 'device_id and extension_version must be non-empty.',
            ], 422);
        }

        $result = $this->lifecycle->record(
            $data['device_id'],
            $data['event'],
            $data['extension_version'],
            $data['previous_version'] ?? null,
        );

        if (! $result['ok']) {
            return response()->json([
                'ok' => false,
                'error' => $result['error'],
                'message' => $result['message'],
            ], 422);
        }

        return response()->json(['ok' => true]);
    }
}

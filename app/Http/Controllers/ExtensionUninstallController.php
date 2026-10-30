<?php

namespace App\Http\Controllers;

use App\Services\ExtensionLifecycleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExtensionUninstallController extends Controller
{
    public function __construct(protected ExtensionLifecycleService $lifecycle) {}

    public function show(Request $request): View
    {
        $deviceId = trim((string) $request->query('device_id', ''));
        $version = $request->query('version');
        $version = is_string($version) ? trim($version) : null;

        if ($deviceId !== '') {
            $this->lifecycle->recordUninstall($deviceId, $version !== '' ? $version : null);
        }

        return view('pages.extension-uninstall', [
            'deviceId' => $deviceId !== '' ? $deviceId : null,
            'reasons' => config('extension.uninstall_reasons', []),
        ]);
    }

    public function feedback(Request $request): RedirectResponse
    {
        $allowed = array_keys(config('extension.uninstall_reasons', []));

        $data = $request->validate([
            'device_id' => ['required', 'string', 'max:191'],
            'reasons' => ['nullable', 'array'],
            'reasons.*' => ['string', 'in:'.implode(',', $allowed)],
            'feedback' => ['nullable', 'string', 'max:2000'],
        ]);

        $deviceId = trim($data['device_id']);
        if ($deviceId === '') {
            return back()->withErrors(['device_id' => 'device_id is required.']);
        }

        $this->lifecycle->recordUninstallFeedback(
            $deviceId,
            $data['reasons'] ?? [],
            $data['feedback'] ?? null,
        );

        return redirect()
            ->route('extension.uninstall', ['device_id' => $deviceId])
            ->with('feedback_sent', true);
    }
}

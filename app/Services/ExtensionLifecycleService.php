<?php

namespace App\Services;

use App\Models\ExtensionInstall;
use Illuminate\Support\Carbon;

class ExtensionLifecycleService
{
    public const EVENTS = ['install', 'update', 'ping'];

    /**
     * @return array{ok: true}|array{ok: false, error: string, message: string}
     */
    public function record(string $deviceId, string $event, string $extensionVersion, ?string $previousVersion = null): array
    {
        $deviceId = trim($deviceId);
        $event = strtolower(trim($event));
        $extensionVersion = trim($extensionVersion);
        $previousVersion = $previousVersion !== null ? trim($previousVersion) : null;

        if ($deviceId === '') {
            return $this->validationError('device_id is required.');
        }

        if ($extensionVersion === '') {
            return $this->validationError('extension_version is required.');
        }

        if (! in_array($event, self::EVENTS, true)) {
            return $this->validationError('event must be one of: install, update, ping.');
        }

        $now = now();
        $install = ExtensionInstall::query()->firstOrNew(['device_id' => $deviceId]);

        match ($event) {
            'install' => $this->applyInstall($install, $extensionVersion, $now),
            'update' => $this->applyUpdate($install, $extensionVersion, $previousVersion, $now),
            'ping' => $this->applyPing($install, $extensionVersion, $now),
        };

        $install->save();

        return ['ok' => true];
    }

    public function recordUninstall(string $deviceId, ?string $version = null): void
    {
        $deviceId = trim($deviceId);
        if ($deviceId === '') {
            return;
        }

        $version = $version !== null ? trim($version) : null;
        $now = now();

        $install = ExtensionInstall::query()->firstOrNew(['device_id' => $deviceId]);
        $install->uninstalled_at = $now;
        if ($version !== null && $version !== '') {
            $install->uninstall_version = $version;
        }
        $install->save();
    }

    /**
     * @param  list<string>  $reasons
     */
    public function recordUninstallFeedback(string $deviceId, array $reasons, ?string $feedback = null): void
    {
        $deviceId = trim($deviceId);
        if ($deviceId === '') {
            return;
        }

        $allowed = array_keys(config('extension.uninstall_reasons', []));
        $reasons = array_values(array_unique(array_filter(
            array_map(static fn ($reason) => is_string($reason) ? trim($reason) : '', $reasons),
            static fn (string $reason) => $reason !== '' && in_array($reason, $allowed, true),
        )));

        $feedback = $feedback !== null ? trim($feedback) : null;
        if ($feedback === '') {
            $feedback = null;
        }

        $install = ExtensionInstall::query()->firstOrNew(['device_id' => $deviceId]);
        if ($install->uninstalled_at === null) {
            $install->uninstalled_at = now();
        }
        $install->uninstall_reasons = $reasons === [] ? null : $reasons;
        $install->uninstall_feedback = $feedback;
        $install->save();
    }

    public function lifetimeInstalls(): int
    {
        return ExtensionInstall::query()->lifetime()->count();
    }

    public function activeWithinDays(int $days): int
    {
        return ExtensionInstall::query()->activeWithinDays($days)->count();
    }

    public function uninstalls(): int
    {
        return ExtensionInstall::query()->uninstalled()->count();
    }

    /**
     * @return array<string, int> version => count among active 30d installs
     */
    public function versionHistogram(int $activeDays = 30): array
    {
        return ExtensionInstall::query()
            ->activeWithinDays($activeDays)
            ->whereNotNull('current_version')
            ->selectRaw('current_version, COUNT(*) as aggregate')
            ->groupBy('current_version')
            ->orderByDesc('aggregate')
            ->pluck('aggregate', 'current_version')
            ->map(fn ($count) => (int) $count)
            ->all();
    }

    private function applyInstall(ExtensionInstall $install, string $version, Carbon $now): void
    {
        if (! $install->exists || $install->installed_at === null) {
            $install->installed_at = $now;
            $install->install_version = $version;
        }

        $install->current_version = $version;
        $install->last_seen_at = $now;
        $this->clearUninstall($install);
    }

    private function applyUpdate(ExtensionInstall $install, string $version, ?string $previousVersion, Carbon $now): void
    {
        $install->current_version = $version;
        if ($previousVersion !== null && $previousVersion !== '') {
            $install->previous_version = $previousVersion;
        }
        $install->last_seen_at = $now;
        $this->clearUninstall($install);
    }

    private function applyPing(ExtensionInstall $install, string $version, Carbon $now): void
    {
        $install->current_version = $version;
        $install->last_seen_at = $now;
    }

    private function clearUninstall(ExtensionInstall $install): void
    {
        $install->uninstalled_at = null;
        $install->uninstall_version = null;
        $install->uninstall_reasons = null;
        $install->uninstall_feedback = null;
    }

    /**
     * @return array{ok: false, error: string, message: string}
     */
    private function validationError(string $message): array
    {
        return [
            'ok' => false,
            'error' => 'validation_error',
            'message' => $message,
        ];
    }
}

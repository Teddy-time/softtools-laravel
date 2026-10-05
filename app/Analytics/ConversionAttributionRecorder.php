<?php

namespace App\Analytics;

use App\Models\ConversionAttribution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class ConversionAttributionRecorder
{
    public function __construct(
        protected AnalyticsManager $analytics,
    ) {}

    /**
     * Store the buyer's browser context against a provider checkout id.
     * Never throws: tracking must not block checkout.
     */
    public function record(string $provider, string $checkoutId, Request $request): ?ConversionAttribution
    {
        if ($checkoutId === '' || $this->analytics->serverTrackers() === []) {
            return null;
        }

        try {
            return ConversionAttribution::updateOrCreate(
                ['provider' => $provider, 'checkout_id' => $checkoutId],
                [
                    'user_id' => $request->user()?->getKey(),
                    'ip' => $request->ip(),
                    'user_agent' => mb_substr((string) $request->userAgent(), 0, 1000) ?: null,
                    'click_ids' => $this->clickIds($request) ?: null,
                    'cookies' => $this->cookies($request) ?: null,
                    'landing_url' => mb_substr((string) $request->headers->get('referer'), 0, 2000) ?: null,
                    'consent' => static::hasConsent($request),
                ],
            );
        } catch (Throwable $e) {
            Log::channel('analytics')->warning('Conversion attribution record failed', [
                'provider' => $provider,
                'checkout_id' => $checkoutId,
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    public static function hasConsent(Request $request): bool
    {
        if (! config('analytics.consent.required', false)) {
            return true;
        }

        return $request->cookie((string) config('analytics.consent.cookie', 'st_consent')) === '1';
    }

    /**
     * @return array<string, string>
     */
    protected function clickIds(Request $request): array
    {
        $stored = json_decode((string) $request->cookie((string) config('analytics.click_id_cookie', 'st_click_ids'), ''), true);
        $clickIds = is_array($stored) ? array_filter($stored, 'is_string') : [];

        // A click id on the current URL wins over an older stored one.
        foreach ($this->analytics->clickIdParams() as $platform => $param) {
            $value = $request->query($param);

            if (is_string($value) && $value !== '') {
                $clickIds[$platform] = $value;
            }
        }

        return $clickIds;
    }

    /**
     * @return array<string, array<string, string>>
     */
    protected function cookies(Request $request): array
    {
        $cookies = [];

        foreach ($this->analytics->drivers() as $platform => $tracker) {
            foreach ($tracker->cookieNames() as $key => $cookieName) {
                $value = $request->cookie($cookieName);

                if (is_string($value) && $value !== '') {
                    $cookies[$platform][$key] = mb_substr($value, 0, 500);
                }
            }
        }

        return $cookies;
    }
}

<?php

namespace App\Http\Middleware;

use App\Analytics\AnalyticsManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Persists ad click ids from landing URLs (e.g. ?rdt_cid=...) into a
 * first-party cookie so they are still available when checkout starts.
 */
class CaptureAdClickIds
{
    public function __construct(
        protected AnalyticsManager $analytics,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethod('GET') || $request->expectsJson()) {
            return $response;
        }

        $captured = [];

        foreach ($this->analytics->clickIdParams() as $platform => $param) {
            $value = $request->query($param);

            if (is_string($value) && $value !== '' && strlen($value) <= 512) {
                $captured[$platform] = $value;
            }
        }

        if ($captured === []) {
            return $response;
        }

        $cookieName = (string) config('analytics.click_id_cookie', 'st_click_ids');
        $existing = json_decode((string) $request->cookie($cookieName, ''), true);
        $merged = array_merge(is_array($existing) ? $existing : [], $captured);

        $response->headers->setCookie(cookie(
            $cookieName,
            json_encode($merged),
            (int) config('analytics.click_id_cookie_minutes', 60 * 24 * 90),
        ));

        return $response;
    }
}

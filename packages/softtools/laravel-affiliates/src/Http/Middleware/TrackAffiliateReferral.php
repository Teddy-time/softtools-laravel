<?php

namespace SoftTools\Affiliates\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use SoftTools\Affiliates\Affiliates;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Models\AffiliateClick;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Stores ?ref=CODE in a first-party cookie (last click wins) and logs the
 * click once per visitor per affiliate per day.
 */
class TrackAffiliateReferral
{
    public function __construct(
        protected Affiliates $affiliates,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $this->affiliates->enabled() || ! $request->isMethod('GET') || $request->expectsJson()) {
            return $response;
        }

        $code = $request->query((string) config('affiliates.query_parameter', 'ref'));

        if (! is_string($code) || $code === '' || strlen($code) > 64) {
            return $response;
        }

        try {
            $affiliate = $this->affiliates->findApprovedByCode($code);

            if (! $affiliate) {
                return $response;
            }

            $response->headers->setCookie(cookie(
                (string) config('affiliates.cookie.name', 'affiliate_ref'),
                $affiliate->code,
                (int) config('affiliates.cookie.days', 60) * 24 * 60,
            ));

            $this->logClick($affiliate, $request);
        } catch (Throwable $e) {
            Log::warning('Affiliate referral tracking failed', ['message' => $e->getMessage()]);
        }

        return $response;
    }

    protected function logClick(Affiliate $affiliate, Request $request): void
    {
        $visitorHash = hash_hmac(
            'sha256',
            $request->ip().'|'.$request->userAgent(),
            (string) config('app.key'),
        );

        $siteId = $this->affiliates->siteId();

        $alreadyToday = AffiliateClick::query()
            ->where('affiliate_id', $affiliate->id)
            ->where('site_id', $siteId)
            ->where('visitor_hash', $visitorHash)
            ->where('created_at', '>=', now()->startOfDay())
            ->exists();

        if ($alreadyToday) {
            return;
        }

        $affiliate->clicks()->create([
            'site_id' => $siteId,
            'visitor_hash' => $visitorHash,
            'landing_url' => mb_substr($request->fullUrl(), 0, 2000),
            'referrer' => mb_substr((string) $request->headers->get('referer'), 0, 2000) ?: null,
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 1000) ?: null,
        ]);
    }
}

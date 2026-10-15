<?php

namespace SoftTools\Affiliates;

use Illuminate\Http\Request;
use SoftTools\Affiliates\Data\Refund;
use SoftTools\Affiliates\Data\Sale;
use SoftTools\Affiliates\Enums\AffiliateStatus;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Models\AffiliateCommission;

class Affiliates
{
    /** Key the referral code is stored under in payment provider metadata. */
    public const METADATA_KEY = 'affiliate';

    public function enabled(): bool
    {
        return (bool) config('affiliates.enabled');
    }

    /**
     * The site clicks, referrals and commissions are recorded under: '' for a single site.
     */
    public function siteId(): string
    {
        return (string) config('affiliates.site_id');
    }

    public function findApprovedByCode(?string $code): ?Affiliate
    {
        if (! is_string($code)) {
            return null;
        }

        $code = Affiliate::normalizeCode($code);

        if (! Affiliate::isValidCode($code)) {
            return null;
        }

        return Affiliate::query()
            ->where('code', $code)
            ->where('status', AffiliateStatus::Approved)
            ->first();
    }

    /**
     * The approved affiliate code for this visitor: a code on the current URL
     * wins over the stored cookie. Pass this into checkout metadata.
     */
    public function referralCode(?Request $request = null): ?string
    {
        if (! $this->enabled()) {
            return null;
        }

        $request ??= request();

        foreach ([
            $request->query((string) config('affiliates.query_parameter', 'ref')),
            $request->cookie((string) config('affiliates.cookie.name', 'affiliate_ref')),
        ] as $candidate) {
            if (is_string($candidate) && ($affiliate = $this->findApprovedByCode($candidate))) {
                return $affiliate->code;
            }
        }

        return null;
    }

    /**
     * Metadata to merge into a payment provider checkout so the webhook can
     * credit the affiliate. Empty when the visitor has no valid referral.
     *
     * @return array<string, string>
     */
    public function checkoutMetadata(?Request $request = null): array
    {
        $code = $this->referralCode($request);

        return $code === null ? [] : [self::METADATA_KEY => $code];
    }

    public function recordSale(Sale $sale): ?AffiliateCommission
    {
        return $this->enabled() ? app(CommissionEngine::class)->recordSale($sale) : null;
    }

    public function recordRefund(Refund $refund): ?AffiliateCommission
    {
        return $this->enabled() ? app(CommissionEngine::class)->recordRefund($refund) : null;
    }

    /**
     * Read the referral code back out of provider metadata.
     *
     * @param  array<string, mixed>|null  $metadata
     */
    public function codeFromMetadata(?array $metadata): ?string
    {
        $code = $metadata[self::METADATA_KEY] ?? null;

        return is_string($code) && $code !== '' ? Affiliate::normalizeCode($code) : null;
    }
}

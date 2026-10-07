<?php

namespace SoftTools\Affiliates;

use Illuminate\Http\Request;
use SoftTools\Affiliates\Enums\AffiliateStatus;
use SoftTools\Affiliates\Models\Affiliate;

class Affiliates
{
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
}

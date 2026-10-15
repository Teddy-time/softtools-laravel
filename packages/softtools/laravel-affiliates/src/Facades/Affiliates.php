<?php

namespace SoftTools\Affiliates\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static bool enabled()
 * @method static \SoftTools\Affiliates\Models\Affiliate|null findApprovedByCode(?string $code)
 * @method static string|null referralCode(?\Illuminate\Http\Request $request = null)
 * @method static array<string, string> checkoutMetadata(?\Illuminate\Http\Request $request = null)
 * @method static string|null codeFromMetadata(?array $metadata)
 * @method static \SoftTools\Affiliates\Models\AffiliateCommission|null recordSale(\SoftTools\Affiliates\Data\Sale $sale)
 * @method static \SoftTools\Affiliates\Models\AffiliateCommission|null recordRefund(\SoftTools\Affiliates\Data\Refund $refund)
 *
 * @see \SoftTools\Affiliates\Affiliates
 */
class Affiliates extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \SoftTools\Affiliates\Affiliates::class;
    }
}

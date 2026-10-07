<?php

namespace SoftTools\Affiliates\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \SoftTools\Affiliates\Models\Affiliate|null findApprovedByCode(?string $code)
 * @method static string|null referralCode(?\Illuminate\Http\Request $request = null)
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

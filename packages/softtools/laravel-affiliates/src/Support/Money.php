<?php

namespace SoftTools\Affiliates\Support;

use Illuminate\Support\Number;

class Money
{
    public static function format(int $minor, ?string $currency = null): string
    {
        return (string) Number::currency($minor / 100, in: $currency ?? (string) config('affiliates.currency', 'USD'));
    }

    /**
     * Formats per-currency totals as "$12.00 + €3.00"; an empty set shows zero in the default currency.
     *
     * @param  array<string, int>  $totals
     */
    public static function formatTotals(array $totals): string
    {
        $totals = array_filter($totals);

        if ($totals === []) {
            return static::format(0);
        }

        return collect($totals)
            ->map(fn (int $minor, string $currency) => static::format($minor, $currency))
            ->implode(' + ');
    }
}

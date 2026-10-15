<?php

namespace App\Support;

/**
 * Plan prices for display, from config('payments.plan_prices') in
 * config('seo.currency'). Both can be overridden per site.
 */
class PlanPrices
{
    private const SYMBOLS = ['USD' => '$', 'EUR' => '€', 'GBP' => '£', 'AUD' => 'A$', 'CAD' => 'C$'];

    public static function amount(string $plan): float
    {
        return (float) config("payments.plan_prices.{$plan}", 0);
    }

    /**
     * "$6.99", "$49": whole amounts without decimals.
     */
    public static function format(string $plan): string
    {
        return static::money(static::amount($plan));
    }

    public static function money(float $amount): string
    {
        $currency = strtoupper((string) config('seo.currency', 'USD'));
        $number = fmod($amount, 1.0) === 0.0 ? number_format($amount, 0) : number_format($amount, 2);

        return isset(self::SYMBOLS[$currency]) ? self::SYMBOLS[$currency].$number : "{$number} {$currency}";
    }

    /**
     * What twelve monthly payments cost.
     */
    public static function monthlyForAYear(): float
    {
        return round(static::amount('monthly') * 12, 2);
    }

    /**
     * Whole percent the yearly plan saves over paying monthly.
     */
    public static function yearlySavingsPercent(): int
    {
        $year = static::monthlyForAYear();

        return $year > 0 ? (int) round((1 - static::amount('yearly') / $year) * 100) : 0;
    }
}

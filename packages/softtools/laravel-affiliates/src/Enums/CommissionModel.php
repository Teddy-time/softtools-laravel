<?php

namespace SoftTools\Affiliates\Enums;

use Filament\Support\Contracts\HasLabel;

enum CommissionModel: string implements HasLabel
{
    case FirstPayment = 'first_payment';
    case RecurringMonths = 'recurring_months';
    case RecurringLifetime = 'recurring_lifetime';

    public function label(): string
    {
        return match ($this) {
            self::FirstPayment => 'First payment only',
            self::RecurringMonths => 'Recurring for a number of months',
            self::RecurringLifetime => 'Recurring for life',
        };
    }

    public function getLabel(): string
    {
        return $this->label();
    }

    public static function summary(self $model, int $rateBp, ?int $months): string
    {
        $rate = rtrim(rtrim(number_format($rateBp / 100, 2), '0'), '.').'%';

        return match ($model) {
            self::FirstPayment => "{$rate} of the first payment",
            self::RecurringMonths => "{$rate} for {$months} month".($months === 1 ? '' : 's'),
            self::RecurringLifetime => "{$rate} for life",
        };
    }
}

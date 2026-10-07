<?php

namespace SoftTools\Affiliates\Enums;

enum CommissionModel: string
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
}

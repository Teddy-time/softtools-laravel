<?php

namespace SoftTools\Affiliates\Enums;

enum CommissionType: string
{
    case Sale = 'sale';
    // Correction after payout, e.g. a refund on an already-paid commission (negative).
    case Adjustment = 'adjustment';

    public function label(): string
    {
        return match ($this) {
            self::Sale => 'Sale',
            self::Adjustment => 'Adjustment',
        };
    }
}

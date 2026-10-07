<?php

namespace SoftTools\Affiliates\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum CommissionType: string implements HasColor, HasLabel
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

    public function getLabel(): string
    {
        return $this->label();
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Sale => 'primary',
            self::Adjustment => 'danger',
        };
    }
}

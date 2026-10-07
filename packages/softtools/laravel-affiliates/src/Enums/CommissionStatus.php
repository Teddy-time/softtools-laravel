<?php

namespace SoftTools\Affiliates\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum CommissionStatus: string implements HasColor, HasLabel
{
    // Inside the hold period; a refund still cancels it.
    case Pending = 'pending';
    // Past the hold period; owed to the affiliate.
    case Approved = 'approved';
    case Paid = 'paid';
    case Reversed = 'reversed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Approved => 'Owed',
            self::Paid => 'Paid',
            self::Reversed => 'Reversed',
        };
    }

    public function getLabel(): string
    {
        return $this->label();
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Approved => 'info',
            self::Paid => 'success',
            self::Reversed => 'gray',
        };
    }
}

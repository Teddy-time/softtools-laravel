<?php

namespace SoftTools\Affiliates\Enums;

enum CommissionStatus: string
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
}

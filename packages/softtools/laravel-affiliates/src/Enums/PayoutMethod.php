<?php

namespace SoftTools\Affiliates\Enums;

use Filament\Support\Contracts\HasLabel;

enum PayoutMethod: string implements HasLabel
{
    case PayPal = 'paypal';
    case Wise = 'wise';
    case Bank = 'bank';
    case Other = 'other';

    public function getLabel(): string
    {
        return match ($this) {
            self::PayPal => 'PayPal',
            self::Wise => 'Wise',
            self::Bank => 'Bank transfer',
            self::Other => 'Other',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $method) => [$method->value => $method->getLabel()])->all();
    }
}

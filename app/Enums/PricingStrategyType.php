<?php

namespace App\Enums;

enum PricingStrategyType: string
{
    case Regular = 'regular';
    case PercentageDiscount = 'percentage';
    case BuyXGetY = 'BUYX';
    case Vip = 'vip';

    public function label(): string
    {
        return match ($this) {
            self::Regular => 'Regular',
            self::PercentageDiscount => 'Percentage discount',
            self::BuyXGetY => 'Buy X Get Y',
            self::Vip => 'VIP',
        };
    }
}

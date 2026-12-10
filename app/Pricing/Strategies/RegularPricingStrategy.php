<?php

namespace App\Pricing\Strategies;

class RegularPricingStrategy implements PricingStrategy
{
    public function calculate(float $basePrice): array
    {

        return [
            'final_price' => number_format($basePrice, 2, '.', ''),
            'message' => 'ده سعر الـNormal.',
        ];
    }
}

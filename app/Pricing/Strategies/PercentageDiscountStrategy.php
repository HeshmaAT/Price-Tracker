<?php

namespace App\Pricing\Strategies;

class PercentageDiscountStrategy implements PricingStrategy
{


    public function calculate(float $basePrice): array
    {

        $finalPrice = $basePrice * (1 - 5 / 100);

        return [
            'final_price' => number_format($finalPrice , 2, '.', ''),
            'message' => 'ده السعر بعد خصم 5%.',
        ];
    }
}

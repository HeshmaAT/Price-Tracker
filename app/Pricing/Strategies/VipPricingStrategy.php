<?php

namespace App\Pricing\Strategies;

class VipPricingStrategy implements PricingStrategy
{


    public function calculate(float $basePrice): array
    {
        $finalPrice = $basePrice * (1 - 10 / 100);

        return [

            'final_price' => number_format($finalPrice , 2, '.', ''),
            'details' => ['discount_percent' => 10],
            'message' => 'ده سعر الـVIP بعد خصم 10%.',
        ];
    }
}

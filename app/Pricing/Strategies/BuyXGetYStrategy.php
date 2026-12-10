<?php

namespace App\Pricing\Strategies;

class BuyXGetYStrategy implements PricingStrategy
{
    public function calculate(float $basePrice): array
    {


        return [
            'final_price' => number_format($basePrice, 2, '.', ''),
            'message' => "BUY X AND get Y",
        ];
    }
}

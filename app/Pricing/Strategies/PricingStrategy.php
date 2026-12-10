<?php

namespace App\Pricing\Strategies;

interface PricingStrategy
{
    public function calculate(float $basePrice): array;

}

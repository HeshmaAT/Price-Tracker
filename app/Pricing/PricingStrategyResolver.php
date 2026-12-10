<?php

namespace App\Pricing;

use App\Enums\PricingStrategyType;
use App\Pricing\Strategies\BuyXGetYStrategy;
use App\Pricing\Strategies\PercentageDiscountStrategy;
use App\Pricing\Strategies\PricingStrategy;
use App\Pricing\Strategies\RegularPricingStrategy;
use App\Pricing\Strategies\VipPricingStrategy;
use InvalidArgumentException;

class PricingStrategyResolver
{
    /** @var array<string, PricingStrategy> */
    private array $strategies;

    public function __construct()
    {
        $this->strategies = [
            PricingStrategyType::Regular->value => new RegularPricingStrategy(),
            PricingStrategyType::PercentageDiscount->value => new PercentageDiscountStrategy(),
            PricingStrategyType::BuyXGetY->value => new BuyXGetYStrategy(),
            PricingStrategyType::Vip->value => new VipPricingStrategy(),
        ];
    }

    public function resolve(PricingStrategyType $type): PricingStrategy
    {
        return $this->strategies[$type->value]
            ?? throw new InvalidArgumentException("Unsupported pricing strategy [{$type->value}].");
    }
}

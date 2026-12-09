<?php

namespace App\Contracts;

use App\Events\ProductPriceChanged;

interface PriceObserver
{
    public function update(ProductPriceChanged $change): void;
}

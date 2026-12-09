<?php

namespace App\Services;

use App\Events\ProductPriceChanged;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class UpdateProductPriceService
{
    public function __construct(
        private ProductCache $cache,
        private PriceObservable $prices,
    ) {}

    public function update(Product $product, string|int|float $price): bool
    {
        $oldPrice = number_format((float) $product->price, 2, '.', '');
        $newPrice = number_format((float) $price, 2, '.', '');
        $this->cache->updatePrice($product, $newPrice);
        $this->prices->notify(new ProductPriceChanged($product, $oldPrice, $newPrice));

        return true;
    }
}

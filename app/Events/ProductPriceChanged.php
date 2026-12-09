<?php

namespace App\Events;

use App\Models\Product;

final readonly class ProductPriceChanged
{
    public function __construct(
        public Product $product,
        public string $oldPrice,
        public string $newPrice,
    ) {}
}

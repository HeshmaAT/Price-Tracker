<?php

namespace App\Observers;

use App\Contracts\PriceObserver;
use App\Events\ProductPriceChanged;
use Illuminate\Support\Facades\Log;

class AuditLogger implements PriceObserver
{
    public function update(ProductPriceChanged $change): void
    {
        $this->notify($change);
    }

    private function notify(ProductPriceChanged $change): void
    {
        Log::info('Product price changed (audit).', [
            'product_id' => $change->product->id,
            'old_price' => $change->oldPrice,
            'new_price' => $change->newPrice,
        ]);
    }
}

<?php

namespace App\Services;

use App\Contracts\PriceObserver;
use App\Events\ProductPriceChanged;
use Illuminate\Support\Facades\Log;
use Throwable;

class PriceObservable
{
    private array $observers = [];

    public function subscribe(PriceObserver $observer): void
    {
        if (!in_array($observer, $this->observers, true)) {
            $this->observers[] = $observer;
        }
    }

    public function unsubscribe(PriceObserver $observer): void
    {
        $this->observers = array_values(array_filter(
            $this->observers,
            fn (PriceObserver $current): bool => $current !== $observer,
        ));
    }

    public function notify(ProductPriceChanged $change): void
    {
        foreach ($this->observers as $observer) {
            try {
                $observer->update($change);
            } catch (Throwable $exception) {
                Log::error('Price observer failed.', [
                    'observer' => $observer::class,
                    'product_id' => $change->product->id,
                    'exception' => $exception::class,
                ]);
            }
        }
    }
}

<?php

namespace App\Observers;

use App\Contracts\PriceObserver;
use App\Enums\NotificationMethod;
use App\Events\ProductPriceChanged;
use App\Models\ProductSubscription;
use Illuminate\Support\Facades\Log;

class EmailNotifier implements PriceObserver
{
    public function update(ProductPriceChanged $change): void
    {
        $this->notify($change);
    }

    private function notify(ProductPriceChanged $change): void
    {
        ProductSubscription::query()
            ->with('user:id,name,email')
            ->where('product_id', $change->product->id)
            ->where('notification_method', NotificationMethod::Email->value)
            ->each(fn (ProductSubscription $subscription) => Log::info('Price email notification (demo).', [
                'product_id' => $change->product->id,
                'user_id' => $subscription->user_id,
                'email' => $subscription->user->email,
                'old_price' => $change->oldPrice,
                'new_price' => $change->newPrice,
            ]));
    }
}

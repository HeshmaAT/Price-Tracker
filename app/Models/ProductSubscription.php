<?php

namespace App\Models;

use App\Enums\NotificationMethod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductSubscription extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'notification_method',
    ];

    protected function casts(): array
    {
        return [
            'notification_method' => NotificationMethod::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
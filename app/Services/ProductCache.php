<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class ProductCache
{
    private const STORE = 'redis';
    private const TTL_SECONDS = 300;
    private const MISSING_TTL_SECONDS = 30;
    private const LOCK_SECONDS = 15;
    private const LOCK_WAIT_SECONDS = 10;

    public function find(int $id): ?array
    {
        $key = $this->productKey($id);

        try {
            $cache = Cache::store(self::STORE);
            $cached = $cache->get($key);
            if ($cached !== null) {
                return $cached === ['missing' => true] ? null : $cached;
            }

            return $cache->lock($this->lockKey($id), self::LOCK_SECONDS)
                ->block(self::LOCK_WAIT_SECONDS, function () use ($cache, $key, $id): ?array {
                    $cached = $cache->get($key);
                    if ($cached !== null) {
                        return $cached === ['missing' => true] ? null : $cached;
                    }

                    $product = Product::query()->find($id);
                    if (!$product) {
                        $cache->put($key, ['missing' => true], self::MISSING_TTL_SECONDS);
                        return null;
                    }

                    $data = $product->only(['id', 'name', 'description', 'price', 'created_at', 'updated_at']);
                    $cache->put($key, $data, self::TTL_SECONDS);
                    return $data;
                });
        } catch (Throwable $exception) {
            Log::warning('Product cache unavailable; reading from the database.', [
                'product_id' => $id,
                'exception' => $exception::class,
            ]);

            return Product::query()->find($id)?->only(['id', 'name', 'description', 'price', 'created_at', 'updated_at']);
        }
    }

    public function updatePrice(Product $product, string|int|float $price): void
    {
        $id = (int) $product->getKey();

        try {
            Cache::store(self::STORE)->lock($this->lockKey($id), self::LOCK_SECONDS)
                ->block(self::LOCK_WAIT_SECONDS, function () use ($product, $price, $id): void {
                    DB::transaction(fn () => $product->update(['price' => $price]));
                    $this->forget($id);
                });
        } catch (LockTimeoutException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            Log::warning('Product cache unavailable during price update; saving to the database.', [
                'product_id' => $id,
                'exception' => $exception::class,
            ]);
            DB::transaction(fn () => $product->update(['price' => $price]));
        }
    }

    public function forget(int $id): void
    {
        try {
            Cache::store(self::STORE)->forget($this->productKey($id));
        } catch (Throwable $exception) {
            Log::warning('Product cache invalidation failed.', [
                'product_id' => $id,
                'exception' => $exception::class,
            ]);
        }
    }

    private function productKey(int $id): string
    {
        return "products:detail:{$id}";
    }

    private function lockKey(int $id): string
    {
        return "products:fill-lock:{$id}";
    }
}

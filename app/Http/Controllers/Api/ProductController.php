<?php

namespace App\Http\Controllers\Api;

use App\Enums\PricingStrategyType;
use App\Http\Controllers\Controller;
use App\Pricing\PricingStrategyResolver;
use App\Services\ProductCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function show(int $id, Request $request, ProductCache $products, PricingStrategyResolver $strategies): JsonResponse
    {
        $product = $products->find($id);

        if ($product === null) {
            return response()->json(['message' => 'Product not found.'], 404);
        }

        $options = $request->validate([
            'type' => ['required', 'string', Rule::enum(PricingStrategyType::class)],
        ]);

        $type = PricingStrategyType::from($options['type']);
        $quote = $strategies->resolve($type)->calculate((float) $product['price']);

        return response()->json([
            'product' => $product,
            'pricing' => [
                'strategy' => $type->value,
                'strategy_name' => $type->label(),
                ...$quote,
            ],
        ]);
    }
}

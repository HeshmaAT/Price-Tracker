<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ProductCache;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function show(int $id, ProductCache $products): JsonResponse
    {
        $product = $products->find($id);

        if ($product === null) {
            return response()->json(['message' => 'Product not found.'], 404);
        }

        return response()->json($product);
    }
}

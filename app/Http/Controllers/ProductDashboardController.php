<?php

namespace App\Http\Controllers;

use App\Enums\NotificationMethod;
use App\Models\Product;
use App\Models\ProductSubscription;
use App\Models\User;
use App\Services\ProductCache;
use App\Services\UpdateProductPriceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductDashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard.index', [
            'products' => Product::query()
                ->with('subscriptions.user')
                ->orderBy('name')
                ->get(),
            'users' => User::query()->orderBy('name')->get(),
            'subscriptions' => ProductSubscription::query()
                ->with(['user', 'product'])
                ->latest()
                ->get(),
            'notificationMethods' => NotificationMethod::cases(),
        ]);
    }

    public function storeProduct(Request $request, ProductCache $productCache): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
        ]);

        $product = Product::query()->create($validated);
        $productCache->forget((int) $product->id);

        return to_route('dashboard')->with('status', 'Product added.');
    }

    public function updatePrice(Request $request, Product $product, UpdateProductPriceService $updatePrice): RedirectResponse
    {
        $validated = $request->validate([
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
        ]);

        $changed = $updatePrice->update($product, $validated['price']);

        return to_route('dashboard')->with('status', $changed ? 'Price updated; observers notified.' : 'Price unchanged.');
    }

    public function storeSubscription(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'notification_method' => ['required', Rule::enum(NotificationMethod::class)],
        ]);

        ProductSubscription::query()->updateOrCreate(
            [
                'user_id' => $validated['user_id'],
                'product_id' => $validated['product_id'],
            ],
            [
                'notification_method' => NotificationMethod::from($validated['notification_method']),
            ],
        );

        return to_route('dashboard')->with('status', 'Product follow saved.');
    }

    public function destroySubscription(ProductSubscription $productSubscription): RedirectResponse
    {
        $productSubscription->delete();

        return to_route('dashboard')->with('status', 'Product follow removed.');
    }
}

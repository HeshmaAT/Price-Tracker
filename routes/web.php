<?php

use App\Http\Controllers\ProductDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductDashboardController::class, 'index'])->name('dashboard');
Route::post('/products', [ProductDashboardController::class, 'storeProduct'])->name('products.store');
Route::patch('/products/{product}/price', [ProductDashboardController::class, 'updatePrice'])->name('products.price.update');
Route::post('/subscriptions', [ProductDashboardController::class, 'storeSubscription'])->name('subscriptions.store');
Route::delete('/subscriptions/{productSubscription}', [ProductDashboardController::class, 'destroySubscription'])->name('subscriptions.destroy');
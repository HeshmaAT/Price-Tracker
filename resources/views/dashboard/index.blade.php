<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Price Tracker</title>
    <style>
        :root { color-scheme: light; font-family: Inter, ui-sans-serif, system-ui, sans-serif; color: #172033; background: #f3f6fb; }
        * { box-sizing: border-box; }
        body { margin: 0; }
        header { padding: 28px max(24px, calc((100vw - 1120px) / 2)); background: #172b4d; color: white; }
        header h1 { margin: 0 0 5px; font-size: 25px; }
        header p { margin: 0; color: #c5d4ee; }
        main { max-width: 1120px; margin: 28px auto; padding: 0 20px 40px; }
        .grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
        .card { background: white; border: 1px solid #e1e7f0; border-radius: 14px; padding: 20px; box-shadow: 0 4px 14px #1c31500a; }
        .wide { grid-column: 1 / -1; }
        h2 { font-size: 17px; margin: 0 0 16px; }
        label { display: block; font-size: 12px; font-weight: 650; color: #53627a; margin: 0 0 6px; }
        input, textarea, select { width: 100%; border: 1px solid #d6deea; border-radius: 8px; padding: 10px 11px; font: inherit; color: inherit; background: white; }
        textarea { min-height: 76px; resize: vertical; }
        .fields { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .field { margin-bottom: 12px; }
        button { border: 0; border-radius: 8px; padding: 10px 14px; background: #2459d3; color: white; font-weight: 650; cursor: pointer; }
        button.secondary { padding: 8px 11px; background: #eef3fb; color: #344764; }
        .alert { margin-bottom: 16px; border-radius: 9px; padding: 11px 14px; background: #eaf7ef; color: #17653a; }
        .error { margin-bottom: 16px; border-radius: 9px; padding: 11px 14px; background: #fff0f0; color: #a52c2c; }
        .product-list, .follow-list { display: grid; gap: 12px; }
        .product-row { display: grid; grid-template-columns: minmax(0, 1fr) 190px; gap: 18px; border-top: 1px solid #edf0f5; padding: 14px 0; align-items: center; }
        .product-row:first-child, .follow-row:first-child { border-top: 0; padding-top: 0; }
        .product-name { font-weight: 750; }
        .muted { color: #75829a; font-size: 13px; margin-top: 4px; }
        .price-form { display: flex; gap: 8px; align-items: center; }
        .price-form input { min-width: 0; }
        .follow-row { display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 12px; align-items: center; border-top: 1px solid #edf0f5; padding: 12px 0; }
        .pill { display: inline-block; border-radius: 999px; padding: 4px 9px; background: #edf4ff; color: #315ba1; font-size: 12px; }
        .empty { color: #75829a; font-size: 14px; }
        @media (max-width: 720px) { .grid, .fields { grid-template-columns: 1fr; } .wide { grid-column: auto; } .product-row, .follow-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<header>
    <h1>Price Tracker</h1>
    <p>Products, current prices, and customer follows</p>
</header>
<main>
    @if (session('status'))
        <div class="alert">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <div class="grid">
        <section class="card">
            <h2>Add product</h2>
            <form method="POST" action="{{ route('products.store') }}">
                @csrf
                <div class="field">
                    <label for="name">Name</label>
                    <input id="name" name="name" value="{{ old('name') }}" required maxlength="150">
                </div>
                <div class="field">
                    <label for="description">Description</label>
                    <textarea id="description" name="description">{{ old('description') }}</textarea>
                </div>
                <div class="field">
                    <label for="new-price">Price</label>
                    <input id="new-price" type="number" name="price" min="0" step="0.01" value="{{ old('price') }}" required>
                </div>
                <button type="submit">Add product</button>
            </form>
        </section>

        <section class="card">
            <h2>Follow a product</h2>
            @if ($users->isEmpty() || $products->isEmpty())
                <p class="empty">Add a user and a product before creating a follow.</p>
            @else
                <form method="POST" action="{{ route('subscriptions.store') }}">
                    @csrf
                    <div class="field">
                        <label for="user_id">User</label>
                        <select id="user_id" name="user_id" required>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} — {{ $user->email }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="product_id">Product</label>
                        <select id="product_id" name="product_id" required>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="notification_method">Notify by</label>
                        <select id="notification_method" name="notification_method" required>
                            @foreach ($notificationMethods as $method)
                                <option value="{{ $method->value }}">{{ $method->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit">Save follow</button>
                </form>
            @endif
        </section>

        <section class="card wide">
            <h2>Products and prices</h2>
            @forelse ($products as $product)
                <div class="product-row">
                    <div>
                        <div class="product-name">{{ $product->name }}</div>
                        <div class="muted">{{ $product->description ?: 'No description' }}</div>
                        <div class="muted">Current price: ${{ number_format((float) $product->price, 2) }}</div>
                        <div class="muted">{{ $product->subscriptions->count() }} follower(s)</div>
                    </div>
                    <form class="price-form" method="POST" action="{{ route('products.price.update', $product) }}">
                        @csrf
                        @method('PATCH')
                        <input aria-label="New price" type="number" name="price" min="0" step="0.01" value="{{ $product->price }}" required>
                        <button type="submit">Update</button>
                    </form>
                </div>
            @empty
                <p class="empty">No products yet.</p>
            @endforelse
        </section>

        <section class="card wide">
            <h2>Product follows</h2>
            <div class="follow-list">
                @forelse ($subscriptions as $subscription)
                    <div class="follow-row">
                        <div>{{ $subscription->user->name }}<div class="muted">{{ $subscription->user->email }}</div></div>
                        <div>{{ $subscription->product->name }}</div>
                        <div><span class="pill">{{ $subscription->notification_method->label() }}</span></div>
                        <form method="POST" action="{{ route('subscriptions.destroy', $subscription) }}">
                            @csrf
                            @method('DELETE')
                            <button class="secondary" type="submit">Unfollow</button>
                        </form>
                    </div>
                @empty
                    <p class="empty">No follows yet.</p>
                @endforelse
            </div>
        </section>
    </div>
</main>
</body>
</html>

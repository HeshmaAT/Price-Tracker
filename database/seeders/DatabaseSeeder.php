<?php

namespace Database\Seeders;

use App\Enums\NotificationMethod;
use App\Models\Product;
use App\Models\ProductSubscription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = collect([
            ['name' => 'HeshmaT', 'email' => 'HeshmaT@monstersgate.com', 'password' => '12345678'],
            ['name' => 'Mona Demo', 'email' => 'mona@price-tracker.test', 'password' => 'PriceDemo123!'],
            ['name' => 'Omar Demo', 'email' => 'omar@price-tracker.test', 'password' => 'PriceDemo123!'],
        ])->mapWithKeys(function (array $data) {
            $password = $data['password'];
            unset($data['password']);

            return [$data['email'] => User::query()->updateOrCreate(
                ['email' => $data['email']],
                [...$data, 'password' => Hash::make($password)],
            )];
        });

        $products = collect([
            ['name' => 'Wireless Headphones', 'description' => 'Over-ear Bluetooth headphones with noise cancellation.', 'price' => '89.99'],
            ['name' => 'Mechanical Keyboard', 'description' => 'Compact mechanical keyboard with hot-swappable switches.', 'price' => '119.00'],
            ['name' => 'Smart Watch', 'description' => 'Water-resistant smartwatch with heart-rate tracking.', 'price' => '149.50'],
        ])->mapWithKeys(function (array $data) {
            $name = $data['name'];

            return [$name => Product::query()->updateOrCreate(['name' => $name], $data)];
        });

        $follows = [
            ['user' => 'HeshmaT@monstersgate.com', 'product' => 'Wireless Headphones', 'method' => NotificationMethod::Email],
            ['user' => 'HeshmaT@monstersgate.com', 'product' => 'Smart Watch', 'method' => NotificationMethod::Sms],
            ['user' => 'mona@price-tracker.test', 'product' => 'Wireless Headphones', 'method' => NotificationMethod::Push],
            ['user' => 'mona@price-tracker.test', 'product' => 'Mechanical Keyboard', 'method' => NotificationMethod::Email],
            ['user' => 'omar@price-tracker.test', 'product' => 'Mechanical Keyboard', 'method' => NotificationMethod::Sms],
            ['user' => 'omar@price-tracker.test', 'product' => 'Smart Watch', 'method' => NotificationMethod::Push],
        ];

        foreach ($follows as $follow) {
            ProductSubscription::query()->updateOrCreate(
                [
                    'user_id' => $users[$follow['user']]->id,
                    'product_id' => $products[$follow['product']]->id,
                ],
                ['notification_method' => $follow['method']],
            );
        }
    }
}

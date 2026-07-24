<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customerId = 2;
        $products = Product::where('status', 'published')->get();
        $statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];

        foreach (range(1, 30) as $i) {
            $daysAgo = rand(0, 29);
            $createdAt = Carbon::now()->subDays($daysAgo)->addHours(rand(0, 23))->addMinutes(rand(0, 59));
            $status = $statuses[array_rand($statuses)];
            $itemCount = rand(1, 4);
            $total = 0;
            $items = [];

            $selectedProducts = $products->random(min($itemCount, $products->count()));

            foreach ($selectedProducts as $product) {
                $qty = rand(1, 3);
                $price = $product->price;
                $total += $price * $qty;
                $items[] = [
                'product_id' => $product->id,
                'price' => $price,
                'quantity' => $qty,
            ];
            }

            $address = [
                'line1' => rand(100, 9999) . ' Sample Street',
                'city' => 'New York',
                'state' => 'NY',
                'zip' => rand(10001, 10200),
                'country' => 'US',
            ];

            $paymentMethods = ['airtel_money', 'cod'];
            $paymentMethod = $paymentMethods[array_rand($paymentMethods)];
            $paymentStatus = $paymentMethod === 'airtel_money' && $status === 'pending' ? 'pending' : 'paid';

            $order = Order::create([
                'order_number' => 'ORD-' . $createdAt->format('Ymd') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'user_id' => $customerId,
                'status' => $status,
                'total' => $total,
                'tax_amount' => round($total * 0.08, 2),
                'shipping_amount' => $total > 50 ? 0 : 9.99,
                'discount_amount' => 0,
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
                'payment_phone' => $paymentMethod === 'airtel_money' ? '097' . rand(1000000, 9999999) : null,
                'shipping_address' => json_encode($address),
                'billing_email' => 'john@example.com',
                'billing_phone' => '+1 (555) 123-4567',
                'shipping_method' => 'standard',
                'notes' => rand(0, 1) ? 'Sample order notes.' : null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            foreach ($items as $item) {
                $order->items()->create($item);
            }

            if (in_array($status, ['shipped', 'delivered'])) {
                $order->update(['shipped_at' => $createdAt->copy()->addDay()]);
            }
            if ($status === 'delivered') {
                $order->update(['delivered_at' => $createdAt->copy()->addDays(3)]);
            }
        }
    }
}

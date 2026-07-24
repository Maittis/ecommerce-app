<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@ecommerce.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Test customer
        User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
            'is_active' => true,
            'phone' => '+1 (555) 123-4567',
            'billing_address' => '123 Main Street',
            'shipping_address' => '123 Main Street',
            'city' => 'New York',
            'state' => 'NY',
            'postal_code' => '10001',
            'country' => 'US',
        ]);

        // Categories
        $electronics = Category::create(['name' => 'Electronics', 'slug' => 'electronics', 'sort_order' => 1, 'is_active' => true]);
        $clothing = Category::create(['name' => 'Clothing', 'slug' => 'clothing', 'sort_order' => 2, 'is_active' => true]);
        $home = Category::create(['name' => 'Home & Garden', 'slug' => 'home-garden', 'sort_order' => 3, 'is_active' => true]);
        $sports = Category::create(['name' => 'Sports & Outdoors', 'slug' => 'sports-outdoors', 'sort_order' => 4, 'is_active' => true]);
        $accessories = Category::create(['name' => 'Accessories', 'slug' => 'accessories', 'sort_order' => 5, 'is_active' => true]);

        // Subcategories
        Category::create(['name' => 'Smartphones', 'slug' => 'smartphones', 'parent_id' => $electronics->id, 'sort_order' => 1, 'is_active' => true]);
        Category::create(['name' => 'Laptops', 'slug' => 'laptops', 'parent_id' => $electronics->id, 'sort_order' => 2, 'is_active' => true]);
        Category::create(['name' => 'Headphones', 'slug' => 'headphones', 'parent_id' => $electronics->id, 'sort_order' => 3, 'is_active' => true]);
        Category::create(['name' => 'Men', 'slug' => 'men', 'parent_id' => $clothing->id, 'sort_order' => 1, 'is_active' => true]);
        Category::create(['name' => 'Women', 'slug' => 'women', 'parent_id' => $clothing->id, 'sort_order' => 2, 'is_active' => true]);

        // Sample Products
        $products = [
            ['name' => 'Wireless Bluetooth Headphones', 'price' => 79.99, 'compare_price' => 129.99, 'category_id' => $electronics->id, 'is_featured' => true],
            ['name' => 'Smart Watch Pro', 'price' => 199.99, 'compare_price' => 299.99, 'category_id' => $electronics->id, 'is_featured' => true],
            ['name' => 'Premium Cotton T-Shirt', 'price' => 29.99, 'compare_price' => null, 'category_id' => $clothing->id, 'is_featured' => true],
            ['name' => 'Running Shoes Ultra', 'price' => 89.99, 'compare_price' => 129.99, 'category_id' => $sports->id, 'is_featured' => true],
            ['name' => 'Yoga Mat Premium', 'price' => 39.99, 'compare_price' => null, 'category_id' => $sports->id, 'is_featured' => true],
            ['name' => 'Stainless Steel Water Bottle', 'price' => 24.99, 'compare_price' => null, 'category_id' => $sports->id, 'is_featured' => true],
            ['name' => 'Leather Messenger Bag', 'price' => 149.99, 'compare_price' => 199.99, 'category_id' => $accessories->id, 'is_featured' => true],
            ['name' => 'Sunglasses Aviator', 'price' => 59.99, 'compare_price' => 89.99, 'category_id' => $accessories->id, 'is_featured' => true],
            ['name' => 'Bluetooth Speaker Portable', 'price' => 49.99, 'compare_price' => null, 'category_id' => $electronics->id, 'is_featured' => false],
            ['name' => 'USB-C Hub 7-in-1', 'price' => 34.99, 'compare_price' => null, 'category_id' => $electronics->id, 'is_featured' => false],
            ['name' => 'Denim Jacket Classic', 'price' => 89.99, 'compare_price' => 129.99, 'category_id' => $clothing->id, 'is_featured' => false],
            ['name' => 'Winter Beanie Knit', 'price' => 19.99, 'compare_price' => null, 'category_id' => $clothing->id, 'is_featured' => false],
            ['name' => 'Indoor Plant Pot Set', 'price' => 44.99, 'compare_price' => null, 'category_id' => $home->id, 'is_featured' => true],
            ['name' => 'Scented Candle Collection', 'price' => 35.99, 'compare_price' => null, 'category_id' => $home->id, 'is_featured' => false],
            ['name' => 'Resistance Bands Set', 'price' => 19.99, 'compare_price' => 29.99, 'category_id' => $sports->id, 'is_featured' => false],
            ['name' => 'Wireless Charging Pad', 'price' => 25.99, 'compare_price' => null, 'category_id' => $electronics->id, 'is_featured' => false],
            ['name' => 'Laptop Stand Adjustable', 'price' => 39.99, 'compare_price' => null, 'category_id' => $electronics->id, 'is_featured' => false],
            ['name' => 'Canvas Backpack', 'price' => 54.99, 'compare_price' => null, 'category_id' => $accessories->id, 'is_featured' => false],
            ['name' => 'Leather Wallet RFID', 'price' => 45.99, 'compare_price' => 65.99, 'category_id' => $accessories->id, 'is_featured' => false],
            ['name' => 'Desk Organizer Bamboo', 'price' => 29.99, 'compare_price' => null, 'category_id' => $home->id, 'is_featured' => false],
            ['name' => 'Fitness Tracker Band', 'price' => 69.99, 'compare_price' => 99.99, 'category_id' => $electronics->id, 'is_featured' => false],
            ['name' => 'Hiking Boots Waterproof', 'price' => 129.99, 'compare_price' => 179.99, 'category_id' => $sports->id, 'is_featured' => false],
            ['name' => 'Cashmere Scarf', 'price' => 69.99, 'compare_price' => null, 'category_id' => $clothing->id, 'is_featured' => false],
            ['name' => 'LED Desk Lamp', 'price' => 49.99, 'compare_price' => null, 'category_id' => $home->id, 'is_featured' => false],
        ];

        foreach ($products as $i => $data) {
            $status = $i < 20 ? 'published' : 'draft';
            Product::create(array_merge($data, [
                'sku' => 'SKU-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'slug' => str()->slug($data['name']),
                'description' => "Experience the quality of our {$data['name']}. Crafted with premium materials and designed for lasting performance. Perfect for everyday use.",
                'short_description' => "Premium quality {$data['name']} designed for comfort and durability.",
                'stock_quantity' => rand(10, 100),
                'manage_stock' => true,
                'stock_status' => 'instock',
                'status' => $status,
                'published_at' => $status === 'published' ? now()->subDays(rand(1, 30)) : null,
                'created_by' => 1,
                'weight' => rand(1, 50) / 10,
            ]));
        }

        // Coupons
        Coupon::create([
            'code' => 'WELCOME10',
            'type' => 'percentage',
            'value' => 10,
            'minimum_amount' => 50,
            'usage_limit' => 100,
            'expires_at' => now()->addYear(),
            'is_active' => true,
        ]);

        Coupon::create([
            'code' => 'SAVE20',
            'type' => 'fixed',
            'value' => 20,
            'minimum_amount' => 100,
            'usage_limit' => 50,
            'expires_at' => now()->addMonths(6),
            'is_active' => true,
        ]);

        $this->call(OrderSeeder::class);
    }
}

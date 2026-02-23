<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $electronics = Category::where('name', 'Electronics')->first();
        $clothing = Category::where('name', 'Clothing')->first();

        $products = [
            [
                'name' => 'Wireless Bluetooth Headphones',
                'category_id' => $electronics?->id,
                'price' => 2999,
                'sale_price' => 1999,
                'stock' => 50,
                'is_featured' => true,
                'short_description' => 'Premium sound quality with 30-hour battery life.',
                'description' => 'Experience crystal-clear audio with our premium wireless Bluetooth headphones. Features active noise cancellation, 30-hour battery, and foldable design for portability.',
            ],
            [
                'name' => 'Smart Watch Series X',
                'category_id' => $electronics?->id,
                'price' => 8999,
                'sale_price' => 6499,
                'stock' => 30,
                'is_featured' => true,
                'short_description' => 'Track fitness, receive notifications, and more.',
                'description' => 'Stay connected with the Smart Watch Series X. Monitor your health, receive notifications, and navigate with GPS — all from your wrist.',
            ],
            [
                'name' => 'Men\'s Classic Polo Shirt',
                'category_id' => $clothing?->id,
                'price' => 799,
                'sale_price' => 499,
                'stock' => 100,
                'is_featured' => false,
                'short_description' => 'Comfortable 100% cotton polo shirt.',
                'description' => 'Stay stylish and comfortable in our Men\'s Classic Polo Shirt, crafted from 100% premium cotton. Available in multiple colors.',
            ],
            [
                'name' => 'Women\'s Summer Dress',
                'category_id' => $clothing?->id,
                'price' => 1299,
                'sale_price' => null,
                'stock' => 75,
                'is_featured' => true,
                'short_description' => 'Light and breezy summer dress.',
                'description' => 'Embrace the season with our Women\'s Summer Dress. Made from lightweight breathable fabric, perfect for casual outings.',
            ],
            [
                'name' => 'USB-C Fast Charger 65W',
                'category_id' => $electronics?->id,
                'price' => 1499,
                'sale_price' => 999,
                'stock' => 3, // Low stock
                'is_featured' => false,
                'short_description' => '65W fast charging for laptops, phones, and tablets.',
                'description' => 'Charge all your devices at lightning speed with our 65W USB-C charger. Compatible with all PD-enabled devices.',
            ],
        ];

        foreach ($products as $data) {
            Product::firstOrCreate(
                ['name' => $data['name']],
                array_merge($data, [
                    'slug' => Str::slug($data['name']),
                    'sku' => strtoupper(Str::random(4)) . rand(100, 999),
                    'is_active' => true,
                    'low_stock_threshold' => 5,
                ])
            );
        }
    }
}

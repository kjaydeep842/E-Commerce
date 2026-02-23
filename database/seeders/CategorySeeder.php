<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Electronics', 'sort_order' => 1],
            ['name' => 'Clothing', 'sort_order' => 2],
            ['name' => 'Books', 'sort_order' => 3],
            ['name' => 'Home & Garden', 'sort_order' => 4],
            ['name' => 'Sports', 'sort_order' => 5],
            ['name' => 'Beauty', 'sort_order' => 6],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['name' => $cat['name']],
                array_merge($cat, [
                    'slug' => \Illuminate\Support\Str::slug($cat['name']),
                    'is_active' => true,
                ])
            );
        }
    }
}

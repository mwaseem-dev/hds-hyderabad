<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Mobiles',
                'slug' => 'mobiles',
                'image' => 'categories/category-mobiles.jpg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Mobile Accessories',
                'slug' => 'mobile-accessories',
                'image' => 'categories/category-mobile-accessories.jpg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Grocery & Essentials',
                'slug' => 'grocery-essentials',
                'image' => 'categories/category-grocery-essentials.jpg',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $data) {
            Category::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}

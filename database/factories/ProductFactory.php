<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Sample Item '.fake()->unique()->words(3, true);

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Product::generateUniqueSlug($name),
            'description' => fake()->paragraph(),
            'price' => fake()->randomFloat(2, 500, 50000),
            'image' => null,
            'in_stock' => true,
            'is_active' => true,
        ];
    }
}

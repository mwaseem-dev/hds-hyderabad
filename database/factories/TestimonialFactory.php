<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Sample: '.fake()->name(),
            'role' => fake()->randomElement(['Resident, Latifabad', 'Doctor, Qasimabad', 'Local Business Owner', null]),
            'message' => fake()->paragraph(2),
            'rating' => fake()->numberBetween(4, 5),
            'is_active' => true,
        ];
    }
}

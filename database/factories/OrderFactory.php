<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $hyderabadShops = [
            'Imtiaz Super Market (Auto Bhan Road)',
            'Bombay Bakery (Saddar)',
            'Al-Rahim Medical Store (Civil Hospital Road)',
            'Cafe George (Saddar)',
            'Sindh Super Store (Latifabad Unit 7)',
            'Bhangar Sweets (Shahi Bazaar)',
            'Dawood Mart (Qasimabad)',
            'City Bakery (Latifabad Unit 8)',
        ];

        $hyderabadAreas = [
            'House 42, Block C, Latifabad Unit 6, Hyderabad',
            'Flat 302, Al-Mustafa Heights, Qasimabad Phase 1, Hyderabad',
            'Bungalow 18, Auto Bhan Road, near Boulevard Mall, Hyderabad',
            'Shop 5, Resham Bazaar, Saddar, Hyderabad',
            'House 12-B, Citizen Colony, Hyderabad',
            'Gul Centre, Thandi Sarak, Hyderabad',
            'Wapda Town, Phase 2, Jamshoro Road, Hyderabad',
        ];

        $sampleItems = [
            '1x Bombay Bakery Coffee Cake, 2x Chicken Patties',
            'Panadol Extra (2 strips), Augmentin 625mg (1 pack), Disprin',
            '2kg Rice (Basmati), 1L Olpers Milk, 1 Dozen Eggs, 1kg Sugar',
            '1x Large Chicken Tikka Pizza, 1x 1.5L Coke',
            'Important legal file envelope (handle with care)',
            '1kg Mixed Mithai box gift wrapped with greeting card',
        ];

        return [
            'name' => fake()->name(),
            'phone' => '03'.fake()->numerify('##-#######'),
            'pickup_shop' => fake()->randomElement($hyderabadShops),
            'items' => fake()->randomElement($sampleItems),
            'address' => fake()->randomElement($hyderabadAreas),
            'status' => fake()->randomElement(OrderStatus::cases()),
            'delivery_charge' => fake()->randomElement([150.00, 200.00, 250.00, 300.00, 350.00]),
        ];
    }

    /**
     * Pending order state.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OrderStatus::Pending,
            'delivery_charge' => null,
        ]);
    }

    /**
     * Delivered order state.
     */
    public function delivered(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OrderStatus::Delivered,
            'delivery_charge' => 200.00,
        ]);
    }
}

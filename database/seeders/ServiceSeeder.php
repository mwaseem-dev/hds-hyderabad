<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'title' => 'Shop & Mart Delivery',
                'description' => 'Need groceries from Imtiaz, a cake from Bombay Bakery, or medicines from the pharmacy? Tell us what you need and from where—our riders buy it and deliver straight to your doorstep.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Parcels & Documents',
                'description' => 'Send gifts, urgent documents, keys, forgotten items, or parcels anywhere across Hyderabad with fast, secure, hand-to-hand delivery.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Business Delivery Support',
                'description' => 'Designed for Hyderabad shops, bakeries, boutique stores, and online sellers who need a reliable, on-demand rider fleet to fulfill customer orders.',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['title' => $service['title']],
                $service
            );
        }
    }
}

<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $demoOrders = [
            [
                'name' => 'Kashif Ahmed',
                'phone' => '0300-1234567',
                'pickup_shop' => 'Bombay Bakery (Saddar)',
                'items' => '1x Famous Coffee Cake, 2x Chicken Patties',
                'address' => 'House 42, Block D, Latifabad Unit 6, Hyderabad',
                'status' => OrderStatus::Pending,
                'delivery_charge' => null,
            ],
            [
                'name' => 'Ayesha Khan',
                'phone' => '0333-2345678',
                'pickup_shop' => 'Al-Rahim Medical Store (Civil Hospital Road)',
                'items' => 'Augmentin 625mg (1 pack), Panadol Extra (2 strips), ORS (5 sachets)',
                'address' => 'Flat 401, Al-Mustafa Heights, Qasimabad Phase 1, Hyderabad',
                'status' => OrderStatus::Confirmed,
                'delivery_charge' => 200.00,
            ],
            [
                'name' => 'Bilal Sheikh',
                'phone' => '0312-3456789',
                'pickup_shop' => 'Imtiaz Super Market (Auto Bhan Road)',
                'items' => '5kg Basmati Rice, 2L Dalda Cooking Oil, 1kg Sugar, 1 Dozen Eggs',
                'address' => 'Bungalow 18, Citizen Colony, Hyderabad',
                'status' => OrderStatus::Delivered,
                'delivery_charge' => 250.00,
            ],
            [
                'name' => 'Mariam Baloch',
                'phone' => '0321-4567890',
                'pickup_shop' => 'Cafe George (Saddar)',
                'items' => '2x Club Sandwiches, 2x Cold Coffees',
                'address' => 'House 112, Latifabad Unit 2, Hyderabad',
                'status' => OrderStatus::Delivered,
                'delivery_charge' => 220.00,
            ],
            [
                'name' => 'Tariq Mansoor',
                'phone' => '0301-5678901',
                'pickup_shop' => 'Bhangar Sweets (Shahi Bazaar)',
                'items' => '1kg Special Gulab Jamun, 1kg Barfi (Gift Pack)',
                'address' => 'Street 7, Near Eidgah, Saddar, Hyderabad',
                'status' => OrderStatus::Pending,
                'delivery_charge' => null,
            ],
            [
                'name' => 'Zainab Solangi',
                'phone' => '0345-6789012',
                'pickup_shop' => 'City Bakery (Latifabad Unit 8)',
                'items' => '1x Chocolate Fudge Cake (2 pounds), 6x Cream Rolls',
                'address' => 'House 88, Block C, Latifabad Unit 8, Hyderabad',
                'status' => OrderStatus::Confirmed,
                'delivery_charge' => 150.00,
            ],
            [
                'name' => 'Owais Memon',
                'phone' => '0315-7890123',
                'pickup_shop' => 'Dawood Mart (Qasimabad)',
                'items' => 'Fresh Dairy Milk 3L, Bread Large, Butter 200g',
                'address' => 'Ali Palace, Phase 2, Qasimabad, Hyderabad',
                'status' => OrderStatus::Delivered,
                'delivery_charge' => 180.00,
            ],
            [
                'name' => 'Hina Siddiqui',
                'phone' => '0302-8901234',
                'pickup_shop' => 'Resham Bazaar Cloth Market',
                'items' => 'Parcel containing stitched Eid suit from Master Tailor',
                'address' => 'House 15, Thandi Sarak, Hyderabad',
                'status' => OrderStatus::Delivered,
                'delivery_charge' => 200.00,
            ],
            [
                'name' => 'Hamza Chandio',
                'phone' => '0334-9012345',
                'pickup_shop' => 'Sindh Super Store (Latifabad Unit 7)',
                'items' => 'Kitchen household cleaning items, detergents, hand soaps',
                'address' => 'House 204, Latifabad Unit 11, Hyderabad',
                'status' => OrderStatus::Cancelled,
                'delivery_charge' => null,
            ],
            [
                'name' => 'Naveed Jamali',
                'phone' => '0313-0123456',
                'pickup_shop' => 'Wapda Town Pharmacy (Jamshoro Road)',
                'items' => 'Blood pressure monitor cuffs & prescribed medicine',
                'address' => 'Bungalow 55, Wapda Town Phase 1, Hyderabad',
                'status' => OrderStatus::Pending,
                'delivery_charge' => null,
            ],
        ];

        foreach ($demoOrders as $order) {
            Order::create($order);
        }
    }
}

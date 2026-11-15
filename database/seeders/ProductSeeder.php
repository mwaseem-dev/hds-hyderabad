<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Note: All product names are generic samples and prices are marked as demo values
     * per project guidelines. Sample images are stored locally in storage/app/public/products.
     */
    public function run(): void
    {
        $mobiles = Category::where('slug', 'mobiles')->first();
        $accessories = Category::where('slug', 'mobile-accessories')->first();
        $grocery = Category::where('slug', 'grocery-essentials')->first();

        $products = [
            // Mobiles
            [
                'category_id' => $mobiles->id,
                'name' => 'Sample Smartphone 128GB (Demo)',
                'slug' => 'sample-smartphone-128gb-demo',
                'description' => 'Demo specifications: 6.5-inch display, 128GB storage, 6GB RAM, dual SIM, 5000mAh battery. Sample catalog item for demo purposes.',
                'price' => 35000.00, // Demo value
                'image' => 'products/sample-smartphone-128gb-demo.jpg',
                'in_stock' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $mobiles->id,
                'name' => 'Sample Smartphone 256GB Pro (Demo)',
                'slug' => 'sample-smartphone-256gb-pro-demo',
                'description' => 'Demo specifications: 6.7-inch AMOLED 120Hz display, 256GB storage, 8GB RAM, triple camera setup with fast charging support. Sample catalog item.',
                'price' => 52000.00, // Demo value
                'image' => 'products/sample-smartphone-256gb-pro-demo.jpg',
                'in_stock' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $mobiles->id,
                'name' => 'Sample Budget Phone 64GB (Demo)',
                'slug' => 'sample-budget-phone-64gb-demo',
                'description' => 'Demo specifications: Reliable everyday device with 64GB storage, long battery life, clear speaker, and durable design. Sample catalog item.',
                'price' => 24000.00, // Demo value
                'image' => 'products/sample-budget-phone-64gb-demo.jpg',
                'in_stock' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $mobiles->id,
                'name' => 'Sample Flagship Edition (Demo)',
                'slug' => 'sample-flagship-edition-demo',
                'description' => 'Demo specifications: Premium aluminum frame, high-resolution optics, wireless charging. Price on request for special imports. Currently out of stock.',
                'price' => null, // Demonstrates "Price on request"
                'image' => 'products/sample-flagship-edition-demo.jpg',
                'in_stock' => false, // Demonstrates out of stock state
                'is_active' => true,
            ],

            // Mobile Accessories
            [
                'category_id' => $accessories->id,
                'name' => 'Sample Fast Charger 20W (Demo)',
                'slug' => 'sample-fast-charger-20w-demo',
                'description' => 'Demo accessory: Compact 20W USB-C PD power adapter compatible with most modern smartphones. Overheat protection built in.',
                'price' => 2500.00, // Demo value
                'image' => 'products/sample-fast-charger-20w-demo.jpg',
                'in_stock' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $accessories->id,
                'name' => 'Sample Power Bank 10000mAh (Demo)',
                'slug' => 'sample-power-bank-10000mah-demo',
                'description' => 'Demo accessory: Slim portable backup battery with dual output ports, LED status indicator, and airline-approved capacity.',
                'price' => 3800.00, // Demo value
                'image' => 'products/sample-power-bank-10000mah-demo.jpg',
                'in_stock' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $accessories->id,
                'name' => 'Sample Wireless Earbuds TWS (Demo)',
                'slug' => 'sample-wireless-earbuds-tws-demo',
                'description' => 'Demo accessory: True wireless stereo earbuds with environmental noise cancellation mic, IPX4 splash resistance, and 24h total playtime.',
                'price' => 4200.00, // Demo value
                'image' => 'products/sample-wireless-earbuds-tws-demo.jpg',
                'in_stock' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $accessories->id,
                'name' => 'Sample Type-C Braided Cable (Demo)',
                'slug' => 'sample-type-c-braided-cable-demo',
                'description' => 'Demo accessory: 1.2-meter nylon braided fast charging and data sync cable. Reinforced connectors prevent bending damage.',
                'price' => 850.00, // Demo value
                'image' => 'products/sample-type-c-braided-cable-demo.jpg',
                'in_stock' => true,
                'is_active' => true,
            ],

            // Grocery & Essentials
            [
                'category_id' => $grocery->id,
                'name' => 'Sample Basmati Rice 5kg Bag (Demo)',
                'slug' => 'sample-basmati-rice-5kg-bag-demo',
                'description' => 'Demo grocery item: Long-grain aromatic basmati rice, thoroughly cleaned and packed. Sourced directly from local Hyderabad distribution.',
                'price' => 1750.00, // Demo value
                'image' => 'products/sample-basmati-rice-5kg-bag-demo.jpg',
                'in_stock' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $grocery->id,
                'name' => 'Sample Cooking Oil 5L Tin (Demo)',
                'slug' => 'sample-cooking-oil-5l-tin-demo',
                'description' => 'Demo grocery item: Premium refined cooking oil fortified with Vitamins A & D in a tamper-evident 5-liter container.',
                'price' => 2600.00, // Demo value
                'image' => 'products/sample-cooking-oil-5l-tin-demo.jpg',
                'in_stock' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $grocery->id,
                'name' => 'Sample Fresh Bakery Cake 1-Pound (Demo)',
                'slug' => 'sample-fresh-bakery-cake-1-pound-demo',
                'description' => 'Demo grocery item: Freshly baked artisan cake from top Hyderabad bakeries. Price varies based on daily fresh flavor selection.',
                'price' => null, // Demonstrates "Price on request"
                'image' => 'products/sample-fresh-bakery-cake-1-pound-demo.jpg',
                'in_stock' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $grocery->id,
                'name' => 'Sample Dairy Milk Powder Pack (Demo)',
                'slug' => 'sample-dairy-milk-powder-pack-demo',
                'description' => 'Demo grocery item: Family economy pack instant full-cream milk powder suitable for tea, coffee, and daily cooking.',
                'price' => 1450.00, // Demo value
                'image' => 'products/sample-dairy-milk-powder-pack-demo.jpg',
                'in_stock' => true,
                'is_active' => true,
            ],
        ];

        foreach ($products as $data) {
            Product::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            SettingSeeder::class,
            ServiceSeeder::class,
            TestimonialSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
        ]);

        if (app()->environment('local')) {
            $this->call(OrderSeeder::class);
        }
    }
}

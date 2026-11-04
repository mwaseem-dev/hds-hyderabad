<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Credentials are read from config('hds.admin'), which pulls from .env.
     * IMPORTANT: Change ADMIN_PASSWORD in .env before deploying to production!
     */
    public function run(): void
    {
        $adminName = config('hds.admin.name', 'HDS Admin');
        $adminEmail = config('hds.admin.email', 'admin@hdshyderabad.com');
        $adminPassword = config('hds.admin.password', 'password');

        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => $adminName,
                'password' => Hash::make($adminPassword),
                'email_verified_at' => now(),
            ]
        );
    }
}

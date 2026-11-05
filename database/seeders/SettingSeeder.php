<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Uses firstOrCreate so existing admin edits are never overwritten.
     */
    public function run(): void
    {
        $keys = config('settings.keys', []);

        foreach ($keys as $key => $definition) {
            Setting::firstOrCreate(
                ['key' => $key],
                ['value' => $definition['default'] ?? null]
            );
        }
    }
}

<?php

namespace Tests\Feature;

use App\Models\Setting;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingHelperTest extends TestCase
{
    use RefreshDatabase;

    public function test_setting_returns_passed_default_when_key_does_not_exist(): void
    {
        $this->assertSame('custom_default', setting('non_existent_key', 'custom_default'));
        $this->assertNull(setting('another_missing_key'));
    }

    public function test_setting_returns_database_value_when_key_exists(): void
    {
        Setting::create([
            'key' => 'site_name',
            'value' => 'HDS Quick Delivery',
        ]);

        $this->assertSame('HDS Quick Delivery', setting('site_name', 'Fallback'));
    }

    public function test_setting_preserves_intentionally_empty_string_without_falling_back(): void
    {
        // An existing key with empty string must NOT fall back to default
        Setting::create([
            'key' => 'announcement_text',
            'value' => '',
        ]);

        $this->assertSame('', setting('announcement_text', 'Default Announcement'));
    }

    public function test_setting_cache_is_invalidated_when_setting_is_updated(): void
    {
        $setting = Setting::create([
            'key' => 'phone',
            'value' => '+92 300 1111111',
        ]);

        $this->assertSame('+92 300 1111111', setting('phone'));

        $setting->update(['value' => '+92 300 9999999']);

        $this->assertSame('+92 300 9999999', setting('phone'));
    }

    public function test_setting_rendered_replaces_placeholders(): void
    {
        Setting::create([
            'key' => 'site_name',
            'value' => 'HDS Hyderabad',
        ]);

        Setting::create([
            'key' => 'footer_copyright',
            'value' => '© {year} {site_name}. All rights reserved.',
        ]);

        $rendered = setting_rendered('footer_copyright');
        $expectedYear = date('Y');

        $this->assertSame("© {$expectedYear} HDS Hyderabad. All rights reserved.", $rendered);
    }

    public function test_setting_seeder_is_idempotent_and_uses_first_or_create(): void
    {
        // Seed once
        $this->seed(SettingSeeder::class);

        $siteNameKey = Setting::where('key', 'site_name')->first();
        $this->assertNotNull($siteNameKey);
        $this->assertSame('HDS Hyderabad', $siteNameKey->value);

        // Admin modifies site_name
        $siteNameKey->update(['value' => 'HDS Custom Name']);

        // Seed again
        $this->seed(SettingSeeder::class);

        // Value must NOT be overwritten
        $siteNameKey->refresh();
        $this->assertSame('HDS Custom Name', $siteNameKey->value);
    }

    public function test_normalize_whatsapp_helper(): void
    {
        $this->assertSame('923001234567', Setting::normalizeWhatsApp('+923001234567'));
        $this->assertSame('923001234567', Setting::normalizeWhatsApp('00923001234567'));
        $this->assertSame('923001234567', Setting::normalizeWhatsApp('0300 1234567'));
        $this->assertSame('923001234567', Setting::normalizeWhatsApp('0300-1234567'));
        $this->assertSame('923001234567', Setting::normalizeWhatsApp('+92 300 1234567'));
        $this->assertNull(Setting::normalizeWhatsApp(null));
    }
}

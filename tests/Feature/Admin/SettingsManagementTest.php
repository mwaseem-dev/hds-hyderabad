<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SettingsManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
        $this->seed(SettingSeeder::class);
    }

    public function test_guests_cannot_access_settings(): void
    {
        $this->get(route('admin.settings.edit'))
            ->assertRedirect(route('login'));

        $this->put(route('admin.settings.update'), [])
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_view_settings_form(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSeeText('Site Settings & Content')
            ->assertSeeText('Business Details & Contact Info');
    }

    public function test_validation_rejects_missing_required_fields(): void
    {
        $response = $this->actingAs($this->admin)
            ->put(route('admin.settings.update'), [
                'site_name' => '',
                'phone' => '',
                'whatsapp' => '',
            ]);

        $response->assertSessionHasErrors(['site_name', 'phone', 'whatsapp']);
    }

    public function test_validation_rejects_non_https_facebook_url(): void
    {
        $response = $this->actingAs($this->admin)
            ->put(route('admin.settings.update'), [
                'site_name' => 'HDS Hyderabad',
                'phone' => '+92 300 1234567',
                'whatsapp' => '03001234567',
                'facebook_url' => 'http://insecure-facebook.com/hds',
            ]);

        $response->assertSessionHasErrors(['facebook_url']);
    }

    public function test_validation_rejects_excessive_meta_lengths(): void
    {
        $response = $this->actingAs($this->admin)
            ->put(route('admin.settings.update'), [
                'site_name' => 'HDS Hyderabad',
                'phone' => '+92 300 1234567',
                'whatsapp' => '03001234567',
                'meta_title' => str_repeat('A', 61),
                'meta_description' => str_repeat('B', 161),
            ]);

        $response->assertSessionHasErrors(['meta_title', 'meta_description']);
    }

    public function test_admin_can_update_settings_and_whatsapp_is_normalized(): void
    {
        $response = $this->actingAs($this->admin)
            ->put(route('admin.settings.update'), [
                'site_name' => 'HDS Express Hyderabad',
                'site_tagline' => 'Fastest Deliveries in Town',
                'phone' => '+92 300 9999999',
                'whatsapp' => '0300-9999999', // should normalize to 923009999999
                'facebook_url' => 'https://www.facebook.com/hdsexpress',
                'show_completed_orders_stat' => '1',
            ]);

        $response->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHas('success');

        $this->assertSame('HDS Express Hyderabad', setting('site_name'));
        $this->assertSame('Fastest Deliveries in Town', setting('site_tagline'));
        $this->assertSame('+92 300 9999999', setting('phone'));
        $this->assertSame('923009999999', setting('whatsapp'));
        $this->assertSame('https://www.facebook.com/hdsexpress', setting('facebook_url'));
        $this->assertSame('1', setting('show_completed_orders_stat'));
    }

    public function test_admin_can_upload_and_replace_logo_with_old_file_cleanup(): void
    {
        Storage::fake('public');

        // First upload
        $logo1 = UploadedFile::fake()->create('logo1.png', 100, 'image/png');

        $this->actingAs($this->admin)
            ->put(route('admin.settings.update'), [
                'site_name' => 'HDS Hyderabad',
                'phone' => '+92 300 1234567',
                'whatsapp' => '03001234567',
                'logo' => $logo1,
            ])
            ->assertSessionHasNoErrors();

        $path1 = setting('logo_image');
        $this->assertNotNull($path1);
        Storage::disk('public')->assertExists($path1);

        // Upload replacement
        $logo2 = UploadedFile::fake()->create('logo2.png', 150, 'image/png');

        $this->actingAs($this->admin)
            ->put(route('admin.settings.update'), [
                'site_name' => 'HDS Hyderabad',
                'phone' => '+92 300 1234567',
                'whatsapp' => '03001234567',
                'logo' => $logo2,
            ])
            ->assertSessionHasNoErrors();

        $path2 = setting('logo_image');
        $this->assertNotEquals($path1, $path2);
        Storage::disk('public')->assertExists($path2);
        Storage::disk('public')->assertMissing($path1);

        // Remove logo
        $this->actingAs($this->admin)
            ->put(route('admin.settings.update'), [
                'site_name' => 'HDS Hyderabad',
                'phone' => '+92 300 1234567',
                'whatsapp' => '03001234567',
                'remove_logo' => '1',
            ])
            ->assertSessionHasNoErrors();

        $this->assertNull(setting('logo_image'));
        Storage::disk('public')->assertMissing($path2);
    }

    public function test_validation_rejects_unnormalizable_phone_number(): void
    {
        $response = $this->actingAs($this->admin)
            ->put(route('admin.settings.update'), [
                'site_name' => 'HDS Hyderabad',
                'phone' => '12345',
                'whatsapp' => '03001234567',
            ]);

        $response->assertSessionHasErrors(['phone']);
    }
}

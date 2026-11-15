<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicDynamicViewsTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Setting::clearCache();
        parent::tearDown();
    }

    public function test_public_pages_render_dynamic_settings_content(): void
    {
        Setting::setMany([
            'site_name' => 'Custom Delivery Fleet',
            'phone' => '+92 333 7654321',
            'whatsapp' => '923337654321',
            'announcement_text' => 'Special Ramadan Dispatch Timings Active',
            'hero_badge' => '⚡ Hyderabad Speed Service',
            'hero_headline' => 'Fastest Doorstep Delivery in Sindh',
            'hero_subheadline' => 'From any shop or bazaar to your doorstep in record time.',
            'hero_payment_note' => 'COD & JazzCash Supported',
            'about_headline' => 'About Our Custom Fleet',
            'about_story_title' => 'Revolutionizing Hyderabad Deliveries',
            'pricing_explanation' => 'All delivery fares are pre-agreed with customer dispatch.',
            'address' => 'Unit 8, Latifabad, Hyderabad',
        ]);

        // Home Page
        $homeResponse = $this->get('/');
        $homeResponse->assertOk();
        $homeResponse->assertSee('Custom Delivery Fleet');
        $homeResponse->assertSee('+92 333 7654321');
        $homeResponse->assertSee('Special Ramadan Dispatch Timings Active');
        $homeResponse->assertSee('⚡ Hyderabad Speed Service');
        $homeResponse->assertSee('Fastest Doorstep Delivery in Sindh');
        $homeResponse->assertSee('From any shop or bazaar to your doorstep in record time.');
        $homeResponse->assertSee('COD & JazzCash Supported');

        // About Page
        $aboutResponse = $this->get('/about');
        $aboutResponse->assertOk();
        $aboutResponse->assertSee('About Our Custom Fleet');
        $aboutResponse->assertSee('Revolutionizing Hyderabad Deliveries');

        // Contact Page
        $contactResponse = $this->get('/contact');
        $contactResponse->assertOk();
        $contactResponse->assertSee('+92 333 7654321');
        $contactResponse->assertSee('923337654321');
        $contactResponse->assertSee('Unit 8, Latifabad, Hyderabad');

        // Services Page
        $servicesResponse = $this->get('/services');
        $servicesResponse->assertOk();
        $servicesResponse->assertSee('All delivery fares are pre-agreed with customer dispatch.');
    }

    public function test_empty_announcement_text_hides_top_banner(): void
    {
        Setting::set('announcement_text', '');

        $response = $this->get('/');
        $response->assertOk();
        $response->assertDontSee('Serving All Hyderabad & Surrounding Areas');
    }

    public function test_public_completed_deliveries_stat_is_controlled_by_toggle_and_positive_count(): void
    {
        // 1. Toggle OFF, with delivered orders -> should NOT display stat
        Setting::set('show_completed_orders_stat', '0');
        Order::factory()->count(5)->delivered()->create();

        $response = $this->get('/');
        $response->assertOk();
        $response->assertDontSee('deliveries completed');

        // 2. Toggle ON, but ZERO delivered orders -> should NOT display stat
        Setting::set('show_completed_orders_stat', '1');
        Order::query()->delete();

        $response = $this->get('/');
        $response->assertOk();
        $response->assertDontSee('deliveries completed');

        // 3. Toggle ON, with 4 delivered orders -> should display "4 deliveries completed"
        Order::factory()->count(4)->delivered()->create();

        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('4 deliveries completed');
    }

    public function test_custom_logo_is_rendered_when_present_and_fallback_when_absent(): void
    {
        // Absence of logo -> renders fallback monogram "HDSH" per approved design system
        Setting::set('logo_image', null);
        Setting::set('site_name', 'HDS Hyderabad');

        $responseWithoutLogo = $this->get('/');
        $responseWithoutLogo->assertOk();
        $responseWithoutLogo->assertSee('HDSH</span>', false);

        // Upload custom logo to public disk
        Storage::fake('public');
        $file = UploadedFile::fake()->create('custom_brand_logo.png', 100, 'image/png');
        $path = $file->store('logos', 'public');
        Setting::set('logo_image', $path);

        $responseWithLogo = $this->get('/');
        $responseWithLogo->assertOk();
        $responseWithLogo->assertSee(Storage::disk('public')->url($path));
    }

    public function test_dynamic_testimonial_ratings_and_roles_are_displayed(): void
    {
        Testimonial::factory()->create([
            'name' => 'Khadija Bibi',
            'role' => 'Qasimabad Resident',
            'message' => 'Ordered medicines at midnight and received them in 25 minutes.',
            'rating' => 4,
            'is_active' => true,
        ]);

        Testimonial::factory()->create([
            'name' => 'Tariq Mansoor',
            'role' => null,
            'message' => 'Very dependable delivery team in Saddar.',
            'rating' => 5,
            'is_active' => true,
        ]);

        $response = $this->get('/');
        $response->assertOk();
        $response->assertSeeText('Khadija Bibi');
        $response->assertSeeText('Qasimabad Resident');
        $response->assertSeeText('Ordered medicines at midnight and received them in 25 minutes.');
        $response->assertSeeText('Tariq Mansoor');
        $response->assertSeeText('Very dependable delivery team in Saddar.');
    }

    public function test_empty_string_settings_hide_blocks_gracefully(): void
    {
        Setting::setMany([
            'about_promise_1_title' => '',
            'about_promise_1_desc' => '',
            'pricing_explanation' => '',
        ]);

        $aboutResponse = $this->get('/about');
        $aboutResponse->assertOk();
        $aboutResponse->assertDontSee('Same-Day Speed');

        $servicesResponse = $this->get('/services');
        $servicesResponse->assertOk();
        $servicesResponse->assertDontSee('How Delivery Charges are Calculated');
    }

    public function test_multiline_story_body_is_safely_rendered_with_nl2br_and_escaped(): void
    {
        $safeStory = "Started in 2024 with 2 riders.\n<script>alert('xss')</script>\nNow serving all Hyderabad.";
        Setting::set('about_story_body', $safeStory);

        $response = $this->get('/about');
        $response->assertOk();
        // Escaped HTML tags:
        $response->assertDontSee('<script>alert(\'xss\')</script>', false);
        $response->assertSee('&lt;script&gt;alert(&#039;xss&#039;)&lt;/script&gt;', false);
        // Preserves linebreaks:
        $response->assertSee('<br />', false);
    }
}

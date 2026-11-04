<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_with_headline_and_sections(): void
    {
        Service::factory()->create([
            'title' => 'Shop & Mart Delivery',
            'is_active' => true,
        ]);

        Testimonial::factory()->create([
            'name' => 'Sample: Ali Raza',
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Anything from any shop');
        $response->assertSee('delivered');
        $response->assertSee('Order Now');
        $response->assertSee('Delivery Order Form');
        $response->assertSee('Shop & Mart Delivery');
        $response->assertSee('How HDS Hyderabad Works');
        $response->assertSee('Ali Raza');
        $response->assertSee('Sample');
        $response->assertSee('Hours & Contact Details', false);
    }

    public function test_about_page_renders_successfully(): void
    {
        $response = $this->get('/about');

        $response->assertStatus(200);
        $response->assertSee('About HDS Hyderabad');
    }

    public function test_services_page_renders_with_active_services(): void
    {
        Service::factory()->create([
            'title' => 'Express Courier Service',
            'is_active' => true,
        ]);

        $response = $this->get('/services');

        $response->assertStatus(200);
        $response->assertSee('Express Courier Service');
    }

    public function test_contact_page_renders_with_hours_and_map_placeholder(): void
    {
        $response = $this->get('/contact');

        $response->assertStatus(200);
        $response->assertSee('Business Schedule');
        $response->assertSee('Map Coming Soon — Serving All Hyderabad City');
    }
}

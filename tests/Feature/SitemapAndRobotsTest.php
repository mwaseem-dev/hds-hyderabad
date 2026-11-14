<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapAndRobotsTest extends TestCase
{
    use RefreshDatabase;

    public function test_robots_txt_returns_plain_text_and_disallows_admin_and_login(): void
    {
        config(['app.url' => 'https://hdshyderabad.com']);

        $response = $this->get('/robots.txt');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $response->assertSee('User-agent: *');
        $response->assertSee('Disallow: /admin');
        $response->assertSee('Disallow: /login');
        $response->assertSee('Sitemap: https://hdshyderabad.com/sitemap.xml');
    }

    public function test_sitemap_xml_returns_application_xml_with_static_and_active_content(): void
    {
        $activeCategory = Category::factory()->create([
            'name' => 'Active Category',
            'slug' => 'active-category',
            'is_active' => true,
        ]);

        $inactiveCategory = Category::factory()->create([
            'name' => 'Inactive Category',
            'slug' => 'inactive-category',
            'is_active' => false,
        ]);

        $activeProductInActiveCategory = Product::factory()->create([
            'category_id' => $activeCategory->id,
            'name' => 'Active Product 1',
            'slug' => 'active-product-1',
            'is_active' => true,
        ]);

        $inactiveProductInActiveCategory = Product::factory()->create([
            'category_id' => $activeCategory->id,
            'name' => 'Inactive Product',
            'slug' => 'inactive-product',
            'is_active' => false,
        ]);

        $activeProductInInactiveCategory = Product::factory()->create([
            'category_id' => $inactiveCategory->id,
            'name' => 'Orphaned Active Product',
            'slug' => 'orphaned-active-product',
            'is_active' => true,
        ]);

        config(['app.url' => 'https://hdshyderabad.com']);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml');

        // Static routes
        $response->assertSee('https://hdshyderabad.com/');
        $response->assertSee('https://hdshyderabad.com/about');
        $response->assertSee('https://hdshyderabad.com/services');
        $response->assertSee('https://hdshyderabad.com/contact');
        $response->assertSee('https://hdshyderabad.com/shop');

        // Active category and active product inside active category must appear
        $response->assertSee('https://hdshyderabad.com/shop/category/active-category');
        $response->assertSee('https://hdshyderabad.com/shop/active-product-1');

        // Inactive items or items under inactive categories must NOT appear
        $response->assertDontSee('https://hdshyderabad.com/shop/category/inactive-category');
        $response->assertDontSee('https://hdshyderabad.com/shop/inactive-product');
        $response->assertDontSee('https://hdshyderabad.com/shop/orphaned-active-product');
    }
}

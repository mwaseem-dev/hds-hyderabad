<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_shop_index_renders_with_active_categories_and_products(): void
    {
        $category = Category::factory()->create([
            'name' => 'Mobile Phones',
            'slug' => 'mobile-phones',
            'is_active' => true,
        ]);

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Sample Phone 128GB',
            'slug' => 'sample-phone-128gb',
            'price' => 35000.00,
            'is_active' => true,
            'in_stock' => true,
        ]);

        $response = $this->get('/shop');

        $response->assertStatus(200);
        $response->assertSee('Browse Products & Essentials');
        $response->assertSee('Mobile Phones');
        $response->assertSee('Sample Phone 128GB');
        $response->assertSee('Rs. 35,000.00');
        $response->assertSee('Order on WhatsApp');
    }

    public function test_category_filter_displays_matching_products(): void
    {
        $cat1 = Category::factory()->create(['name' => 'Mobiles', 'slug' => 'mobiles', 'is_active' => true]);
        $cat2 = Category::factory()->create(['name' => 'Grocery', 'slug' => 'grocery', 'is_active' => true]);

        $product1 = Product::factory()->create([
            'category_id' => $cat1->id,
            'name' => 'Sample Phone X',
            'is_active' => true,
        ]);
        $product2 = Product::factory()->create([
            'category_id' => $cat2->id,
            'name' => 'Sample Cooking Oil',
            'is_active' => true,
        ]);

        $response = $this->get('/shop/category/mobiles');

        $response->assertStatus(200);
        $response->assertSee('Sample Phone X');
        $response->assertDontSee('Sample Cooking Oil');
    }

    public function test_inactive_category_returns_404(): void
    {
        $inactiveCategory = Category::factory()->create([
            'slug' => 'inactive-category',
            'is_active' => false,
        ]);

        $response = $this->get('/shop/category/inactive-category');

        $response->assertStatus(404);
    }

    public function test_product_detail_page_renders_with_whatsapp_button(): void
    {
        $category = Category::factory()->create(['is_active' => true]);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Sample Wireless Earbuds',
            'slug' => 'sample-wireless-earbuds',
            'price' => 4500.00,
            'is_active' => true,
            'in_stock' => true,
        ]);

        $response = $this->get('/shop/sample-wireless-earbuds');

        $response->assertStatus(200);
        $response->assertSee('Sample Wireless Earbuds');
        $response->assertSee('Rs. 4,500.00');
        $response->assertSee('Order on WhatsApp');

        $expectedMessage = 'Hello, I want to order: Sample Wireless Earbuds (Rs. 4,500.00). Please confirm availability and delivery charge.';
        $response->assertSee(rawurlencode($expectedMessage));
    }

    public function test_inactive_product_returns_404(): void
    {
        $category = Category::factory()->create(['is_active' => true]);
        $inactiveProduct = Product::factory()->create([
            'category_id' => $category->id,
            'slug' => 'hidden-product',
            'is_active' => false,
        ]);

        $response = $this->get('/shop/hidden-product');

        $response->assertStatus(404);
    }

    public function test_product_with_inactive_category_is_hidden_from_public_and_returns_404(): void
    {
        $inactiveCategory = Category::factory()->create([
            'slug' => 'hidden-cat',
            'is_active' => false,
        ]);

        $product = Product::factory()->create([
            'category_id' => $inactiveCategory->id,
            'name' => 'Orphan Product',
            'slug' => 'orphan-product',
            'is_active' => true,
        ]);

        // Product page must abort 404 because its category is inactive
        $this->get('/shop/orphan-product')->assertStatus(404);

        // Product must not show in the general shop catalog
        $this->get('/shop')->assertDontSee('Orphan Product');
    }

    public function test_out_of_stock_product_shows_badge_and_hides_order_button(): void
    {
        $category = Category::factory()->create(['is_active' => true]);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Sold Out Phone',
            'slug' => 'sold-out-phone',
            'is_active' => true,
            'in_stock' => false,
        ]);

        $response = $this->get('/shop/sold-out-phone');

        $response->assertStatus(200);
        $response->assertSee('Out of stock');
        $response->assertDontSee('Order on WhatsApp');
    }

    public function test_product_with_null_price_displays_price_on_request(): void
    {
        $category = Category::factory()->create(['is_active' => true]);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Custom Import Cake',
            'slug' => 'custom-import-cake',
            'price' => null,
            'is_active' => true,
            'in_stock' => true,
        ]);

        $response = $this->get('/shop/custom-import-cake');

        $response->assertStatus(200);
        $response->assertSee('Price on request');

        $expectedMessage = 'Hello, I want to order: Custom Import Cake (Price on request). Please confirm availability and delivery charge.';
        $response->assertSee(rawurlencode($expectedMessage));
    }
}

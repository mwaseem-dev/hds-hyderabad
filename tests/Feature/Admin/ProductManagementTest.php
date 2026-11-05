<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_product_admin(): void
    {
        $this->get('/admin/products')->assertRedirect('/login');
        $this->get('/admin/products/create')->assertRedirect('/login');
    }

    public function test_admin_can_view_products_list_with_search_and_category_filter(): void
    {
        $admin = User::factory()->create();
        $cat1 = Category::factory()->create(['name' => 'Mobiles']);
        $cat2 = Category::factory()->create(['name' => 'Watches']);

        $product1 = Product::factory()->create([
            'category_id' => $cat1->id,
            'name' => 'Special Android Phone',
        ]);
        $product2 = Product::factory()->create([
            'category_id' => $cat2->id,
            'name' => 'Quartz Luxury Watch',
        ]);

        // Search test
        $response = $this->actingAs($admin)->get('/admin/products?search=Android');
        $response->assertStatus(200);
        $response->assertSee('Special Android Phone');
        $response->assertDontSee('Quartz Luxury Watch');

        // Category filter test
        $response = $this->actingAs($admin)->get("/admin/products?category_id={$cat2->id}");
        $response->assertStatus(200);
        $response->assertSee('Quartz Luxury Watch');
        $response->assertDontSee('Special Android Phone');
    }

    public function test_admin_can_create_product_with_image_upload_and_auto_slug(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $category = Category::factory()->create();

        $image = UploadedFile::fake()->create('phone.jpg', 200, 'image/jpeg');

        $response = $this->actingAs($admin)->post('/admin/products', [
            'category_id' => $category->id,
            'name' => 'Sample Phone 5G',
            'description' => 'Fast 5G demo phone.',
            'price' => 45000.00,
            'image' => $image,
            'in_stock' => '1',
            'is_active' => '1',
        ]);

        $response->assertRedirect('/admin/products');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('products', [
            'name' => 'Sample Phone 5G',
            'slug' => 'sample-phone-5g',
            'price' => 45000.00,
            'in_stock' => true,
            'is_active' => true,
        ]);

        $product = Product::where('slug', 'sample-phone-5g')->first();
        Storage::disk('public')->assertExists($product->image);
    }

    public function test_product_image_upload_rejects_oversized_file(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $category = Category::factory()->create();

        $oversizedFile = UploadedFile::fake()->create('heavy.jpg', 3000, 'image/jpeg');

        $response = $this->actingAs($admin)->post('/admin/products', [
            'category_id' => $category->id,
            'name' => 'Heavy Item',
            'image' => $oversizedFile,
        ]);

        $response->assertSessionHasErrors('image');
    }

    public function test_admin_can_update_product_and_replaces_old_image_on_save(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $category = Category::factory()->create();

        $oldImage = UploadedFile::fake()->create('old_product.png', 100, 'image/png');
        $oldPath = $oldImage->store('products', 'public');

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Old Product Name',
            'slug' => 'old-product-name',
            'image' => $oldPath,
        ]);

        $newImage = UploadedFile::fake()->create('new_product.jpg', 150, 'image/jpeg');

        $response = $this->actingAs($admin)->patch("/admin/products/{$product->id}", [
            'category_id' => $category->id,
            'name' => 'Updated Product Name',
            'price' => 3000.00,
            'image' => $newImage,
            'in_stock' => '1',
            'is_active' => '1',
        ]);

        $response->assertRedirect('/admin/products');
        $product->refresh();

        $this->assertEquals('Updated Product Name', $product->name);
        $this->assertEquals('old-product-name', $product->slug); // Keeps slug on update
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($product->image);
    }

    public function test_admin_can_delete_product_and_removes_stored_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $image = UploadedFile::fake()->create('delete_me.jpg', 100, 'image/jpeg');
        $imagePath = $image->store('products', 'public');

        $product = Product::factory()->create([
            'image' => $imagePath,
        ]);

        $response = $this->actingAs($admin)->delete("/admin/products/{$product->id}");

        $response->assertRedirect('/admin/products');
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }
}

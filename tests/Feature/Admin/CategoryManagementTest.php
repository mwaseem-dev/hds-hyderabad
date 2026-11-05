<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_category_admin(): void
    {
        $this->get('/admin/categories')->assertRedirect('/login');
        $this->get('/admin/categories/create')->assertRedirect('/login');
    }

    public function test_admin_can_view_categories_list(): void
    {
        $admin = User::factory()->create();
        $category = Category::factory()->create(['name' => 'Smart Watches']);

        $response = $this->actingAs($admin)->get('/admin/categories');

        $response->assertStatus(200);
        $response->assertSee('Product Categories');
        $response->assertSee('Smart Watches');
    }

    public function test_admin_can_create_category_with_auto_generated_slug(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post('/admin/categories', [
            'name' => 'Electronic Gadgets',
            'sort_order' => 5,
            'is_active' => '1',
        ]);

        $response->assertRedirect('/admin/categories');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('categories', [
            'name' => 'Electronic Gadgets',
            'slug' => 'electronic-gadgets',
            'sort_order' => 5,
            'is_active' => true,
        ]);
    }

    public function test_category_slug_falls_back_when_name_has_no_ascii_slug(): void
    {
        $admin = User::factory()->create();

        // Non-transliterable symbols/emojis
        $response = $this->actingAs($admin)->post('/admin/categories', [
            'name' => '🌟✨',
            'sort_order' => 1,
            'is_active' => '1',
        ]);

        $response->assertRedirect('/admin/categories');

        $category = Category::where('name', '🌟✨')->first();
        $this->assertNotNull($category);
        $this->assertStringStartsWith('category-', $category->slug);
    }

    public function test_admin_can_upload_image_stored_on_public_disk(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $file = UploadedFile::fake()->create('banner.jpg', 150, 'image/jpeg');

        $response = $this->actingAs($admin)->post('/admin/categories', [
            'name' => 'Camera Gear',
            'image' => $file,
            'sort_order' => 1,
            'is_active' => '1',
        ]);

        $response->assertRedirect('/admin/categories');

        $category = Category::where('name', 'Camera Gear')->first();
        $this->assertNotNull($category->image);
        Storage::disk('public')->assertExists($category->image);
    }

    public function test_category_image_upload_rejects_oversized_file(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        // 3MB file exceeds 2MB limit
        $oversizedFile = UploadedFile::fake()->create('huge.jpg', 3072, 'image/jpeg');

        $response = $this->actingAs($admin)->post('/admin/categories', [
            'name' => 'Heavy Category',
            'image' => $oversizedFile,
            'sort_order' => 1,
        ]);

        $response->assertSessionHasErrors('image');
    }

    public function test_admin_can_update_category_and_replaces_old_image_on_save(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $oldFile = UploadedFile::fake()->create('old.png', 100, 'image/png');
        $oldPath = $oldFile->store('categories', 'public');

        $category = Category::factory()->create([
            'name' => 'Audio',
            'slug' => 'audio',
            'image' => $oldPath,
        ]);

        $newFile = UploadedFile::fake()->create('new.jpg', 150, 'image/jpeg');

        $response = $this->actingAs($admin)->patch("/admin/categories/{$category->id}", [
            'name' => 'Pro Audio & Sound',
            'image' => $newFile,
            'sort_order' => 2,
            'is_active' => '1',
        ]);

        $response->assertRedirect('/admin/categories');
        $category->refresh();

        $this->assertEquals('Pro Audio & Sound', $category->name);
        $this->assertEquals('audio', $category->slug); // Keeps slug on update
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($category->image);
    }

    public function test_cannot_delete_category_that_contains_products(): void
    {
        $admin = User::factory()->create();
        $category = Category::factory()->create(['name' => 'Protected Category']);
        Product::factory()->create(['category_id' => $category->id]);

        $response = $this->actingAs($admin)->delete("/admin/categories/{$category->id}");

        $response->assertRedirect('/admin/categories');
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_can_delete_empty_category_and_removes_stored_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $imageFile = UploadedFile::fake()->create('cat.png', 100, 'image/png');
        $imagePath = $imageFile->store('categories', 'public');

        $category = Category::factory()->create([
            'image' => $imagePath,
        ]);

        $response = $this->actingAs($admin)->delete("/admin/categories/{$category->id}");

        $response->assertRedirect('/admin/categories');
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }
}

<?php

namespace Tests\Feature\Admin;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_services_list(): void
    {
        $admin = User::factory()->create();
        $service = Service::factory()->create(['title' => 'Express Courier']);

        $response = $this->actingAs($admin)->get('/admin/services');

        $response->assertStatus(200);
        $response->assertSee('Delivery Services');
        $response->assertSee('Express Courier');
    }

    public function test_admin_can_create_a_service(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post('/admin/services', [
            'title' => 'Bakery Midnight Run',
            'description' => 'Fresh cakes and biscuits picked up anytime.',
            'sort_order' => 4,
            'is_active' => '1',
        ]);

        $response->assertRedirect('/admin/services');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('services', [
            'title' => 'Bakery Midnight Run',
            'sort_order' => 4,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_update_a_service(): void
    {
        $admin = User::factory()->create();
        $service = Service::factory()->create(['title' => 'Old Title']);

        $response = $this->actingAs($admin)->patch("/admin/services/{$service->id}", [
            'title' => 'Updated Title',
            'description' => 'Updated description text.',
            'sort_order' => 2,
            'is_active' => '1',
        ]);

        $response->assertRedirect('/admin/services');
        $response->assertSessionHas('success');

        $service->refresh();
        $this->assertEquals('Updated Title', $service->title);
    }

    public function test_admin_can_delete_a_service(): void
    {
        $admin = User::factory()->create();
        $service = Service::factory()->create(['title' => 'Service To Delete']);

        $response = $this->actingAs($admin)->delete("/admin/services/{$service->id}");

        $response->assertRedirect('/admin/services');
        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }
}

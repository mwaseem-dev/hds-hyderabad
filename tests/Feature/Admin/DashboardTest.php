<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_dashboard(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_admin_can_view_dashboard_with_status_counts(): void
    {
        $admin = User::factory()->create();

        Order::factory()->count(3)->create(['status' => OrderStatus::Pending]);
        Order::factory()->count(2)->create(['status' => OrderStatus::Delivered]);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Operations Dashboard');
        $response->assertSee('Pending Review');
        $response->assertSee('Delivered');
    }
}

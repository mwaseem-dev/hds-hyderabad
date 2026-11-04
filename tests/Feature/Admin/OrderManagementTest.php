<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_orders_list(): void
    {
        $admin = User::factory()->create();
        $order = Order::factory()->create(['name' => 'Waseem Akram']);

        $response = $this->actingAs($admin)->get('/admin/orders');

        $response->assertStatus(200);
        $response->assertSee('Order Dispatch Slips');
        $response->assertSee('Waseem Akram');
    }

    public function test_admin_can_filter_orders_by_status(): void
    {
        $admin = User::factory()->create();
        Order::factory()->create([
            'name' => 'Pending Client',
            'status' => OrderStatus::Pending,
        ]);
        Order::factory()->create([
            'name' => 'Delivered Client',
            'status' => OrderStatus::Delivered,
        ]);

        $response = $this->actingAs($admin)->get('/admin/orders?status=pending');

        $response->assertStatus(200);
        $response->assertSee('Pending Client');
        $response->assertDontSee('Delivered Client');
    }

    public function test_admin_can_view_order_detail(): void
    {
        $admin = User::factory()->create();
        $order = Order::factory()->create([
            'name' => 'Dr. Memon',
            'pickup_shop' => 'Bombay Bakery',
        ]);

        $response = $this->actingAs($admin)->get("/admin/orders/{$order->id}");

        $response->assertStatus(200);
        $response->assertSee("Dispatch Slip #{$order->id}");
        $response->assertSee('Dr. Memon');
        $response->assertSee('Bombay Bakery');
    }

    public function test_admin_can_update_order_status_and_delivery_charge(): void
    {
        $admin = User::factory()->create();
        $order = Order::factory()->create([
            'status' => OrderStatus::Pending,
            'delivery_charge' => null,
        ]);

        $response = $this->actingAs($admin)->patch("/admin/orders/{$order->id}", [
            'status' => OrderStatus::Confirmed->value,
            'delivery_charge' => 250.00,
        ]);

        $response->assertRedirect("/admin/orders/{$order->id}");
        $response->assertSessionHas('success');

        $order->refresh();
        $this->assertEquals(OrderStatus::Confirmed, $order->status);
        $this->assertEquals('250.00', (string) $order->delivery_charge);
    }

    public function test_updating_delivery_charge_rejects_negative_amount(): void
    {
        $admin = User::factory()->create();
        $order = Order::factory()->create();

        $response = $this->actingAs($admin)->patch("/admin/orders/{$order->id}", [
            'status' => OrderStatus::Confirmed->value,
            'delivery_charge' => -50,
        ]);

        $response->assertSessionHasErrors('delivery_charge');
    }
}

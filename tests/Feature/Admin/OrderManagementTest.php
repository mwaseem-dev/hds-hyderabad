<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_orders_list_with_reference(): void
    {
        $admin = User::factory()->create();
        $order = Order::factory()->create(['name' => 'Waseem Akram']);

        $response = $this->actingAs($admin)->get('/admin/orders');

        $response->assertStatus(200);
        $response->assertSee('Order Dispatch Slips');
        $response->assertSee('Waseem Akram');
        $response->assertSee($order->reference);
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

    public function test_admin_can_search_orders_by_customer_name_or_phone(): void
    {
        $admin = User::factory()->create();
        Order::factory()->create([
            'name' => 'Zainab Solangi',
            'phone' => '0345-6789012',
        ]);
        Order::factory()->create([
            'name' => 'Farhan Qureshi',
            'phone' => '0301-1111222',
        ]);

        // Search by name
        $responseName = $this->actingAs($admin)->get('/admin/orders?search=Zainab');
        $responseName->assertOk();
        $responseName->assertSee('Zainab Solangi');
        $responseName->assertDontSee('Farhan Qureshi');

        // Search by phone
        $responsePhone = $this->actingAs($admin)->get('/admin/orders?search=1111222');
        $responsePhone->assertOk();
        $responsePhone->assertSee('Farhan Qureshi');
        $responsePhone->assertDontSee('Zainab Solangi');
    }

    public function test_admin_can_filter_orders_by_date_range(): void
    {
        $admin = User::factory()->create();

        $orderMay = Order::factory()->create([
            'name' => 'May Order',
            'created_at' => Carbon::parse('2026-05-15 10:00:00'),
        ]);

        $orderJune = Order::factory()->create([
            'name' => 'June Order',
            'created_at' => Carbon::parse('2026-06-20 10:00:00'),
        ]);

        $response = $this->actingAs($admin)->get('/admin/orders?from=2026-05-01&to=2026-05-31');
        $response->assertOk();
        $response->assertSee('May Order');
        $response->assertDontSee('June Order');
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
        $response->assertSee("Dispatch Slip #{$order->reference}");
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

    public function test_order_reference_format_accessor(): void
    {
        $order = Order::factory()->create();
        $expected = sprintf('HDS-%06d', $order->id);

        $this->assertSame($expected, $order->reference);
    }
}

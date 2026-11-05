<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardMetricsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
    }

    public function test_dashboard_displays_real_status_and_time_metrics(): void
    {
        // Fix time in Asia/Karachi (Friday 20 Nov 2026)
        $karachiNow = Carbon::parse('2026-11-20 14:00:00', 'Asia/Karachi');
        Carbon::setTestNow($karachiNow);

        // 1 order today (Delivered with 250 delivery charge)
        Order::factory()->create([
            'status' => OrderStatus::Delivered,
            'delivery_charge' => 250.00,
            'created_at' => $karachiNow,
        ]);

        // 1 order 2 days ago in the same week (Wednesday 18 Nov, Confirmed with 150 delivery charge)
        Order::factory()->create([
            'status' => OrderStatus::Confirmed,
            'delivery_charge' => 150.00,
            'created_at' => $karachiNow->clone()->subDays(2),
        ]);

        // 1 order 10 days ago (Tuesday 10 Nov: different week, but still same month November)
        Order::factory()->create([
            'status' => OrderStatus::Pending,
            'delivery_charge' => null,
            'created_at' => $karachiNow->clone()->subDays(10),
        ]);

        // 1 order 45 days ago (different month: October)
        Order::factory()->create([
            'status' => OrderStatus::Cancelled,
            'delivery_charge' => null,
            'created_at' => $karachiNow->clone()->subDays(45),
        ]);

        // Create catalog items
        $category = Category::factory()->create();
        Product::factory()->count(3)->create(['category_id' => $category->id]);
        Service::factory()->count(2)->create(['is_active' => true]);
        Service::factory()->create(['is_active' => false]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.dashboard'));

        $response->assertOk();

        // Status counts
        $response->assertSee('Operations Dashboard');
        $response->assertViewHas('statusCounts', function (array $counts) {
            return $counts['pending'] === 1
                && $counts['confirmed'] === 1
                && $counts['delivered'] === 1
                && $counts['cancelled'] === 1
                && $counts['total'] === 4;
        });

        // Time metrics (Karachi timezone)
        $response->assertViewHas('timeMetrics', function (array $time) {
            return $time['today'] === 1
                && $time['this_week'] === 2
                && $time['this_month'] === 3;
        });

        // Delivery charge sum: only the delivered order (250), confirmed/pending/cancelled excluded
        $response->assertViewHas('deliveryChargesSum', 250.00);
        $response->assertSee('Rs. 250.00');

        // Catalog counts
        $response->assertViewHas('catalogCounts', function (array $catalog) {
            return $catalog['products'] === 3
                && $catalog['categories'] === 1
                && $catalog['active_services'] === 2;
        });

        Carbon::setTestNow();
    }
}

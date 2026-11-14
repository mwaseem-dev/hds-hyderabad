<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_submit_valid_order_and_redirect_to_success(): void
    {
        $response = $this->post('/order', [
            'name' => 'Kashif Memon',
            'phone' => '0300-1234567',
            'pickup_shop' => 'Bombay Bakery (Saddar)',
            'items' => '1x Coffee Cake, 2x Chicken Patties',
            'address' => 'House 12, Latifabad Unit 6, Hyderabad',
            'consent' => '1',
            'website' => '', // empty honeypot
        ]);

        $response->assertRedirect(route('order.success'));
        $response->assertSessionHas('order_summary');

        $this->assertDatabaseHas('orders', [
            'name' => 'Kashif Memon',
            'phone' => '0300-1234567',
            'pickup_shop' => 'Bombay Bakery (Saddar)',
        ]);
    }

    public function test_honeypot_silently_redirects_without_saving_to_database(): void
    {
        $orderCountBefore = Order::count();

        $response = $this->post('/order', [
            'name' => 'Spam Bot',
            'phone' => '0300-1234567',
            'pickup_shop' => 'Fake Store',
            'items' => 'Spam payload',
            'address' => 'Fake Address',
            'consent' => '1',
            'website' => 'http://spam-link.ru', // honeypot triggered
        ]);

        $response->assertRedirect(route('order.success'));
        $this->assertEquals($orderCountBefore, Order::count());
    }

    public function test_order_submission_validates_required_fields(): void
    {
        $response = $this->post('/order', []);

        $response->assertSessionHasErrors(['name', 'phone', 'pickup_shop', 'items', 'address', 'consent']);
    }

    public function test_order_submission_fails_without_consent(): void
    {
        $response = $this->post('/order', [
            'name' => 'Kashif Memon',
            'phone' => '0300-1234567',
            'pickup_shop' => 'Bombay Bakery (Saddar)',
            'items' => '1x Coffee Cake',
            'address' => 'Latifabad Unit 6, Hyderabad',
            // missing consent
        ]);

        $response->assertSessionHasErrors('consent');
        $this->assertEquals(0, Order::count());
    }

    public function test_privacy_and_terms_pages_render_successfully(): void
    {
        $privacyResponse = $this->get(route('privacy'));
        $privacyResponse->assertOk();
        $privacyResponse->assertSee('Privacy Policy');
        $privacyResponse->assertSee('Notice to Business Client and Users:');

        $termsResponse = $this->get(route('terms'));
        $termsResponse->assertOk();
        $termsResponse->assertSee('Terms of Service');
        $termsResponse->assertSee('Notice to Business Client and Users:');
    }

    public function test_order_submission_validates_phone_format(): void
    {
        $response = $this->post('/order', [
            'name' => 'Ali Khan',
            'phone' => 'invalid-abc',
            'pickup_shop' => 'Imtiaz Super Market',
            'items' => 'Groceries',
            'address' => 'Latifabad',
        ]);

        $response->assertSessionHasErrors('phone');
    }

    public function test_success_page_redirects_to_home_if_no_session_order(): void
    {
        $response = $this->get('/order/success');

        $response->assertRedirect(route('home'));
    }

    public function test_order_submission_is_rate_limited_to_ten_per_minute(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post('/order', [
                'name' => 'Kashif Memon',
                'phone' => '0300-1234567',
                'pickup_shop' => 'Bombay Bakery',
                'items' => 'Cake',
                'address' => 'Latifabad',
                'consent' => '1',
            ])->assertRedirect(route('order.success'));
        }

        $response = $this->post('/order', [
            'name' => 'Kashif Memon',
            'phone' => '0300-1234567',
            'pickup_shop' => 'Bombay Bakery',
            'items' => 'Cake',
            'address' => 'Latifabad',
            'consent' => '1',
        ]);

        $response->assertStatus(429);
    }
}

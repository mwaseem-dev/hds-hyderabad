<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoMetaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Setting::clearCache();
    }

    public function test_public_pages_do_not_output_json_ld_or_business_og_by_default_with_placeholders(): void
    {
        config(['app.url' => 'https://hdshyderabad.com']);

        // Default seeded state has publish_business_details off and placeholder phone/address
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('<meta property="og:type" content="website">', false);
        $response->assertSee('<meta property="og:title"', false);
        $response->assertSee('<meta property="og:url" content="https://hdshyderabad.com">', false);
        $response->assertSee('<link rel="canonical" href="https://hdshyderabad.com">', false);

        // Crucial: Omit JSON-LD entirely when off or with placeholders
        $response->assertDontSee('"@type": "LocalBusiness"', false);
        $response->assertDontSee('application/ld+json', false);

        // Crucial: Omit openingHours, priceRange, og:site_name, og:image
        $response->assertDontSee('openingHours', false);
        $response->assertDontSee('priceRange', false);
        $response->assertDontSee('og:site_name', false);
        $response->assertDontSee('og:image', false);
        $response->assertDontSee('favicon.svg" property="og:image"', false);

        // Neutral meta description check
        $response->assertSee('Doorstep delivery service in Hyderabad for items from local shops, marts, and bakeries.');
        $response->assertDontSee('Fast, reliable parcels, groceries, food and emergency supplies delivery.');
    }

    public function test_json_ld_is_not_output_if_toggle_is_on_but_values_are_placeholders(): void
    {
        config(['app.url' => 'https://hdshyderabad.com']);

        Setting::updateOrCreate(['key' => 'publish_business_details'], ['value' => '1']);
        Setting::updateOrCreate(['key' => 'site_name'], ['value' => 'HDS Hyderabad']);
        Setting::updateOrCreate(['key' => 'phone'], ['value' => '+92 300 1234567']); // placeholder phone
        Setting::updateOrCreate(['key' => 'address'], ['value' => 'Hyderabad, Sindh, Pakistan']); // placeholder address
        Setting::clearCache();

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertDontSee('"@type": "LocalBusiness"', false);
        $response->assertDontSee('application/ld+json', false);
    }

    public function test_json_ld_outputs_when_site_name_is_hds_hyderabad_with_real_phone_and_address(): void
    {
        config(['app.url' => 'https://hdshyderabad.com']);

        Setting::updateOrCreate(['key' => 'publish_business_details'], ['value' => '1']);
        Setting::updateOrCreate(['key' => 'site_name'], ['value' => 'HDS Hyderabad']); // Real business name
        Setting::updateOrCreate(['key' => 'phone'], ['value' => '0333-9876543']);
        Setting::updateOrCreate(['key' => 'address'], ['value' => 'Shop 4, Saddar Bazaar, Hyderabad']);
        Setting::updateOrCreate(['key' => 'price_range'], ['value' => 'Rs. 250 - Rs. 600']);
        Setting::clearCache();

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('<meta property="og:site_name" content="HDS Hyderabad">', false);
        $response->assertSee('"@type": "LocalBusiness"', false);
        $response->assertSee('"name": "HDS Hyderabad"', false);
        $response->assertSee('"url": "https://hdshyderabad.com"', false);
        $response->assertSee('"telephone": "+923339876543"', false);
        $response->assertSee('"streetAddress": "Shop 4, Saddar Bazaar, Hyderabad"', false);
        $response->assertSee('"priceRange": "Rs. 250 - Rs. 600"', false);

        // Opening hours must never be output
        $response->assertDontSee('openingHours', false);
    }

    public function test_phone_normalization_handles_landlines_and_various_prefixes(): void
    {
        config(['app.url' => 'https://hdshyderabad.com']);

        Setting::updateOrCreate(['key' => 'publish_business_details'], ['value' => '1']);
        Setting::updateOrCreate(['key' => 'site_name'], ['value' => 'HDS Hyderabad']);
        Setting::updateOrCreate(['key' => 'address'], ['value' => 'Auto Bhan Road, Hyderabad']);

        // Landline test with leading 0 (e.g. Hyderabad area code 022 + 7 digits)
        Setting::updateOrCreate(['key' => 'phone'], ['value' => '022-2781234']);
        Setting::clearCache();

        $response = $this->get(route('home'));
        $response->assertOk();
        $response->assertSee('"telephone": "+92222781234"', false);

        // Mobile with 0092 prefix
        Setting::updateOrCreate(['key' => 'phone'], ['value' => '0092 312 9876543']);
        Setting::clearCache();

        $response2 = $this->get(route('home'));
        $response2->assertOk();
        $response2->assertSee('"telephone": "+923129876543"', false);

        // Implausible phone number (e.g. 12345) should omit telephone and not publish
        Setting::updateOrCreate(['key' => 'phone'], ['value' => '12345']);
        Setting::clearCache();

        $response3 = $this->get(route('home'));
        $response3->assertOk();
        $response3->assertDontSee('"@type": "LocalBusiness"', false);
    }

    public function test_price_range_is_omitted_from_json_ld_if_setting_is_empty(): void
    {
        config(['app.url' => 'https://hdshyderabad.com']);

        Setting::updateOrCreate(['key' => 'publish_business_details'], ['value' => '1']);
        Setting::updateOrCreate(['key' => 'site_name'], ['value' => 'HDS Hyderabad']);
        Setting::updateOrCreate(['key' => 'phone'], ['value' => '0333-9876543']);
        Setting::updateOrCreate(['key' => 'address'], ['value' => 'Shop 4, Saddar Bazaar, Hyderabad']);
        Setting::updateOrCreate(['key' => 'price_range'], ['value' => null]);
        Setting::clearCache();

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('"@type": "LocalBusiness"', false);
        $response->assertDontSee('priceRange', false);
    }

    public function test_json_ld_is_omitted_if_app_url_is_not_https_or_is_localhost(): void
    {
        Setting::updateOrCreate(['key' => 'publish_business_details'], ['value' => '1']);
        Setting::updateOrCreate(['key' => 'site_name'], ['value' => 'HDS Hyderabad']);
        Setting::updateOrCreate(['key' => 'phone'], ['value' => '0333-9876543']);
        Setting::updateOrCreate(['key' => 'address'], ['value' => 'Shop 4, Saddar Bazaar, Hyderabad']);
        Setting::clearCache();

        // Test with http (not https)
        config(['app.url' => 'http://hdshyderabad.com']);
        $responseHttp = $this->get(route('home'));
        $responseHttp->assertOk();
        $responseHttp->assertDontSee('"@type": "LocalBusiness"', false);

        // Test with https://localhost
        config(['app.url' => 'https://localhost']);
        $responseLocalhost = $this->get(route('home'));
        $responseLocalhost->assertOk();
        $responseLocalhost->assertDontSee('"@type": "LocalBusiness"', false);

        // Test with https://127.0.0.1
        config(['app.url' => 'https://127.0.0.1']);
        $responseIp = $this->get(route('home'));
        $responseIp->assertOk();
        $responseIp->assertDontSee('"@type": "LocalBusiness"', false);
    }
}

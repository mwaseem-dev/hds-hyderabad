<?php

namespace Tests\Feature;

use Tests\TestCase;

class SeoMetaTest extends TestCase
{
    public function test_public_pages_contain_open_graph_and_twitter_tags(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('<meta property="og:type" content="website">', false);
        $response->assertSee('<meta property="og:title"', false);
        $response->assertSee('<meta property="og:description"', false);
        $response->assertSee('<meta property="og:image"', false);
        $response->assertSee('<meta name="twitter:card" content="summary">', false);
    }

    public function test_public_pages_contain_valid_local_business_json_ld(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('"@type": "LocalBusiness"', false);
        $response->assertSee('"addressLocality": "Hyderabad"', false);
        $response->assertSee('"addressRegion": "Sindh"', false);
        $response->assertSee('"addressCountry": "PK"', false);
        // Ensure no fabricated rating values exist
        $response->assertDontSee('"aggregateRating"', false);
    }
}

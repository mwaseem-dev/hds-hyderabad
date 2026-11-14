<?php

namespace Tests\Feature;

use Tests\TestCase;

class SliderAccessibilityTest extends TestCase
{
    public function test_hero_slider_contains_carousel_and_slide_aria_attributes(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('role="region"', false);
        $response->assertSee('aria-roledescription="carousel"', false);
        $response->assertSee('role="group"', false);
        $response->assertSee('aria-roledescription="slide"', false);
        $response->assertSee('prefersReducedMotion', false);
        $response->assertSee('handleKeydown', false);
        $response->assertSee('togglePlayPause()', false);
        $response->assertSee(':aria-label="userPaused ? \'Play slide rotation\' : \'Pause slide rotation\'"', false);
    }
}

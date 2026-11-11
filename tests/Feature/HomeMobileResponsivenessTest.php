<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeMobileResponsivenessTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_contains_mobile_responsive_viewport_and_overflow_guards(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);

        // Viewport meta
        $response->assertSee('name="viewport" content="width=device-width, initial-scale=1.0"', false);

        // Root overflow guards
        $response->assertSee('overflow-x-hidden', false);

        // Floating WhatsApp widget has responsive width so it cannot overflow 320px screens
        $response->assertSee('w-[calc(100vw-2rem)]', false);
    }

    public function test_hero_stat_pills_are_visible_and_not_hidden_on_mobile(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);

        // Hero Pill 1: 100% Practical (No hidden sm:flex)
        $response->assertSee('100% Practical');
        $response->assertSee('Live Marketplace Training');
        $response->assertDontSee('bottom-5 left-5 hidden sm:flex', false);

        // Hero Pill 2: 12 months mastercourse (No hidden sm:flex)
        $response->assertSee('১২ মাস মাস্টারকোর্স');
        $response->assertDontSee('top-5 right-5 hidden sm:flex', false);
    }

    public function test_flagship_course_skills_do_not_truncate_text_on_small_screens(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);

        // Flagship program container uses responsive mobile padding
        $response->assertSee('p-4 sm:p-8 md:p-12', false);

        // Flagship skills use break-words rather than chopping text with truncate
        $response->assertSee('break-words leading-snug', false);
        $response->assertSee('break-words leading-tight', false);
    }

    public function test_newsletter_box_has_mobile_stacked_form(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);

        // Newsletter form stacks on mobile and inlines on desktop
        $response->assertSee('flex flex-col sm:flex-row items-stretch sm:items-center', false);
    }
}


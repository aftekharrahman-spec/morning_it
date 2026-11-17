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

        // Root overflow & sticky navbar guards (overflow-x-clip avoids breaking position:sticky)
        $response->assertSee('overflow-x-clip', false);
        $response->assertDontSee('<html lang="en" class="scroll-smooth bg-white overflow-x-hidden">', false);
        $response->assertSee('sticky top-0 z-50', false);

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

    public function test_homepage_videos_have_mobile_inline_playback_and_stuck_spinner_guards(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);

        // iOS / in-app WebView inline playback + responsive video container & poster
        $response->assertSee('playsinline webkit-playsinline', false);
        $response->assertSee('x-on:loadeddata="buffering = false"', false);
        $response->assertSee('x-on:pause="buffering = false"', false);
        $response->assertSee('p-1.5 sm:p-3 rounded-2xl sm:rounded-[28px]', false);

        // Micro Jobs video card does not cramp narrow 320px/360px mobile screens
        $response->assertSee('p-3.5 sm:p-8 md:p-12', false);
        $response->assertSee('w-full sm:max-w-[440px] lg:max-w-[400px]', false);
        $response->assertSee('flex flex-wrap items-center justify-between gap-2', false);
    }

    public function test_mobile_navbar_footer_and_marquees_prevent_overflow_or_overlap(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);

        // Mobile navbar drawer & accessible controls
        $response->assertSee('aria-label="Toggle Navigation Menu"', false);
        $response->assertSee('aria-label="Toggle Search"', false);
        $response->assertSee('h-16 sm:h-20', false);

        // Blog mobile card peeks next slide and Seminar badges truncate before overlapping
        $response->assertSee('w-[82%] shrink-0 snap-start', false);
        $response->assertSee('max-w-[48%] truncate', false);
        $response->assertSee('max-w-[46%] truncate', false);

        // Partners marquee scales slots cleanly for 320px/360px viewports
        $response->assertSee('w-[220px] xs:w-[270px] sm:w-[360px]', false);

        // Footer reserves bottom spacing on mobile so fixed WhatsApp widget does not obscure links
        $response->assertSee('pb-24 md:pb-12', false);
    }
}


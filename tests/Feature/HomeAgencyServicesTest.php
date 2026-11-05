<?php

namespace Tests\Feature;

use App\Models\AgencyService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeAgencyServicesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_promotes_active_agency_services_and_hides_inactive_services(): void
    {
        AgencyService::create([
            'title' => 'Standard web development',
            'english_title' => 'Web Development',
            'slug' => 'standard-web-development',
            'category' => 'web',
            'icon_key' => 'web',
            'tagline' => 'Custom websites for growing businesses.',
            'starting_price' => '৳ ১৫,০০০+',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        AgencyService::create([
            'title' => 'Featured brand identity',
            'english_title' => 'Brand Identity',
            'slug' => 'featured-brand-identity',
            'category' => 'branding',
            'icon_key' => 'logo',
            'tagline' => 'A complete visual identity for your business.',
            'starting_price' => '৳ ৩,০০০+',
            'sort_order' => 2,
            'is_featured' => true,
            'is_active' => true,
        ]);
        AgencyService::create([
            'title' => 'Inactive service',
            'slug' => 'inactive-service',
            'is_active' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('আমাদের এজেন্সি সার্ভিসসমূহ')
            ->assertSee('Standard web development')
            ->assertSee('Featured brand identity')
            ->assertSee('৳ ১৫,০০০+')
            ->assertSee('aria-label="Agency services slideshow"', false)
            ->assertSee('aria-label="Next service"', false)
            ->assertDontSee('Inactive service')
            ->assertSee(route('services.order', ['service' => 'Featured brand identity']), false);

        $this->get(route('services.order', ['service' => 'Featured brand identity']))
            ->assertOk()
            ->assertSee('Featured brand identity (Brand Identity)');
    }

    public function test_home_page_keeps_agency_promotion_visible_when_no_services_are_active(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('স্মার্ট ডিজিটাল সলিউশন')
            ->assertSee('লোগো ও ব্র্যান্ড আইডেন্টিটি')
            ->assertSee('gig-logo-design.jpg')
            ->assertSee('aria-label="Next service"', false);
    }
}

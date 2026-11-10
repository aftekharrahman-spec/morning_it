<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeFlagshipBannerTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_flagship_marketing_banner_with_aspect_ratio_and_proper_src(): void
    {
        SiteSetting::set('flagship_image_url', '/images/flagship-high-income-skills-banner.jpg');
        SiteSetting::set('flagship_slides', [
            '/images/flagship-high-income-skills-banner.jpg',
            '/images/flagship-uiux-designer-workstation.jpg',
            '/images/digital-marketing-growth-training.jpg'
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('/images/flagship-high-income-skills-banner.jpg');
        $response->assertSee('/images/flagship-uiux-designer-workstation.jpg');
        $response->assertSee('/images/digital-marketing-growth-training.jpg');
        $response->assertSee('aspect-[4/3]', false);
        $response->assertSee('Flagship High-Income Skills & Training', false);
    }

    public function test_flagship_section_handles_empty_overlay_cleanly(): void
    {
        SiteSetting::set('flagship_image_url', '/images/digital-marketing-growth-training.jpg');
        SiteSetting::set('flagship_slides', ['/images/digital-marketing-growth-training.jpg']);
        SiteSetting::set('flagship_image_badge', '');
        SiteSetting::set('flagship_image_title', '');
        SiteSetting::set('flagship_image_desc', '');

        $response = $this->get(route('home'));

        $response->assertOk();
        // Since titles are empty, gradient overlay should not be displayed
        $response->assertDontSee('data-cms-text="flagship_image_title"', false);
    }

    public function test_migration_persists_settings_into_database(): void
    {
        $this->assertEquals('/images/flagship-high-income-skills-banner.jpg', SiteSetting::get('flagship_image_url'));
        $this->assertEquals([
            '/images/flagship-high-income-skills-banner.jpg',
            '/images/flagship-uiux-designer-workstation.jpg',
            '/images/digital-marketing-growth-training.jpg'
        ], SiteSetting::getJson('flagship_slides'));
    }
}

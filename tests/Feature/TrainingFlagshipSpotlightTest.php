<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrainingFlagshipSpotlightTest extends TestCase
{
    use RefreshDatabase;

    public function test_training_page_renders_minimalist_graphic_design_spotlight_banner(): void
    {
        $mentor = User::create([
            'name' => 'Lead Mentor',
            'email' => 'leadmentor@example.test',
            'phone' => '01700000099',
            'role' => 'admin',
            'password' => 'password',
            'is_active' => true,
            'is_approved' => true,
        ]);
        $course = Course::create([
            'title' => 'Graphics Design With Personal Branding & Brand Marketing',
            'slug' => 'all-in-one-freelancing-course',
            'category' => 'All In One Freelancing Mastercourse',
            'instructor_id' => $mentor->id,
            'thumbnail' => '/images/graphic-design-brand-identity-training.jpg',
            'short_description' => 'Graphic Design and Personal Branding complete course.',
            'full_curriculum' => '[]',
            'duration_weeks' => 52,
            'price' => 21000.00,
            'status' => 'approved',
            'is_featured' => true,
        ]);

        SiteSetting::set('training_featured_course_id', (string) $course->id);
        SiteSetting::set('training_spotlight_image', '/images/graphic-design-brand-identity-training.jpg');

        $response = $this->get(route('training'));

        $response->assertOk();
        $response->assertSee('/images/graphic-design-brand-identity-training.jpg');
        $response->assertSee('Graphics Design With Personal Branding & Brand Marketing');

        // Verify cluttered widgets are removed (Minimalist frame)
        $response->assertDontSee('১ বছর কমপ্লিট গাইডলাইন', false);
        $response->assertDontSee('ভর্তি চলছে • সীমিত আসন', false);
        $response->assertDontSee('ইনস্ট্রাক্টর প্যানেল:', false);
        $response->assertDontSee('মর্নিং-আইটি সিনিয়র মেন্টর বোর্ড', false);
    }

    public function test_migration_persists_training_spotlight_image(): void
    {
        $this->assertEquals(
            '/images/graphic-design-brand-identity-training.jpg',
            SiteSetting::get('training_spotlight_image')
        );
        $this->assertEquals(
            '/images/morning-it-training-lab-banner.jpg',
            SiteSetting::get('training_hero_banner')
        );
        $this->assertEquals(
            'শুধু কোর্স নয়, প্র্যাকটিক্যাল ল্যাব, লাইভ প্রজেক্ট ও রিয়েল ক্যারিয়ার ট্রেইনিং',
            SiteSetting::get('training_hero_title')
        );
    }

    public function test_training_hero_title_removes_dash_and_banner_hides_sticky_notes(): void
    {
        SiteSetting::set('training_hero_title', 'শুধু কোর্স নয় — প্র্যাকটিক্যাল ল্যাব, লাইভ প্রজেক্ট ও রিয়েল ক্যারিয়ার ট্রেইনিং');
        SiteSetting::set('training_hero_banner', '/images/morning-it-training-lab-banner.jpg');

        $response = $this->get(route('training'));

        $response->assertOk();
        // Dash must not be present in headline
        $response->assertDontSee('শুধু কোর্স নয় —', false);
        $response->assertSee('শুধু কোর্স নয়, প্র্যাকটিক্যাল ল্যাব, লাইভ প্রজেক্ট ও রিয়েল ক্যারিয়ার ট্রেইনিং', false);

        // Banner image must be present
        $response->assertSee('/images/morning-it-training-lab-banner.jpg');

        // Sticky notes must not be present
        $response->assertDontSee('৪.৯ ★ রেটিং', false);
        $response->assertDontSee('২,৪০০+ রিভিউ', false);
        $response->assertDontSee('LIVE LAB ENVIRONMENT', false);
    }

    public function test_training_spotlight_slideshow_renders_all_promotional_slides(): void
    {
        $mentor = User::create([
            'name' => 'Lead Mentor',
            'email' => 'mentor2@example.test',
            'phone' => '01700000098',
            'role' => 'admin',
            'password' => 'password',
            'is_active' => true,
            'is_approved' => true,
        ]);
        $course = Course::create([
            'title' => 'Graphics Design With Personal Branding & Brand Marketing',
            'slug' => 'all-in-one-freelancing-course',
            'category' => 'All In One Freelancing Mastercourse',
            'instructor_id' => $mentor->id,
            'thumbnail' => '/images/graphic-design-brand-identity-training.jpg',
            'short_description' => 'Graphic Design and Personal Branding complete course.',
            'full_curriculum' => '[]',
            'duration_weeks' => 52,
            'price' => 21000.00,
            'status' => 'approved',
            'is_featured' => true,
        ]);

        SiteSetting::set('training_featured_course_id', (string) $course->id);

        $response = $this->get(route('training'));

        $response->assertOk();
        $response->assertSee('training-graphic-design-admission-open.jpg');
        $response->assertSee('training-video-editing.jpg');
        $response->assertSee('training-digital-marketing-growth.jpg');
        $response->assertSee('training-web-design-development.jpg');
        $response->assertSee('graphic-design-brand-identity-training.jpg');
        $response->assertSee('Training spotlight visual slideshow');
        $response->assertSee('Previous Slide');
        $response->assertSee('Next Slide');
    }

    public function test_migration_persists_training_spotlight_slides_and_interval(): void
    {
        $rawSlides = SiteSetting::get('training_spotlight_slides');
        $this->assertNotNull($rawSlides);
        $slides = json_decode($rawSlides, true);
        $this->assertIsArray($slides);
        $this->assertContains('/images/training-graphic-design-admission-open.jpg', $slides);
        $this->assertContains('/images/training-video-editing.jpg', $slides);
        $this->assertContains('/images/training-digital-marketing-growth.jpg', $slides);
        $this->assertContains('/images/training-web-design-development.jpg', $slides);
        $this->assertEquals('4000', SiteSetting::get('training_spotlight_slideshow_interval'));
    }

    public function test_admin_can_update_training_spotlight_slides(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_spotlight@example.test',
            'phone' => '01700000097',
            'role' => 'admin',
            'password' => 'password',
            'is_active' => true,
            'is_approved' => true,
        ]);

        $customSlides = [
            '/images/training-graphic-design-admission-open.jpg',
            '/images/training-video-editing.jpg',
        ];

        $response = $this->actingAs($admin)->post(route('admin.training-page.update'), [
            'training_spotlight_slides' => json_encode($customSlides),
            'training_spotlight_slideshow_interval' => '5000',
        ]);

        $response->assertRedirect(route('admin.training-page.index'));
        $this->assertEquals(json_encode($customSlides), SiteSetting::get('training_spotlight_slides'));
        $this->assertEquals('5000', SiteSetting::get('training_spotlight_slideshow_interval'));
    }
}

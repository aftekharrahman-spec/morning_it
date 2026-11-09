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
    }
}

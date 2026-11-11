<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\PlatformReview;
use App\Models\AgencyService;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrainingStudentFeedbackTest extends TestCase
{
    use RefreshDatabase;

    public function test_training_page_renders_animated_student_feedback_marquee_with_authentic_reviews(): void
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

        Course::create([
            'title' => 'Graphics Design With Personal Branding & Brand Marketing',
            'slug' => 'graphic-design-course',
            'category' => 'Design',
            'instructor_id' => $mentor->id,
            'thumbnail' => '/images/graphic-design-brand-identity-training.jpg',
            'short_description' => 'Graphic design mastercourse',
            'full_curriculum' => '[]',
            'duration_weeks' => 52,
            'price' => 21000.00,
            'status' => 'approved',
            'is_featured' => true,
        ]);

        // Run seeder to populate authentic reviews
        (new \Database\Seeders\PlatformReviewSeeder())->run();

        $response = $this->get(route('training'));

        $response->assertOk();
        // Check for animated marquee classes
        $response->assertSee('animate-marquee-left');
        $response->assertSee('animate-marquee-right');

        // Check for authentic Bangladeshi student reviews
        $response->assertSee('তানভীর আহমেদ');
        $response->assertSee('সাদিয়া আফরিন');
        $response->assertSee('মেহেদী হাসান শুভ');
        $response->assertSee('মোস্তাফিজুর রহমান');

        // Check for interactive controls
        $response->assertSee('অ্যানিমেশন পজ করুন');
        $response->assertSee('সকল রিভিউ');

        // Ensure old generic placeholders are absent
        $response->assertDontSee('Morning-IT Trainee');

        // Verify the Flagship Mastercourse spotlight strictly has 2 slides (Graphic Design + UI/UX Banner)
        $response->assertSee('aria-label="Training spotlight visual slideshow"', false)
            ->assertSee('graphic-design-brand-identity-training.jpg', false)
            ->assertSee('training-uiux-design-banner.jpg', false)
            ->assertSee('totalSlides: 2', false);
    }

    public function test_services_page_uses_updated_dark_agency_banners(): void
    {
        AgencyService::create([
            'title' => 'প্রডাক্ট ও প্যাকেজ ডিজাইন',
            'english_title' => 'Product & package design',
            'gig_title' => 'I will provide professional product & package design services',
            'slug' => 'product-package-design',
            'category' => 'uiux',
            'badge_text' => 'প্রডাক্ট ও প্যাকেজিং ডিজাইন',
            'badge_color' => 'pink',
            'seller_level' => 'Top Rated Agency',
            'icon_key' => 'design',
            'image_url' => '/images/gigs/gig-product-packaging-design.jpg',
            'gallery_images' => ['/images/gigs/gig-product-packaging-design.jpg'],
            'tagline' => 'প্রফেশনাল প্রডাক্ট ও প্যাকেজিং ডিজাইন সেবা',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 3,
        ]);

        AgencyService::create([
            'title' => '৭. ক্লায়েন্ট ইংলিশ ও বিজনেস কনটেন্ট রাইটিং',
            'english_title' => 'Client English & Business Content Writing',
            'gig_title' => 'I will provide professional content writing in english for e-commerce businesses and blog posts services',
            'slug' => 'client-english-business-content',
            'category' => 'content',
            'badge_text' => 'কনটেন্ট ও বিজনেস',
            'badge_color' => 'emerald',
            'seller_level' => 'Level 2 Agency',
            'icon_key' => 'content',
            'image_url' => '/images/gigs/gig-content-writing-ecommerce.jpg',
            'gallery_images' => ['/images/gigs/gig-content-writing-ecommerce.jpg'],
            'tagline' => 'প্রফেশনাল কনটেন্ট রাইটিং সার্ভিস',
            'is_active' => true,
            'sort_order' => 7,
        ]);

        $response = $this->get(route('services'));

        $response->assertOk();
        $response->assertSee('gig-product-packaging-design.jpg');
        $response->assertSee('/images/gigs/gig-content-writing-ecommerce.jpg');

        $homeResponse = $this->get(route('home'));
        $homeResponse->assertOk();
        $homeResponse->assertSee('gig-product-packaging-design.jpg');
    }

    public function test_training_page_renders_compact_visual_methodology_bento_grid(): void
    {
        $response = $this->get(route('training'));

        $response->assertOk();
        // Check for 6-pillar visual bento grid items and tool chips
        $response->assertSee('SOFTWARE MASTERY');
        $response->assertSee('Photoshop');
        $response->assertSee('Figma');
        $response->assertSee('Fiverr গিগ র‍্যাংক');
        $response->assertSee('Upwork উইনিং প্রপোজাল');
        $response->assertSee('Zoom বায়ার ইন্টারভিউ');
        $response->assertSee('ব্যক্তিগত পিসি');
        $response->assertSee('পেইড ইন্টার্নশিপ');
    }
}

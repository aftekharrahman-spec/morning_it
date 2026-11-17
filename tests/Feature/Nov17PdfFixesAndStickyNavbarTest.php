<?php

namespace Tests\Feature;

use App\Models\AgencyService;
use App\Models\BlogPost;
use App\Models\Course;
use App\Models\PlatformReview;
use App\Models\Seminar;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Nov17PdfFixesAndStickyNavbarTest extends TestCase
{
    use RefreshDatabase;

    public function test_sticky_framer_motion_navbar_prevents_scroll_away_and_root_overflow_clip(): void
    {
        $res = $this->get(route('home'))->assertOk();

        // Root must use overflow-x-clip (not overflow-x-hidden which disables position:sticky)
        $res->assertSee('<html lang="en" class="scroll-smooth bg-white overflow-x-clip">', false);
        $res->assertDontSee('<html lang="en" class="scroll-smooth bg-white overflow-x-hidden">', false);

        // Navbar stays sticky at top and integrates Motion spring highlight pill + scrolled glass state without hover underline
        $res->assertSee('sticky top-0 z-50', false);
        $res->assertSee('morningStickyNavbar()', false);
        $res->assertSee('x-ref="navIndicator"', false);
        $res->assertDontSee('bottom-0.5 left-3 right-3 h-[2px]', false);
        $res->assertSee('moveIndicator($el)', false);
        $res->assertSee('resetIndicator()', false);
        $res->assertSee('motion@11.11.17/+esm', false);
    }

    public function test_hero_testimonials_render_full_quotes_and_untruncated_roles(): void
    {
        PlatformReview::create([
            'platform' => 'google',
            'platform_label' => 'Google Business',
            'reviewer_name' => 'Lamia Akter',
            'reviewer_title' => 'Service',
            'rating' => 5.0,
            'review_text' => 'মর্নিং-আইটির ডিজিটাল মার্কেটিং ও সোশ্যাল প্রমোশনের কাজগুলো অত্যন্ত প্রফেশনাল ছিল এবং সময়ের আগেই ডেলিভারি পেয়েছি।',
            'review_date' => '3 days ago',
            'is_active' => true,
            'order' => 1,
        ]);

        $res = $this->get(route('home'))->assertOk();
        $res->assertSee('Lamia Akter');
        // Quote paragraph must not clamp with line-clamp-2 and role title must not clip via truncate
        $res->assertDontSee('leading-snug line-clamp-2 pt-0.5', false);
        $res->assertDontSee('font-medium truncate" x-text="\'• \' + currentReview.title"', false);
    }

    public function test_footer_fixes_there_typo_and_links_privacy_policy_and_terms(): void
    {
        SiteSetting::set(
            'footer_description',
            'Morning-IT® is based in Bangladesh helping local enterprises to grow there online presence.',
            'footer'
        );

        $homeRes = $this->get(route('home'))->assertOk();
        $homeRes->assertSee('their online presence', false);
        $homeRes->assertDontSee('there online presence', false);
        $homeRes->assertSee(route('privacy'), false);
        $homeRes->assertSee(route('terms'), false);
        $homeRes->assertSee('Privacy Policy', false);
        $homeRes->assertSee('Terms of Service', false);

        $privacyRes = $this->get(route('privacy'))->assertOk();
        $privacyRes->assertSee('Privacy')
            ->assertSee('Information We Collect')
            ->assertSee('NID Identity')
            ->assertSee('৳100', false);

        $registerRes = $this->get(route('register'))->assertOk();
        $registerRes->assertSee(route('privacy'), false);
    }

    public function test_micro_jobs_heading_and_bangla_withdrawal_spelling_are_clean(): void
    {
        SiteSetting::set(
            'scholarship_heading_title',
            'Start your income journey by completing small tasks without any admission fee or admission.',
            'home'
        );
        SiteSetting::set('scholarship_check_2', 'দৈনিক সর্বোচ্চ ২ বার টাকা তুলা যাবে', 'home');

        $homeRes = $this->get(route('home'))->assertOk();
        $homeRes->assertSee('Start your income journey by completing small tasks without any admission fee.', false);
        $homeRes->assertDontSee('without any admission fee or admission.', false);
        $homeRes->assertSee('দৈনিক সর্বোচ্চ ২ বার টাকা তোলা যাবে', false);
        $homeRes->assertDontSee('তুলা', false);
    }

    public function test_agency_services_render_ordered_labels_formatted_prices_and_accurate_categories(): void
    {
        AgencyService::create([
            'title' => '১. লোগো ও ব্র্যান্ড আইডেন্টিটি',
            'english_title' => 'Logo Design & Brand Identity',
            'slug' => 'logo-branding-test',
            'category' => 'branding',
            'icon_key' => 'logo',
            'tagline' => 'Logo solution',
            'starting_price' => '৳ ১,৫০০+',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        AgencyService::create([
            'title' => '২. গ্রাফিক ডিজাইন ও UI/UX ইন্টারফেস',
            'english_title' => 'Graphic Design & Cover Photo UI/UX',
            'gig_title' => 'I will design social cover photo, packaging mockup and Figma UI/UX',
            'slug' => 'graphic-design-uiux-test',
            'category' => 'uiux',
            'icon_key' => 'design',
            'tagline' => 'UI/UX solution',
            'starting_price' => '৳ ২,২০০+',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        AgencyService::create([
            'title' => 'প্রডাক্ট ও প্যাকেজ ডিজাইন',
            'english_title' => 'Product & Package Design',
            'slug' => 'product-package-design-test',
            'category' => 'packaging',
            'icon_key' => 'design',
            'tagline' => 'Package solution',
            'starting_price' => '1499',
            'sort_order' => 3,
            'is_active' => true,
            'is_featured' => true,
        ]);

        AgencyService::create([
            'title' => 'কভার ফটো এবং সোশ্যাল মিডিয়া পোস্ট ডিজাইন',
            'english_title' => 'Cover Photo & Social Media Design',
            'slug' => 'cover-photo-social-test',
            'category' => 'cover_design',
            'icon_key' => 'design',
            'tagline' => 'Social cover design',
            'starting_price' => '499+',
            'sort_order' => 4,
            'is_active' => true,
        ]);

        $homeRes = $this->get(route('home'))->assertOk();
        $homeRes->assertSeeInOrder([
            '৳ ১,৫০০ + Logo &amp; Branding',
            '৳ ২,২০০ + Graphic &amp; UI/UX',
            '৳ ১,৪৯৯ + Product &amp; Package Design',
            '৳ ৪৯৯ + Cover Photo Design',
        ], false);
        // Numeric 1499 and 499+ are normalized cleanly without unspaced category gluing
        $homeRes->assertDontSee('1499Graphic', false);
        $homeRes->assertDontSee('499+Graphic', false);
        $homeRes->assertDontSee('৳ ১,৫০০+Logo', false);
        $homeRes->assertSee('Product &amp; Package Design', false);
        $homeRes->assertSee('Cover Photo Design', false);
    }

    public function test_flagship_skill_chips_fix_ai_openai_and_vuejs_capitalization(): void
    {
        SiteSetting::set('flagship_skills_list', json_encode([
            [
                'title' => 'Laravel & PHP Development',
                'subtitle' => 'Laravel, PHP, Vue.Js, & React',
                'icon' => 'web',
                'color' => 'blue',
            ],
            [
                'title' => 'Ai Prompt Engineering & Automation',
                'subtitle' => 'n8n, Zapier, OpenAi, & Others',
                'icon' => 'ai',
                'color' => 'emerald',
            ],
        ]), 'home');

        $homeRes = $this->get(route('home'))->assertOk();
        $homeRes->assertSee('AI Prompt Engineering &amp; Automation', false);
        $homeRes->assertSee('OpenAI', false);
        $homeRes->assertSee('Vue.js', false);
        $homeRes->assertDontSee('Ai Prompt Engineering', false);
        $homeRes->assertDontSee('OpenAi', false);
        $homeRes->assertDontSee('Vue.Js', false);
    }

    public function test_seminar_posters_fit_uncropped_inside_cards_on_home_and_seminars_page(): void
    {
        Seminar::create([
            'title' => 'ফ্রিল্যান্সিং ও AI মাস্টারক্লাস',
            'category' => 'Career Workshop',
            'speaker_name' => 'Aftekhar Habib',
            'platform' => 'Google Meet',
            'meet_link' => 'https://meet.google.com/abc-defg-hij',
            'start_at' => now()->addDays(2),
            'thumbnail' => 'images/morning-it-training-lab-banner.jpg',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $homeRes = $this->get(route('home'))->assertOk();
        $homeRes->assertSee('relative z-10 w-full h-full object-contain', false);

        $semRes = $this->get(route('seminars.index'))->assertOk();
        $semRes->assertSee('relative z-10 w-full h-full object-contain', false);
    }

    public function test_blog_articles_sort_newest_first_and_ai_article_uses_dedicated_image(): void
    {
        $this->assertFileExists(public_path('images/blogs/blog-ai-prompt-engineering.jpg'));

        $blogRes = $this->get(route('blog.index'))->assertOk();
        $blogRes->assertSee('images/blogs/blog-ai-prompt-engineering.jpg', false);

        // Verify newest-first chronological ordering without Nov 05 appearing before Nov 07/06
        $blogRes->assertSeeInOrder([
            'Nov 16, 2026',
            'Nov 15, 2026',
            'Nov 14, 2026',
            'Nov 13, 2026',
            'Nov 12, 2026',
            'Nov 07, 2026',
            'Nov 06, 2026',
            'Nov 05, 2026',
        ]);

        $aiPost = BlogPost::where('slug', 'ai-prompt-engineering-faster-design-workflow')->first();
        $this->assertNotNull($aiPost);
        $this->assertSame('images/blogs/blog-ai-prompt-engineering.jpg', $aiPost->thumbnail);
    }

    public function test_terms_payout_currency_and_course_equal_discount_strikethrough_are_clean(): void
    {
        $termsRes = $this->get(route('terms'))->assertOk();
        $termsRes->assertSee('৳100.', false);
        $termsRes->assertDontSee('৳ 100 BDT', false);

        $instructor = User::create([
            'name' => 'Course Instructor',
            'email' => 'course.inst@morningit.org',
            'phone' => '01700000188',
            'role' => 'instructor',
            'password' => 'Pass@2026',
            'is_active' => true,
            'is_approved' => true,
        ]);

        // Equal discount_price == price must NOT render fake strikethrough
        $noDiscountCourse = Course::create([
            'title' => 'Website Design & Development Complete Course with AI Agents',
            'slug' => 'website-design-development-complete-course-with-ai-agents',
            'category' => 'Web Development',
            'instructor_id' => $instructor->id,
            'short_description' => 'Full web development course',
            'full_curriculum' => "1. HTML & CSS\n2. Laravel & AI",
            'duration_weeks' => 16,
            'price' => 8000,
            'discount_price' => 8000,
            'total_lessons' => 40,
            'is_approved' => true,
            'status' => 'approved',
        ]);

        $showNoDiscount = $this->get(route('courses.show', $noDiscountCourse->slug))->assertOk();
        $showNoDiscount->assertSee('৳ 8,000', false);
        $showNoDiscount->assertDontSee('line-through', false);

        // Real discount_price < price DOES show strikethrough
        $realDiscountCourse = Course::create([
            'title' => 'Pro Freelancing Batch',
            'slug' => 'pro-freelancing-batch',
            'category' => 'Freelancing',
            'instructor_id' => $instructor->id,
            'short_description' => 'Pro batch',
            'full_curriculum' => '1. Basics',
            'duration_weeks' => 12,
            'price' => 12000,
            'discount_price' => 8000,
            'total_lessons' => 30,
            'is_approved' => true,
            'status' => 'approved',
        ]);

        $showRealDiscount = $this->get(route('courses.show', $realDiscountCourse->slug))->assertOk();
        $showRealDiscount->assertSee('৳ 12,000', false);
        $showRealDiscount->assertSee('line-through', false);
        $showRealDiscount->assertSee('৳ 8,000', false);
    }
}

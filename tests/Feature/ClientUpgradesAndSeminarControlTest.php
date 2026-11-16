<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\NewsletterSubscriber;
use App\Models\Seminar;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ClientUpgradesAndSeminarControlTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Principal Admin',
            'email' => 'principal.admin@morningit.org',
            'phone' => '01700000999',
            'role' => 'admin',
            'password' => 'password123',
            'is_active' => true,
            'is_approved' => true,
        ]);
    }

    private function createStudent(string $email = 'student@morningit.org', string $phone = '01711111222'): User
    {
        return User::create([
            'name' => 'Test Student',
            'email' => $email,
            'phone' => $phone,
            'role' => 'student',
            'password' => 'password123',
            'is_active' => true,
            'is_approved' => true,
        ]);
    }

    private function createInstructor(): User
    {
        return User::create([
            'name' => 'Senior Mentor',
            'email' => 'mentor@morningit.org',
            'phone' => '01722222333',
            'role' => 'instructor',
            'password' => 'password123',
            'is_active' => true,
            'is_approved' => true,
        ]);
    }

    public function test_top_header_navbar_includes_courses_about_and_contact_in_desktop_and_mobile(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);

        $html = $response->getContent();
        $this->assertGreaterThanOrEqual(2, substr_count($html, 'href="' . route('courses.index') . '"'));
        $this->assertGreaterThanOrEqual(2, substr_count($html, 'href="' . route('about') . '"'));
        $this->assertGreaterThanOrEqual(2, substr_count($html, 'href="' . route('contact') . '"'));
    }

    public function test_migration_fixes_legacy_typos_video_setting_and_seeds_fresh_active_seminars(): void
    {
        $this->assertSame('/videos/micro-jobs-promo-video.mp4', SiteSetting::get('hero_media_video'));
        $this->assertSame('video', SiteSetting::get('hero_media_type'));
        $this->assertSame('/videos/micro-jobs-promo-video.mp4', SiteSetting::get('scholarship_media_video'));
        $this->assertSame('video', SiteSetting::get('scholarship_media_type'));
        $this->assertSame('Micro Jobs Program', SiteSetting::get('scholarship_program_title'));
        $this->assertStringContainsString('24/7', (string) SiteSetting::get('sec2_desc'));
        $this->assertStringNotContainsString('20/7', (string) SiteSetting::get('sec2_desc'));
        $this->assertStringNotContainsString('Confirm There Maximum Growth', (string) SiteSetting::get('hero_subtitle'));
        $this->assertSame('2,400+', SiteSetting::get('home_stat_1_number'));
        $this->assertSame('2,400+', SiteSetting::get('home_stat_3_number'));
        $this->assertSame('2,400+', SiteSetting::get('about_stat_3_number'));
        $this->assertSame('', (string) SiteSetting::get('contact_hero_city', ''));

        $activeUpcomingCount = Seminar::where('is_active', true)
            ->where('start_at', '>', now())
            ->count();

        $this->assertGreaterThanOrEqual(4, $activeUpcomingCount);

        $seminars = Seminar::where('is_active', true)->get();
        foreach ($seminars as $seminar) {
            $this->assertNotEmpty($seminar->thumbnail);
            $this->assertNotEmpty($seminar->thumbnail_url);
        }

        $publicSeminarsRes = $this->get(route('seminars.index'));
        $publicSeminarsRes->assertStatus(200);
        $publicSeminarsRes->assertSee($seminars->first()->title, false);
    }

    public function test_homepage_and_video_modal_self_heal_typos_stats_and_missing_video_paths(): void
    {
        // Simulate legacy broken CMS settings in DB
        SiteSetting::set('hero_subtitle', 'Helping Students & Organizations Confirm There Maximum Growth With Practical Skills.', 'home');
        SiteSetting::set('sec2_desc', 'Practical curriculum with 20/7 mentor support.', 'home');
        SiteSetting::set('scholarship_program_title', 'Micro Jobs Progrum', 'home');
        SiteSetting::set('scholarship_media_video', '/uploads/cms/media_1789826099_missing404.mp4', 'home');
        SiteSetting::set('home_stat_1_number', '2,400+', 'home');
        SiteSetting::set('home_stat_3_number', '1,850+', 'home');
        SiteSetting::set('home_stat_4_number', '20/7', 'home');

        $homeRes = $this->get(route('home'));
        $homeRes->assertStatus(200);

        $homeRes->assertSee('Confirm Their Maximum Growth', false);
        $homeRes->assertDontSee('Confirm There Maximum Growth', false);

        $homeRes->assertSee('Micro Jobs Program', false);
        $homeRes->assertDontSee('Micro Jobs Progrum', false);

        $homeRes->assertSee('24/7', false);
        $homeRes->assertDontSee('20/7', false);

        $homeRes->assertSee('/videos/micro-jobs-promo-video.mp4', false);
        $homeRes->assertDontSee('media_1789826099_missing404.mp4', false);
        $homeRes->assertDontSee('dQw4w9WgXcQ', false);

        // Both Students Trained and Successful Graduates stats align cleanly to 2,400+
        $homeRes->assertDontSee('>1,850+<', false);
        $homeRes->assertDontSee('>1,875+<', false);
        $this->assertSame(2, substr_count($homeRes->getContent(), '>2,400+<'));
    }

    public function test_about_page_aligns_student_and_graduate_stats_to_2400_plus(): void
    {
        SiteSetting::set('about_stat_1_number', '2,400+', 'about');
        SiteSetting::set('about_stat_3_number', '1,850+', 'about');

        $aboutRes = $this->get(route('about'));
        $aboutRes->assertStatus(200);
        $aboutRes->assertSee('2,400+', false);
        $aboutRes->assertDontSee('>1,850+<', false);
        $aboutRes->assertDontSee('>1,875+<', false);
        $aboutRes->assertDontSee('>1875+<', false);

        // Even legacy 1875+ or 2400+ overrides normalize cleanly to 2,400+
        SiteSetting::set('about_stat_3_number', '1875+', 'about');
        $aboutRes2 = $this->get(route('about'));
        $aboutRes2->assertStatus(200);
        $aboutRes2->assertDontSee('>1875+<', false);
        $this->assertSame(2, substr_count($aboutRes2->getContent(), '>2,400+<'));
    }

    public function test_training_courses_and_contact_updates_render_accurately(): void
    {
        $mentor = $this->createInstructor();
        $modules = [];
        for ($i = 1; $i <= 12; $i++) {
            $modules[] = ['title' => "Module {$i}: Sample Skill", 'topics' => ['Topic A']];
        }

        $course = Course::create([
            'title' => '12 Module Graphic Design Program',
            'slug' => 'twelve-module-graphic-program',
            'category' => 'Graphic Design',
            'instructor_id' => $mentor->id,
            'thumbnail' => 'images/graphic-design-brand-identity-training.jpg',
            'short_description' => '12 modules program.',
            'full_curriculum' => json_encode($modules),
            'duration_weeks' => 52,
            'price' => 21000,
            'total_students' => 640,
            'status' => 'approved',
            'is_published' => true,
        ]);

        SiteSetting::set('training_featured_course_id', (string) $course->id, 'training');
        SiteSetting::set('training_spotlight_modules_enabled', '1', 'training');

        // Training page shows ১২টি পাওয়ারফুল মডিউল instead of ৮টি
        $trainingRes = $this->get(route('training'));
        $trainingRes->assertStatus(200);
        $trainingRes->assertSee('১২টি পাওয়ারফুল মডিউল — কী কী শিখবেন ভেতরে', false);
        $trainingRes->assertDontSee('৮টি পাওয়ারফুল মডিউল', false);

        // Courses page shows ২,৪০০+ সফল শিক্ষার্থী instead of ১,৮৫০+
        $coursesRes = $this->get(route('courses.index'));
        $coursesRes->assertStatus(200);
        $coursesRes->assertSee('২,৪০০+ সফল শিক্ষার্থী', false);
        $coursesRes->assertDontSee('১,৮৫০+ সফল শিক্ষার্থী', false);

        // Contact page removes Chapainawabganj from title, hero headline & map landmark while preserving campus address
        SiteSetting::set('contact_hero_city', 'Chapainawabganj', 'contact');
        SiteSetting::set('contact_map_title', 'সরাসরি আমাদের ক্যাম্পাস ভিজিট করুন', 'contact');
        SiteSetting::set('contact_map_landmark', 'Morning-IT Campus (ক্যাম্পাস ল্যাব ও স্টুডেন্ট সাপোর্ট সেন্টার)', 'contact');
        SiteSetting::set('site_address', 'Morning-IT Office, Rohanpur, Gomastapur, Chapainawabganj, Rajshahi Division, Bangladesh', 'contact');

        $contactRes = $this->get(route('contact'));
        $contactRes->assertStatus(200);
        $contactRes->assertSee('<title>Contact Us &amp; Campus Location — Morning-IT</title>', false);
        $contactRes->assertDontSee('data-cms-text="contact_hero_city"', false);
        $contactRes->assertSee('Morning-IT Campus (ক্যাম্পাস ল্যাব ও স্টুডেন্ট সাপোর্ট সেন্টার)', false);
        $contactRes->assertDontSee('Morning-IT Campus, Chapainawabganj Sadar', false);
        $contactRes->assertSee('Morning-IT Office, Rohanpur, Gomastapur, Chapainawabganj, Rajshahi Division, Bangladesh', false);
    }

    public function test_courses_catalog_never_shows_zero_students_and_auto_increments_on_enrollment_approval(): void
    {
        $mentor = $this->createInstructor();

        $cohortCourse = Course::create([
            'title' => 'Approved Graphic Design Cohort',
            'slug' => 'approved-graphic-cohort',
            'category' => 'Graphic Design',
            'instructor_id' => $mentor->id,
            'thumbnail' => 'images/graphic-design-brand-identity-training.jpg',
            'short_description' => 'Design mastery cohort.',
            'full_curriculum' => '[]',
            'duration_weeks' => 16,
            'price' => 12000,
            'total_students' => 640,
            'status' => 'approved',
            'is_published' => true,
        ]);

        $freshZeroCourse = Course::create([
            'title' => 'Brand New UI UX Batch',
            'slug' => 'brand-new-ui-ux-batch',
            'category' => 'UI/UX Design',
            'instructor_id' => $mentor->id,
            'thumbnail' => 'images/training-uiux-design-banner.jpg',
            'short_description' => 'Fresh batch.',
            'full_curriculum' => '[]',
            'duration_weeks' => 12,
            'price' => 15000,
            'total_students' => 0,
            'status' => 'approved',
            'is_published' => true,
        ]);

        $catalogRes = $this->get(route('courses.index'));
        $catalogRes->assertStatus(200);
        $catalogRes->assertSee('640+ স্টুডেন্ট', false);
        $catalogRes->assertSee('ভর্তি চলছে (নতুন ব্যাচ)', false);
        $catalogRes->assertDontSee('>0 স্টুডেন্ট<', false);
        $catalogRes->assertDontSee('০ স্টুডেন্ট', false);

        // Admin inline student count update + enrollment approval idempotency
        $admin = $this->createAdmin();
        $student = $this->createStudent();

        $this->actingAs($admin)
            ->post(route('admin.courses.update-students', $freshZeroCourse->id), [
                'total_students' => 325,
            ])
            ->assertRedirect();

        $this->assertSame(325, $freshZeroCourse->fresh()->total_students);

        $enrollment = Enrollment::create([
            'course_id' => $freshZeroCourse->id,
            'user_id' => $student->id,
            'name' => $student->name,
            'email' => $student->email,
            'phone' => $student->phone,
            'payment_method' => 'bkash',
            'transaction_id' => 'TRX987654',
            'amount' => 15000,
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.enrollments.approve', $enrollment->id))
            ->assertRedirect();

        $this->assertSame('approved', $enrollment->fresh()->status);
        $this->assertSame(326, $freshZeroCourse->fresh()->total_students);

        // Re-approving same enrollment must remain idempotent
        $this->actingAs($admin)
            ->post(route('admin.enrollments.approve', $enrollment->id))
            ->assertRedirect();

        $this->assertSame(326, $freshZeroCourse->fresh()->total_students);
    }

    public function test_admin_seminar_control_studio_uploads_banner_controls_visibility_and_syncs_to_homepage(): void
    {
        $admin = $this->createAdmin();
        $student = $this->createStudent('nonadmin@morningit.org', '01733333444');

        // Non-admin access must be blocked (redirected for web, 403 for JSON)
        $this->actingAs($student)
            ->get(route('admin.seminars.index'))
            ->assertRedirect(route('login'));

        $this->actingAs($student)
            ->getJson(route('admin.seminars.index'))
            ->assertForbidden();

        // Admin views upgraded seminar control studio
        $studioRes = $this->actingAs($admin)->get(route('admin.seminars.index'));
        $studioRes->assertStatus(200);
        $studioRes->assertSee('পাবলিক সেমিনার পেজ ও হোমপেজ সেকশন কন্ট্রোল', false);

        $uploadedBannerPath = null;

        try {
            $bannerFile = UploadedFile::fake()->image('seminar-promo-banner.jpg', 1200, 675);

            $createRes = $this->actingAs($admin)->post(route('admin.seminars.store'), [
                'title' => 'AI Product Design & Freelance Studio Seminar',
                'category' => 'UI/UX Design',
                'speaker_name' => 'Aftekhar Habib',
                'speaker_title' => 'Principal Product Architect',
                'platform' => 'Google Meet & Campus Lab',
                'venue' => 'Chapainawabganj Campus & Online',
                'meet_link' => 'https://meet.google.com/new-admin-seminar',
                'start_at' => now()->addDays(4)->format('Y-m-d\TH:i'),
                'banner_badge' => '🔥 Hot Workshop',
                'max_seats' => 300,
                'sort_order' => 1,
                'is_featured' => 1,
                'is_active' => 1,
                'thumbnail_file' => $bannerFile,
            ]);
            $createRes->assertRedirect();

            $createdSeminar = Seminar::where('title', 'AI Product Design & Freelance Studio Seminar')->firstOrFail();
            $this->assertTrue((bool) $createdSeminar->is_active);
            $this->assertTrue((bool) $createdSeminar->is_featured);
            $this->assertSame('🔥 Hot Workshop', $createdSeminar->banner_badge);
            $this->assertSame(300, $createdSeminar->max_seats);
            $this->assertStringStartsWith('uploads/seminars/seminar_banner_', (string) $createdSeminar->thumbnail);

            $uploadedBannerPath = public_path($createdSeminar->thumbnail);
            $this->assertFileExists($uploadedBannerPath);

            // Homepage Section 6 must immediately reflect this active seminar & custom uploaded banner
            $homeRes = $this->get(route('home'));
            $homeRes->assertStatus(200);
            $homeRes->assertSee('AI Product Design &amp; Freelance Studio Seminar', false);
            $homeRes->assertSee($createdSeminar->thumbnail_url, false);
            $homeRes->assertSee(route('seminars.index'), false);

            // Public /seminars shows it too
            $this->get(route('seminars.index'))
                ->assertStatus(200)
                ->assertSee('AI Product Design &amp; Freelance Studio Seminar', false)
                ->assertSee('Principal Product Architect', false);

            // Hide (toggle active -> draft): must vanish from public /seminars and homepage
            $this->actingAs($admin)
                ->post(route('admin.seminars.toggle-active', $createdSeminar->id))
                ->assertRedirect();

            $this->assertFalse((bool) $createdSeminar->fresh()->is_active);

            $this->flushSession();
            auth()->logout();

            $this->get(route('seminars.index'))
                ->assertStatus(200)
                ->assertViewHas('classes', fn ($classes) => !$classes->contains('id', $createdSeminar->id))
                ->assertDontSee('AI Product Design &amp; Freelance Studio Seminar', false);

            $this->get(route('home'))
                ->assertStatus(200)
                ->assertDontSee('AI Product Design &amp; Freelance Studio Seminar', false);

            // Admin draft filter still finds it
            $this->actingAs($admin)
                ->get(route('admin.seminars.index', ['status' => 'draft']))
                ->assertStatus(200)
                ->assertSee('AI Product Design &amp; Freelance Studio Seminar', false);

            // Re-publish, toggle featured, and duplicate with preserved banner
            $this->actingAs($admin)->post(route('admin.seminars.toggle-active', $createdSeminar->id))->assertRedirect();
            $this->actingAs($admin)->post(route('admin.seminars.toggle-featured', $createdSeminar->id))->assertRedirect();
            $this->actingAs($admin)->post(route('admin.seminars.duplicate', $createdSeminar->id))->assertRedirect();

            $cloned = Seminar::where('title', 'AI Product Design & Freelance Studio Seminar (নতুন সেশন)')->first();
            $this->assertNotNull($cloned);
            $this->assertSame($createdSeminar->thumbnail, $cloned->thumbnail);

            // Preset banner creation
            $this->actingAs($admin)->post(route('admin.seminars.store'), [
                'title' => 'Performance Marketing Growth Seminar',
                'category' => 'Digital Marketing',
                'speaker_name' => 'Growth Lead',
                'platform' => 'Google Meet',
                'meet_link' => 'https://meet.google.com/preset-banner-test',
                'start_at' => now()->addDays(9)->format('Y-m-d\TH:i'),
                'thumbnail_preset' => 'images/seminar-digital-marketing.jpg',
                'is_active' => 1,
            ])->assertRedirect();

            $presetSeminar = Seminar::where('title', 'Performance Marketing Growth Seminar')->firstOrFail();
            $this->assertSame('images/seminar-digital-marketing.jpg', $presetSeminar->thumbnail);

            // Update public seminar header settings
            $this->actingAs($admin)->post(route('admin.seminars.settings'), [
                'section_seminars_enabled' => '1',
                'seminars_hero_badge' => 'LIVE CAREER BOOTCAMP',
                'seminars_hero_title' => 'Masterclass & Weekly Seminars Hub',
                'seminars_hero_subtitle' => 'Updated subtitle for seminars hub.',
                'sec_seminars_title' => 'Upcoming Career Seminars 2026',
                'sec_seminars_desc' => 'Join our mentors live every week.',
            ])->assertRedirect();

            $this->get(route('seminars.index'))
                ->assertStatus(200)
                ->assertSee('Masterclass &amp; Weekly Seminars Hub', false)
                ->assertSee('LIVE CAREER BOOTCAMP', false);
        } finally {
            if ($uploadedBannerPath && file_exists($uploadedBannerPath)) {
                @unlink($uploadedBannerPath);
            }
        }
    }

    public function test_blog_index_contains_new_knowledge_sections_search_and_newsletter_subscription(): void
    {
        $blogRes = $this->get(route('blog.index'));
        $blogRes->assertStatus(200);

        $blogRes->assertSee('এডিটরের নির্বাচিত গাইড (Featured)', false);
        $blogRes->assertSee('ক্রিয়েটিভ ক্যারিয়ার রোডম্যাপ ও লার্নিং ট্র্যাক', false);
        $blogRes->assertSee('ফ্রিল্যান্সিং ও মার্কেটপ্লেস সাকসেস চেকলিস্ট', false);
        $blogRes->assertSee('নিউজলেটারে যুক্ত হোন', false);

        // Search filter empty state includes reset action
        $emptySearchRes = $this->get(route('blog.index', ['search' => 'NonExistentKeywordXYZ99']));
        $emptySearchRes->assertStatus(200);
        $emptySearchRes->assertSee('কোনো ব্লগ আর্টিকেল পাওয়া যায়নি', false);
        $emptySearchRes->assertSee('সকল আর্টিকেল দেখুন', false);

        // Newsletter subscription works via AJAX JSON
        $subRes = $this->postJson(route('newsletter.subscribe'), [
            'email' => 'reader.upgrade@morningit.org',
        ]);
        $subRes->assertStatus(200)->assertJson(['success' => true]);
        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'reader.upgrade@morningit.org',
            'is_active' => 1,
        ]);
    }

    public function test_contact_page_displays_interactive_map_and_admin_can_customize_map_cms(): void
    {
        $contactRes = $this->get(route('contact'));
        $contactRes->assertStatus(200);
        $contactRes->assertSee('id="campus-map"', false);
        $contactRes->assertSee('<iframe', false);
        $contactRes->assertSee('output=embed', false);
        $contactRes->assertSee('গুগল ম্যাপে ডিরেকশন দেখুন', false);

        $admin = $this->createAdmin();

        $cmsRes = $this->actingAs($admin)->get(route('admin.content.index', ['tab' => 'contact']));
        $cmsRes->assertStatus(200);
        $this->assertSame(1, substr_count($cmsRes->getContent(), 'name="contact_map_embed_url"'));

        $this->actingAs($admin)->post(route('admin.content.update'), [
            'group' => 'contact',
            'tab' => 'contact',
            'contact_map_embed_url' => 'https://maps.google.com/maps?q=Chapainawabganj+College+Road&output=embed',
            'contact_map_directions_url' => 'https://www.google.com/maps/search/?api=1&query=Chapainawabganj+College+Road',
            'contact_map_landmark' => 'Morning-IT New Campus Lab, College Road, Chapainawabganj',
        ])->assertRedirect();

        $updatedContactRes = $this->get(route('contact'));
        $updatedContactRes->assertStatus(200);
        $updatedContactRes->assertSee('Morning-IT New Campus Lab, College Road, Chapainawabganj', false);
        $updatedContactRes->assertSee('Chapainawabganj+College+Road', false);
    }

    public function test_admin_can_edit_and_delete_seminar_and_unsafe_upload_is_blocked(): void
    {
        $admin = $this->createAdmin();

        $seminar = Seminar::create([
            'title' => 'Original Seminar Banner Title',
            'category' => 'Graphic Design',
            'speaker_name' => 'Initial Speaker',
            'platform' => 'Google Meet',
            'meet_link' => 'https://meet.google.com/initial-room',
            'start_at' => now()->addDays(5),
            'thumbnail' => 'images/seminar-logo-design.jpg',
            'is_active' => true,
        ]);

        // Update seminar fields and switch banner preset
        $this->actingAs($admin)
            ->put(route('admin.seminars.update', $seminar->id), [
                'title' => 'Updated Seminar Banner Title',
                'category' => 'Web Development',
                'speaker_name' => 'Senior Architect',
                'speaker_title' => 'Lead Instructor',
                'platform' => 'Zoom & Campus Lab',
                'venue' => 'Room 401',
                'meet_link' => 'https://meet.google.com/updated-room',
                'start_at' => now()->addDays(6)->format('Y-m-d\TH:i'),
                'banner_badge' => '🔥 Updated Badge',
                'max_seats' => 150,
                'sort_order' => 2,
                'is_active' => 1,
                'is_featured' => 1,
                'thumbnail_preset' => 'images/training/training-web-design-development.jpg',
            ])
            ->assertRedirect();

        $freshSeminar = $seminar->fresh();
        $this->assertSame('Updated Seminar Banner Title', $freshSeminar->title);
        $this->assertSame('images/training/training-web-design-development.jpg', $freshSeminar->thumbnail);
        $this->assertSame('🔥 Updated Badge', $freshSeminar->banner_badge);
        $this->assertSame(150, $freshSeminar->max_seats);

        // Unsafe double-extension upload must fail validation
        $unsafeFile = UploadedFile::fake()->image('exploit.php.jpg', 100, 100);
        $this->actingAs($admin)
            ->postJson(route('admin.seminars.store'), [
                'title' => 'Blocked Upload Seminar',
                'category' => 'Career',
                'speaker_name' => 'Tester',
                'platform' => 'Google Meet',
                'meet_link' => 'https://meet.google.com/blocked-room',
                'start_at' => now()->addDays(3)->format('Y-m-d\TH:i'),
                'thumbnail_file' => $unsafeFile,
            ])
            ->assertStatus(422);

        $this->assertDatabaseMissing('seminars', ['title' => 'Blocked Upload Seminar']);

        // Delete seminar
        $this->actingAs($admin)
            ->delete(route('admin.seminars.destroy', $seminar->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('seminars', ['id' => $seminar->id]);
    }

    public function test_course_detail_page_avoids_zero_students_and_resolves_video_playback(): void
    {
        $mentor = $this->createInstructor();

        $course = Course::create([
            'title' => 'Master Full Stack Development',
            'slug' => 'master-full-stack-dev',
            'category' => 'Web Development',
            'instructor_id' => $mentor->id,
            'thumbnail' => 'images/training/training-web-design-development.jpg',
            'short_description' => 'Full stack mastery course.',
            'full_curriculum' => '[]',
            'duration_weeks' => 24,
            'total_lessons' => 48,
            'price' => 18000,
            'total_students' => 0,
            'status' => 'approved',
            'is_published' => true,
        ]);

        $showRes = $this->get(route('courses.show', $course->slug));
        $showRes->assertStatus(200);
        $showRes->assertSee('Admission Open', false);
        $showRes->assertDontSee('0+ Students', false);
    }

    public function test_hero_and_micro_jobs_play_promo_video_and_admin_can_upload_replace_and_sync(): void
    {
        // 1. Live homepage defaults play micro-jobs-promo-video.mp4 cleanly inside frames without screen-clutter overlays
        $videoPath = public_path('videos/micro-jobs-promo-video.mp4');
        $this->assertFileExists($videoPath);
        $this->assertLessThan(5 * 1024 * 1024, filesize($videoPath));

        // Verify faststart optimization (moov atom must precede mdat atom so playback starts instantly)
        $headChunk = file_get_contents($videoPath, false, null, 0, 128);
        $moovPos = strpos($headChunk, 'moov');
        $mdatPos = strpos($headChunk, 'mdat');
        $this->assertNotFalse($moovPos);
        $this->assertTrue($mdatPos === false || $moovPos < $mdatPos);
        $this->assertFileExists(public_path('images/micro-jobs-video-poster.jpg'));

        $homeRes = $this->get(route('home'));
        $homeRes->assertStatus(200);
        $homeHtml = $homeRes->getContent();
        $homeRes->assertSee('data-cms-video="hero_media_video"', false);
        $homeRes->assertSee('data-cms-video="scholarship_media_video"', false);
        $homeRes->assertSee('micro-jobs-video-poster.jpg', false);
        $homeRes->assertSee('data-lazy-autoplay="true"', false);
        $homeRes->assertDontSee('animate-float', false);
        $homeRes->assertDontSee('>Promo Video<', false);
        $this->assertGreaterThanOrEqual(2, substr_count($homeHtml, 'micro-jobs-promo-video.mp4'));

        // Verify exact section order swap: Hero -> Micro Jobs (#scholarship) -> Agency Services -> ... -> Training Partners -> Lab (#lab) -> Newsletter
        $posHero = strpos($homeHtml, 'data-section-id="hero"');
        $posMicroJobs = strpos($homeHtml, 'data-section-id="scholarship"');
        $posAgencyServices = strpos($homeHtml, 'data-section-id="agency_services"');
        $posTrainingPartners = strpos($homeHtml, 'data-section-id="training_partners"');
        $posLab = strpos($homeHtml, 'data-section-id="lab"');
        $posNewsletter = strpos($homeHtml, 'data-section-id="newsletter"');

        $this->assertNotFalse($posHero);
        $this->assertNotFalse($posMicroJobs);
        $this->assertNotFalse($posAgencyServices);
        $this->assertNotFalse($posLab);
        $this->assertLessThan($posMicroJobs, $posHero);
        $this->assertLessThan($posAgencyServices, $posMicroJobs);
        $this->assertLessThan($posLab, $posTrainingPartners);
        $this->assertLessThan($posNewsletter, $posLab);

        // 2. Admin Panel renders Hero Video & Micro Jobs Video controls
        $admin = $this->createAdmin();
        $cmsRes = $this->actingAs($admin)->get(route('admin.content.index'));
        $cmsRes->assertStatus(200);
        $cmsRes->assertSee('কার্ড ০: হিরো সেকশন ভিডিও, ব্যানার ও হেডলাইন', false);
        $cmsRes->assertSee('name="hero_media_video"', false);
        $cmsRes->assertSee('name="scholarship_media_video"', false);
        $cmsRes->assertSee('মাইক্রো-জবস প্রোমো ভিডিও সেট করুন', false);

        // 3. Admin uploads a replacement MP4 file via upload-media endpoint and syncs to both sections
        $mp4Bytes = hex2bin('000000206674797069736f6d0000020069736f6d69736f32617663316d703431') . str_repeat("\0", 512);
        $fakeVideo = UploadedFile::fake()->createWithContent('updated-promo.mp4', $mp4Bytes);
        $uploadedFullPath = null;

        try {
            $uploadRes = $this->actingAs($admin)->postJson(route('admin.content.upload-media'), [
                'file' => $fakeVideo,
            ]);
            $uploadRes->assertStatus(200)->assertJson(['success' => true]);
            $uploadedUrl = (string) $uploadRes->json('url');
            $this->assertStringContainsString('uploads/cms/media_', $uploadedUrl);
            $uploadedFullPath = public_path(ltrim($uploadedUrl, '/'));
            $this->assertFileExists($uploadedFullPath);

            // Admin updates Hero and syncs same video to Micro Jobs Program
            $this->actingAs($admin)->post(route('admin.content.update'), [
                'group' => 'home',
                'tab' => 'home',
                'hero_media_type' => 'video',
                'hero_media_video' => $uploadedUrl,
                'sync_to_micro_jobs' => '1',
            ])->assertRedirect();

            $this->assertSame($uploadedUrl, SiteSetting::get('hero_media_video'));
            $this->assertSame($uploadedUrl, SiteSetting::get('scholarship_media_video'));

            $updatedHome = $this->get(route('home'))->assertStatus(200)->getContent();
            $this->assertGreaterThanOrEqual(2, substr_count($updatedHome, ltrim($uploadedUrl, '/')));

            // Admin can switch Hero back to Image mode independently
            $this->actingAs($admin)->post(route('admin.content.update'), [
                'group' => 'home',
                'tab' => 'home',
                'hero_media_type' => 'image',
                'hero_image_url' => '/images/hero-real-students.jpg',
            ])->assertRedirect();

            $this->get(route('home'))
                ->assertStatus(200)
                ->assertDontSee('data-cms-video="hero_media_video"', false)
                ->assertSee('data-cms-image="hero_image_url"', false)
                ->assertSee('data-cms-video="scholarship_media_video"', false);
        } finally {
            if ($uploadedFullPath && file_exists($uploadedFullPath)) {
                @unlink($uploadedFullPath);
            }
        }
    }

    public function test_pdf_blog_articles_and_three_pdf_seminars_are_live_and_oct_2_seminar_retired(): void
    {
        // 1. Verify all 6 PDF Blog Articles exist, are published, and render cleanly
        $expectedSlugs = [
            'fiverr-first-order-5-proven-tips',
            'photoshop-10-seconds-background-remove',
            'logo-design-pricing-guide-for-beginners',
            '20-english-sentences-for-client-communication',
            'upwork-vs-fiverr-where-new-freelancers-start',
            'ai-prompt-engineering-faster-design-workflow',
        ];

        $blogRes = $this->get(route('blog.index'));
        $blogRes->assertStatus(200);

        foreach ($expectedSlugs as $slug) {
            $post = BlogPost::where('slug', $slug)->first();
            $this->assertNotNull($post, "Missing PDF blog post: {$slug}");
            $this->assertTrue((bool) $post->is_published);
            $this->assertFileExists(public_path(ltrim((string) $post->thumbnail, '/')));

            $blogRes->assertSee($post->title);
            $this->get(route('blog.show', $slug))
                ->assertStatus(200)
                ->assertSee($post->title);
        }

        // 2. Verify all 3 PDF Seminar Topics are active upcoming and prioritized, and no Oct 2 seminar is active publicly
        $staleActiveOctCount = Seminar::where('is_active', true)
            ->where('start_at', '<', '2026-11-01 00:00:00')
            ->count();
        $this->assertSame(0, $staleActiveOctCount);

        $pdfSeminarsRes = $this->get(route('seminars.index'));
        $pdfSeminarsRes->assertStatus(200);

        foreach ([
            'ফ্রিল্যান্সিং শুরু করার আগে যা জানা দরকার',
            'লোগো ডিজাইন দিয়ে প্রথম ইনকাম (Live Demo)',
            'ভর্তি-পূর্ব ফ্রি ক্লাস: Photoshop-এ গোল্ড টেক্সট ইফেক্ট',
        ] as $title) {
            $seminar = Seminar::where('title', $title)->first();
            $this->assertNotNull($seminar, "Missing PDF seminar: {$title}");
            $this->assertTrue((bool) $seminar->is_active);
            $this->assertTrue((bool) $seminar->is_featured);
            $this->assertFileExists(public_path(ltrim((string) $seminar->thumbnail, '/')));
            $pdfSeminarsRes->assertSee($title);
        }
    }
}

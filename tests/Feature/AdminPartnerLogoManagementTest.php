<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPartnerLogoManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function createAdmin(): User
    {
        return User::create([
            'name' => 'Super Admin',
            'email' => 'admin@morningit.org',
            'phone' => '01700000001',
            'role' => 'admin',
            'password' => 'secret123',
            'is_active' => true,
            'is_approved' => true,
        ]);
    }

    public function test_admin_content_page_renders_working_with_and_training_with_managers(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get(route('admin.content.index'));

        $response->assertStatus(200);
        $response->assertSee('কার্ড ৪: পার্টনার ও মার্কেটপ্লেস লোগো ম্যানেজার', false);
        $response->assertSee('কার্ড ৫: ট্রেনিং পার্টনার্স ও মার্কেটপ্লেস ম্যানেজার', false);
        $response->assertSee('name="partners_list"', false);
        $response->assertSee('name="training_partners_list"', false);
    }

    public function test_admin_can_update_working_with_partner_logos_and_it_reflects_on_homepage(): void
    {
        $admin = $this->createAdmin();

        $customPartners = [
            [
                'name' => 'Acme Global Corp',
                'badge' => 'Enterprise Partner',
                'badge_color' => 'indigo',
                'preset' => 'custom',
                'logo_url' => '/images/partners/acme-partner.png',
                'url' => 'https://acme.example.com',
            ],
            [
                'name' => 'TechVentures UK',
                'badge' => 'Client',
                'badge_color' => 'blue',
                'preset' => 'custom',
                'logo_url' => '/images/partners/techventures.png',
                'url' => 'https://techventures.example.com',
            ],
        ];

        $postData = [
            'group' => 'home',
            'tab' => 'home',
            'partners_title' => 'Our Esteemed Corporate Partners',
            'partners_subtitle' => 'Global brands collaborating with Morning-IT graduates',
            'partners_list' => json_encode($customPartners),
        ];

        $response = $this->actingAs($admin)->post(route('admin.content.update'), $postData);

        $response->assertRedirect(route('admin.content.index', ['tab' => 'home']));
        $response->assertSessionHas('success');

        // Check SiteSetting has the updated JSON
        $savedJson = SiteSetting::get('partners_list');
        $this->assertNotEmpty($savedJson);
        $this->assertStringContainsString('Acme Global Corp', $savedJson);
        $this->assertStringContainsString('TechVentures UK', $savedJson);

        // Check Homepage renders the new partners
        $homeResponse = $this->get(route('home'));
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Our Esteemed Corporate Partners');
        $homeResponse->assertSee('Global brands collaborating with Morning-IT graduates');
        $homeResponse->assertSee('Acme Global Corp');
        $homeResponse->assertSee('TechVentures UK');
        $homeResponse->assertSee('/images/partners/acme-partner.png');
        $homeResponse->assertSee('/images/partners/techventures.png');
    }

    public function test_admin_can_update_training_partners_logos_and_it_reflects_on_homepage(): void
    {
        $admin = $this->createAdmin();

        $customTrainingPartners = [
            [
                'name' => 'Acme Freelance Hub',
                'badge' => 'Certified',
                'badge_color' => 'emerald',
                'preset' => 'custom',
                'logo_url' => '/images/partners/acme-training.png',
                'url' => 'https://acme-training.example.com',
            ],
            [
                'name' => 'Global Talent Institute',
                'badge' => 'Direct Client Path',
                'badge_color' => 'emerald',
                'preset' => 'custom',
                'logo_url' => '/images/partners/talent-institute.png',
                'url' => 'https://talent.example.com',
            ],
        ];

        $postData = [
            'group' => 'home',
            'tab' => 'home',
            'training_partners_title' => 'World-Class Training Ecosystem',
            'training_partners_subtitle' => 'Learn industry-standard workflows for top freelance platforms',
            'training_partners_list' => json_encode($customTrainingPartners),
        ];

        $response = $this->actingAs($admin)->post(route('admin.content.update'), $postData);

        $response->assertRedirect(route('admin.content.index', ['tab' => 'home']));
        $response->assertSessionHas('success');

        // Check SiteSetting
        $savedJson = SiteSetting::get('training_partners_list');
        $this->assertNotEmpty($savedJson);
        $this->assertStringContainsString('Acme Freelance Hub', $savedJson);
        $this->assertStringContainsString('Global Talent Institute', $savedJson);

        // Check Homepage
        $homeResponse = $this->get(route('home'));
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('World-Class Training Ecosystem');
        $homeResponse->assertSee('Learn industry-standard workflows for top freelance platforms');
        $homeResponse->assertSee('Acme Freelance Hub');
        $homeResponse->assertSee('Global Talent Institute');
        $homeResponse->assertSee('/images/partners/acme-training.png');
        $homeResponse->assertSee('/images/partners/talent-institute.png');
    }

    public function test_admin_can_upload_logo_media_via_api(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        $fakeLogo = UploadedFile::fake()->image('client-partner-logo.png', 400, 200);

        $response = $this->actingAs($admin)->postJson(route('admin.content.upload-media'), [
            'file' => $fakeLogo,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
        $this->assertNotEmpty($response->json('url'));
        $this->assertStringContainsString('uploads/cms/media_', $response->json('url'));

        // Clean up test file from disk
        $uploadedPath = public_path(ltrim($response->json('url'), '/'));
        if (file_exists($uploadedPath)) {
            @unlink($uploadedPath);
        }
    }
}

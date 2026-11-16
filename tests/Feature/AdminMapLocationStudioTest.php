<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMapLocationStudioTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Map Admin',
            'email' => 'map.admin@morningit.org',
            'phone' => '01700000888',
            'role' => 'admin',
            'password' => 'password123',
            'is_active' => true,
            'is_approved' => true,
        ]);
    }

    private function createStudent(): User
    {
        return User::create([
            'name' => 'Regular Student',
            'email' => 'map.student@morningit.org',
            'phone' => '01700000777',
            'role' => 'student',
            'password' => 'password123',
            'is_active' => true,
            'is_approved' => true,
        ]);
    }

    public function test_admin_map_studio_renders_with_presets_and_blocks_non_admins(): void
    {
        $student = $this->createStudent();

        $this->actingAs($student)
            ->get(route('admin.map.index'))
            ->assertRedirect(route('login'));

        $this->actingAs($student)
            ->getJson(route('admin.map.index'))
            ->assertForbidden();

        $admin = $this->createAdmin();

        $res = $this->actingAs($admin)->get(route('admin.map.index'));
        $res->assertStatus(200);
        $res->assertSee('Campus Map &amp; Location Control', false);
        $res->assertSee('id="adminLeafletMap"', false);
        $res->assertSee('Chapainawabganj Sadar (Main Campus)', false);
        $res->assertSee(route('admin.map.index'), false);
    }

    public function test_admin_can_update_location_with_coordinates_zoom_satellite_and_card_info(): void
    {
        $admin = $this->createAdmin();

        $res = $this->actingAs($admin)->post(route('admin.map.update'), [
            'contact_map_enabled' => '1',
            'input_mode' => 'coordinates',
            'contact_map_lat' => '24.363589',
            'contact_map_lng' => '88.624135',
            'contact_map_zoom' => 18,
            'contact_map_type' => 'satellite',
            'contact_map_query' => 'Shaheb Bazar Zero Point, Rajshahi',
            'contact_map_badge' => 'RAJSHAHI HUB LOCATION',
            'contact_map_title' => 'রাজশাহী ব্রাঞ্চে ভিজিট করুন',
            'contact_map_landmark' => 'Zero Point Main Road, 3rd Floor, Rajshahi',
            'contact_map_hours' => 'শনি – বৃহস্পতি (সকাল ১০টা – রাত ৮টা)',
            'contact_map_btn_text' => 'ম্যাপ ওপেন করুন ↗',
            'site_address' => 'Shaheb Bazar Zero Point, Rajshahi 6100',
            'site_phone' => '+880 1711-000111',
        ]);

        $res->assertRedirect(route('admin.map.index'));

        $embedUrl = (string) SiteSetting::get('contact_map_embed_url');
        $this->assertStringContainsString('q=24.363589,88.624135', $embedUrl);
        $this->assertStringContainsString('t=k', $embedUrl);
        $this->assertStringContainsString('z=18', $embedUrl);
        $this->assertStringContainsString('output=embed', $embedUrl);
        $this->assertSame(
            'https://www.google.com/maps/dir/?api=1&destination=24.363589,88.624135',
            SiteSetting::get('contact_map_directions_url')
        );

        $contactRes = $this->get(route('contact'));
        $contactRes->assertStatus(200);
        $contactRes->assertSee('RAJSHAHI HUB LOCATION', false);
        $contactRes->assertSee('রাজশাহী ব্রাঞ্চে ভিজিট করুন', false);
        $contactRes->assertSee('Zero Point Main Road, 3rd Floor, Rajshahi', false);
        $contactRes->assertSee('ম্যাপ ওপেন করুন', false);
        $contactRes->assertSee('24.363589,88.624135', false);
        $contactRes->assertSee('t=k', false);
    }

    public function test_smart_parser_extracts_iframe_and_share_links_and_blocks_untrusted_hosts(): void
    {
        $admin = $this->createAdmin();

        // 1. Full <iframe> HTML snippet pasted from Google Maps Embed
        $iframeRes = $this->actingAs($admin)->postJson(route('admin.map.parse'), [
            'raw_input' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!test_campus_pin" width="600" height="450" style="border:0;" allowfullscreen=""></iframe>',
        ]);
        $iframeRes->assertStatus(200)->assertJsonPath(
            'map.embed_url',
            'https://www.google.com/maps/embed?pb=!1m18!1m12!test_campus_pin'
        );

        // 2. Non-embeddable Google Maps share URL with @lat,lng,zoom
        $shareRes = $this->actingAs($admin)->postJson(route('admin.map.parse'), [
            'raw_input' => 'https://www.google.com/maps/place/Chapainawabganj/@24.599123,88.271234,17z/data=!3m1',
        ]);
        $shareRes->assertStatus(200)
            ->assertJsonPath('map.latitude', '24.599123')
            ->assertJsonPath('map.longitude', '88.271234')
            ->assertJsonPath('map.zoom', 17);
        $this->assertStringContainsString('output=embed', (string) $shareRes->json('map.embed_url'));

        // 3. Untrusted domain XSS / open-frame injection must never be used as iframe src
        $evilRes = $this->actingAs($admin)->postJson(route('admin.map.parse'), [
            'raw_input' => '<iframe src="https://evil-phishing.example/maps/embed?q=1"></iframe>',
        ]);
        $evilRes->assertStatus(200);
        $safeHost = parse_url((string) $evilRes->json('map.embed_url'), PHP_URL_HOST);
        $this->assertSame('maps.google.com', $safeHost);

        // 4. Query-only update mode via admin.map.update
        $this->actingAs($admin)->post(route('admin.map.update'), [
            'contact_map_enabled' => '1',
            'input_mode' => 'query',
            'contact_map_query' => 'Boro Indara More, Chapainawabganj',
            'contact_map_lat' => '24.596500',
            'contact_map_lng' => '88.277500',
            'contact_map_zoom' => 16,
            'contact_map_type' => 'roadmap',
        ])->assertRedirect(route('admin.map.index'));

        $this->assertStringContainsString('Boro+Indara+More', (string) SiteSetting::get('contact_map_embed_url'));
    }

    public function test_admin_can_toggle_visibility_of_campus_map_section(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)->post(route('admin.map.update'), [
            'contact_map_enabled' => '0',
            'input_mode' => 'coordinates',
            'contact_map_lat' => '24.596500',
            'contact_map_lng' => '88.277500',
            'contact_map_zoom' => 15,
            'contact_map_type' => 'roadmap',
        ])->assertRedirect();

        $this->get(route('contact'))
            ->assertStatus(200)
            ->assertDontSee('id="campus-map"', false);

        $this->actingAs($admin)->post(route('admin.map.update'), [
            'contact_map_enabled' => '1',
            'input_mode' => 'coordinates',
            'contact_map_lat' => '24.596500',
            'contact_map_lng' => '88.277500',
            'contact_map_zoom' => 15,
            'contact_map_type' => 'roadmap',
        ])->assertRedirect();

        $this->get(route('contact'))
            ->assertStatus(200)
            ->assertSee('id="campus-map"', false);
    }

    public function test_website_content_contact_tab_auto_normalizes_pasted_share_link(): void
    {
        $admin = $this->createAdmin();

        SiteSetting::set('contact_map_directions_url', 'https://www.google.com/maps/search/?api=1&query=Old+Place', 'contact');

        $this->actingAs($admin)->post(route('admin.content.update'), [
            'group' => 'contact',
            'tab' => 'contact',
            'contact_map_embed_url' => 'https://www.google.com/maps/place/Uttara/@23.8759,90.3795,16z/data=!3m1',
            'contact_map_directions_url' => 'https://www.google.com/maps/search/?api=1&query=Old+Place',
            'contact_map_landmark' => 'Uttara Sector 7 Campus Annex',
        ])->assertRedirect();

        $savedEmbed = (string) SiteSetting::get('contact_map_embed_url');
        $this->assertStringContainsString('23.875900,90.379500', $savedEmbed);
        $this->assertStringContainsString('output=embed', $savedEmbed);
        $this->assertSame(
            'https://www.google.com/maps/dir/?api=1&destination=23.875900,90.379500',
            SiteSetting::get('contact_map_directions_url')
        );
    }
}

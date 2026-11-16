<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class AdminMapController extends Controller
{
    public function index()
    {
        $mapConfig = SiteSetting::resolveCampusMapConfig();

        $presets = [
            [
                'name' => 'Chapainawabganj Sadar (Main Campus)',
                'query' => 'Chapainawabganj Sadar, Rajshahi, Bangladesh',
                'lat' => '24.596500',
                'lng' => '88.277500',
                'zoom' => 15,
                'landmark' => 'Morning-IT Campus, Chapainawabganj Sadar (ক্যাম্পাস ল্যাব ও স্টুডেন্ট সাপোর্ট সেন্টার)',
            ],
            [
                'name' => 'Chapainawabganj College Road',
                'query' => 'Chapainawabganj Government College, Chapainawabganj',
                'lat' => '24.592400',
                'lng' => '88.274200',
                'zoom' => 16,
                'landmark' => 'College Road Academic Zone, Chapainawabganj Sadar',
            ],
            [
                'name' => 'Rajshahi City Hub (Zero Point)',
                'query' => 'Shaheb Bazar Zero Point, Rajshahi, Bangladesh',
                'lat' => '24.363589',
                'lng' => '88.624135',
                'zoom' => 15,
                'landmark' => 'Rajshahi Regional Training & Consultation Point',
            ],
            [
                'name' => 'Dhaka Agency Liaison Point (Dhanmondi)',
                'query' => 'Dhanmondi 27, Dhaka, Bangladesh',
                'lat' => '23.756100',
                'lng' => '90.375200',
                'zoom' => 15,
                'landmark' => 'Morning-IT Agency Corporate Liaison Desk, Dhaka',
            ],
        ];

        return view('admin.map.index', compact('mapConfig', 'presets'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'contact_map_enabled' => 'nullable|in:0,1,on,true,false',
            'contact_map_badge' => 'nullable|string|max:120',
            'contact_map_title' => 'nullable|string|max:200',
            'contact_map_landmark' => 'nullable|string|max:500',
            'contact_map_hours' => 'nullable|string|max:255',
            'contact_map_btn_text' => 'nullable|string|max:120',
            'site_address' => 'nullable|string|max:500',
            'site_phone' => 'nullable|string|max:80',
            'contact_map_query' => 'nullable|string|max:300',
            'contact_map_lat' => 'nullable|numeric|between:-90,90',
            'contact_map_lng' => 'nullable|numeric|between:-180,180',
            'contact_map_zoom' => 'nullable|integer|min:10|max:20',
            'contact_map_type' => 'nullable|in:roadmap,satellite',
            'raw_map_input' => 'nullable|string|max:2000',
            'contact_map_directions_url' => 'nullable|string|max:1000',
            'input_mode' => 'nullable|in:auto,coordinates,query,embed',
        ]);

        $normalized = SiteSetting::normalizeCampusMapLocation([
            'raw_input' => $request->input('raw_map_input'),
            'query' => $request->input('contact_map_query'),
            'latitude' => $request->input('contact_map_lat'),
            'longitude' => $request->input('contact_map_lng'),
            'zoom' => $request->input('contact_map_zoom', 15),
            'map_type' => $request->input('contact_map_type', 'roadmap'),
            'directions_url' => $request->input('contact_map_directions_url'),
            'mode' => $request->input('input_mode', 'auto'),
        ]);

        $enabled = $request->boolean('contact_map_enabled') ? '1' : '0';

        SiteSetting::set('contact_map_enabled', $enabled, 'contact');
        SiteSetting::set('contact_map_badge', trim((string) ($validated['contact_map_badge'] ?? 'CAMPUS MAP & LOCATION')), 'contact');
        SiteSetting::set('contact_map_title', trim((string) ($validated['contact_map_title'] ?? 'সরাসরি আমাদের ক্যাম্পাস ভিজিট করুন')), 'contact');
        SiteSetting::set('contact_map_landmark', trim((string) ($validated['contact_map_landmark'] ?? 'Morning-IT Campus, Chapainawabganj Sadar')), 'contact');
        SiteSetting::set('contact_map_hours', trim((string) ($validated['contact_map_hours'] ?? 'ভিজিটিং আওয়ার: শনি – বৃহস্পতি (সকাল ৯:০০ – রাত ৯:০০)')), 'contact');
        SiteSetting::set('contact_map_btn_text', trim((string) ($validated['contact_map_btn_text'] ?? 'গুগল ম্যাপে ডিরেকশন দেখুন ↗')), 'contact');

        SiteSetting::set('contact_map_query', $normalized['query'], 'contact');
        SiteSetting::set('contact_map_lat', $normalized['latitude'], 'contact');
        SiteSetting::set('contact_map_lng', $normalized['longitude'], 'contact');
        SiteSetting::set('contact_map_zoom', (string) $normalized['zoom'], 'contact');
        SiteSetting::set('contact_map_type', $normalized['map_type'], 'contact');
        SiteSetting::set('contact_map_embed_url', $normalized['embed_url'], 'contact');
        SiteSetting::set('contact_map_directions_url', $normalized['directions_url'], 'contact');

        if ($request->filled('site_address')) {
            SiteSetting::set('site_address', trim((string) $validated['site_address']), 'general');
        }
        if ($request->filled('site_phone')) {
            SiteSetting::set('site_phone', trim((string) $validated['site_phone']), 'general');
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'ক্যাম্পাস ম্যাপ ও লোকেশন সফলভাবে আপডেট এবং কন্টাক্ট পেজে লাইভ হয়েছে!',
                'map' => SiteSetting::resolveCampusMapConfig(),
            ]);
        }

        return redirect()
            ->route('admin.map.index')
            ->with('success', 'ক্যাম্পাস ম্যাপ ও লোকেশন সফলভাবে আপডেট এবং কন্টাক্ট পেজে লাইভ হয়েছে!');
    }

    public function parsePreview(Request $request)
    {
        $request->validate([
            'raw_input' => 'nullable|string|max:2000',
            'query' => 'nullable|string|max:300',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'zoom' => 'nullable|integer|min:10|max:20',
            'map_type' => 'nullable|in:roadmap,satellite',
            'mode' => 'nullable|in:auto,coordinates,query,embed',
        ]);

        $normalized = SiteSetting::normalizeCampusMapLocation([
            'raw_input' => $request->input('raw_input'),
            'query' => $request->input('query'),
            'latitude' => $request->input('latitude'),
            'longitude' => $request->input('longitude'),
            'zoom' => $request->input('zoom', 15),
            'map_type' => $request->input('map_type', 'roadmap'),
            'mode' => $request->input('mode', 'auto'),
        ]);

        return response()->json([
            'success' => true,
            'map' => $normalized,
        ]);
    }
}

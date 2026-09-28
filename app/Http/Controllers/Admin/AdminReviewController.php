<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlatformReview;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminReviewController extends Controller
{
    /**
     * Display the review management dashboard.
     */
    public function index(Request $request)
    {
        $platform = $request->get('platform', 'all');

        $query = PlatformReview::query()->orderBy('order', 'asc')->latest();

        if ($platform && $platform !== 'all') {
            $query->where('platform', $platform);
        }

        $reviews = $query->paginate(20)->withQueryString();

        // Platform statistics
        $stats = [
            'total' => PlatformReview::count(),
            'active_total' => PlatformReview::where('is_active', true)->count(),
            'google_total' => PlatformReview::where('platform', 'google')->count(),
            'google_active' => PlatformReview::where('platform', 'google')->where('is_active', true)->count(),
            'facebook_total' => PlatformReview::where('platform', 'facebook')->count(),
            'facebook_active' => PlatformReview::where('platform', 'facebook')->where('is_active', true)->count(),
            'trustpilot_total' => PlatformReview::where('platform', 'trustpilot')->count(),
            'trustpilot_active' => PlatformReview::where('platform', 'trustpilot')->where('is_active', true)->count(),
        ];

        // Platform Settings
        $settings = [
            'google_reviews_enabled' => SiteSetting::get('google_reviews_enabled', '1'),
            'google_overall_rating' => SiteSetting::get('google_overall_rating', '4.9'),
            'google_total_reviews_count' => SiteSetting::get('google_total_reviews_count', '180+'),
            'google_profile_url' => SiteSetting::get('google_profile_url', 'https://maps.google.com'),

            'facebook_reviews_enabled' => SiteSetting::get('facebook_reviews_enabled', '1'),
            'facebook_overall_rating' => SiteSetting::get('facebook_overall_rating', '5.0'),
            'facebook_total_reviews_count' => SiteSetting::get('facebook_total_reviews_count', '95+'),
            'facebook_page_url' => SiteSetting::get('facebook_page_url', 'https://facebook.com'),

            'trustpilot_reviews_enabled' => SiteSetting::get('trustpilot_reviews_enabled', '1'),
            'trustpilot_overall_rating' => SiteSetting::get('trustpilot_overall_rating', '4.8'),
            'trustpilot_total_reviews_count' => SiteSetting::get('trustpilot_total_reviews_count', '64+'),
            'trustpilot_profile_url' => SiteSetting::get('trustpilot_profile_url', 'https://trustpilot.com'),

            'hero_reviews_autoplay_speed' => SiteSetting::get('hero_reviews_autoplay_speed', '4500'),
            'hero_reviews_display_mode' => SiteSetting::get('hero_reviews_display_mode', 'ticker_carousel'),
        ];

        return view('admin.reviews.index', compact('reviews', 'stats', 'settings', 'platform'));
    }

    /**
     * Store a newly created review.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'platform' => 'required|in:google,facebook,trustpilot',
            'reviewer_name' => 'required|string|max:255',
            'reviewer_title' => 'nullable|string|max:255',
            'rating' => 'required|numeric|min:1|max:5',
            'review_text' => 'required|string',
            'review_date' => 'nullable|string|max:100',
            'review_url' => 'nullable|url|max:500',
            'reviewer_avatar' => 'nullable|string|max:500',
            'avatar_file' => 'nullable|image|max:4096',
            'is_active' => 'nullable',
            'is_featured' => 'nullable',
        ]);

        $avatarPath = $validated['reviewer_avatar'] ?? null;

        // Handle avatar upload if file provided
        if ($request->hasFile('avatar_file')) {
            $file = $request->file('avatar_file');
            $filename = 'reviewer_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/reviews'), $filename);
            $avatarPath = '/uploads/reviews/' . $filename;
        }

        PlatformReview::create([
            'platform' => $validated['platform'],
            'reviewer_name' => $validated['reviewer_name'],
            'reviewer_avatar' => $avatarPath,
            'reviewer_title' => $validated['reviewer_title'] ?? null,
            'rating' => $validated['rating'],
            'review_text' => $validated['review_text'],
            'review_date' => $validated['review_date'] ?? 'Recently',
            'review_url' => $validated['review_url'] ?? null,
            'is_active' => $request->has('is_active') ? true : false,
            'is_featured' => $request->has('is_featured') ? true : false,
        ]);

        return redirect()->route('admin.reviews.index', ['platform' => $validated['platform']])
            ->with('success', 'নতুন রিভিউ সফলভাবে যুক্ত করা হয়েছে!');
    }

    /**
     * Update an existing review.
     */
    public function update(Request $request, $id)
    {
        $review = PlatformReview::findOrFail($id);

        $validated = $request->validate([
            'platform' => 'required|in:google,facebook,trustpilot',
            'reviewer_name' => 'required|string|max:255',
            'reviewer_title' => 'nullable|string|max:255',
            'rating' => 'required|numeric|min:1|max:5',
            'review_text' => 'required|string',
            'review_date' => 'nullable|string|max:100',
            'review_url' => 'nullable|url|max:500',
            'reviewer_avatar' => 'nullable|string|max:500',
            'avatar_file' => 'nullable|image|max:4096',
            'is_active' => 'nullable',
            'is_featured' => 'nullable',
        ]);

        $avatarPath = $validated['reviewer_avatar'] ?? $review->reviewer_avatar;

        if ($request->hasFile('avatar_file')) {
            $file = $request->file('avatar_file');
            $filename = 'reviewer_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/reviews'), $filename);
            $avatarPath = '/uploads/reviews/' . $filename;
        }

        $review->update([
            'platform' => $validated['platform'],
            'reviewer_name' => $validated['reviewer_name'],
            'reviewer_avatar' => $avatarPath,
            'reviewer_title' => $validated['reviewer_title'] ?? null,
            'rating' => $validated['rating'],
            'review_text' => $validated['review_text'],
            'review_date' => $validated['review_date'] ?? $review->review_date,
            'review_url' => $validated['review_url'] ?? null,
            'is_active' => $request->has('is_active') ? true : false,
            'is_featured' => $request->has('is_featured') ? true : false,
        ]);

        return redirect()->route('admin.reviews.index', ['platform' => $validated['platform']])
            ->with('success', 'রিভিউ সফলভাবে আপডেট করা হয়েছে!');
    }

    /**
     * Toggle active/inactive status of a review.
     */
    public function toggle(Request $request, $id)
    {
        $review = PlatformReview::findOrFail($id);
        $review->is_active = !$review->is_active;
        $review->save();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'is_active' => $review->is_active,
                'message' => $review->is_active ? 'রিভিউ সক্রিয় (Active) করা হয়েছে।' : 'রিভিউ নিষ্ক্রিয় (Deactivated) করা হয়েছে।',
            ]);
        }

        return back()->with('success', $review->is_active ? 'রিভিউটি এখন সক্রিয় (Active)!' : 'রিভিউটি নিষ্ক্রিয় (Deactivated) করা হয়েছে!');
    }

    /**
     * Delete a review.
     */
    public function destroy($id)
    {
        $review = PlatformReview::findOrFail($id);
        $review->delete();

        return back()->with('success', 'রিভিউ সফলভাবে মুছে ফেলা হয়েছে!');
    }

    /**
     * Update global review settings for Google, Facebook, Trustpilot.
     */
    public function updateSettings(Request $request)
    {
        // Google settings
        SiteSetting::set('google_reviews_enabled', $request->has('google_reviews_enabled') ? '1' : '0', 'reviews');
        SiteSetting::set('google_overall_rating', $request->input('google_overall_rating', '4.9'), 'reviews');
        SiteSetting::set('google_total_reviews_count', $request->input('google_total_reviews_count', '180+'), 'reviews');
        SiteSetting::set('google_profile_url', $request->input('google_profile_url', ''), 'reviews');

        // Facebook settings
        SiteSetting::set('facebook_reviews_enabled', $request->has('facebook_reviews_enabled') ? '1' : '0', 'reviews');
        SiteSetting::set('facebook_overall_rating', $request->input('facebook_overall_rating', '5.0'), 'reviews');
        SiteSetting::set('facebook_total_reviews_count', $request->input('facebook_total_reviews_count', '95+'), 'reviews');
        SiteSetting::set('facebook_page_url', $request->input('facebook_page_url', ''), 'reviews');

        // Trustpilot settings
        SiteSetting::set('trustpilot_reviews_enabled', $request->has('trustpilot_reviews_enabled') ? '1' : '0', 'reviews');
        SiteSetting::set('trustpilot_overall_rating', $request->input('trustpilot_overall_rating', '4.8'), 'reviews');
        SiteSetting::set('trustpilot_total_reviews_count', $request->input('trustpilot_total_reviews_count', '64+'), 'reviews');
        SiteSetting::set('trustpilot_profile_url', $request->input('trustpilot_profile_url', ''), 'reviews');

        // Animation and display
        SiteSetting::set('hero_reviews_autoplay_speed', $request->input('hero_reviews_autoplay_speed', '4500'), 'reviews');
        SiteSetting::set('hero_reviews_display_mode', $request->input('hero_reviews_display_mode', 'ticker_carousel'), 'reviews');

        return back()->with('success', 'রিভিউ প্ল্যাটফর্ম ও অ্যানিমেশন সেটিংস সফলভাবে সংরক্ষিত হয়েছে!');
    }
}

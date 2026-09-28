<?php

namespace Database\Seeders;

use App\Models\PlatformReview;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class PlatformReviewSeeder extends Seeder
{
    public function run(): void
    {
        // Platform Settings
        SiteSetting::set('google_reviews_enabled', '1', 'reviews');
        SiteSetting::set('google_overall_rating', '4.9', 'reviews');
        SiteSetting::set('google_total_reviews_count', '180+', 'reviews');
        SiteSetting::set('google_profile_url', 'https://maps.google.com', 'reviews');

        SiteSetting::set('facebook_reviews_enabled', '1', 'reviews');
        SiteSetting::set('facebook_overall_rating', '5.0', 'reviews');
        SiteSetting::set('facebook_total_reviews_count', '95+', 'reviews');
        SiteSetting::set('facebook_page_url', 'https://facebook.com', 'reviews');

        SiteSetting::set('trustpilot_reviews_enabled', '1', 'reviews');
        SiteSetting::set('trustpilot_overall_rating', '4.8', 'reviews');
        SiteSetting::set('trustpilot_total_reviews_count', '64+', 'reviews');
        SiteSetting::set('trustpilot_profile_url', 'https://trustpilot.com', 'reviews');

        SiteSetting::set('hero_reviews_autoplay_speed', '4500', 'reviews');

        // Initial Real Reviews
        $reviews = [
            // Google Business Profile Reviews
            [
                'platform' => 'google',
                'reviewer_name' => 'তানভীর হাসান',
                'reviewer_avatar' => null,
                'reviewer_title' => 'Local Guide • ১৮টি রিভিউ',
                'rating' => 5.0,
                'review_text' => 'চাঁপাইনবাবগঞ্জে সেরা আইটি ট্রেনিং ইনস্টিটিউট। এখানকার প্র্যাকটিক্যাল ল্যাব ও মেন্টরদের ডেডিকেশন সত্যিই অসাধারণ!',
                'review_date' => '৩ দিন আগে',
                'review_url' => 'https://maps.google.com',
                'is_active' => true,
                'is_featured' => true,
                'order' => 1,
            ],
            [
                'platform' => 'google',
                'reviewer_name' => 'মো. মেহেদী জামান',
                'reviewer_avatar' => null,
                'reviewer_title' => 'Verified Student • Web Dev',
                'rating' => 5.0,
                'review_text' => 'মর্নিং আইটির ওয়েব ডেভেলপমেন্ট কোর্স শেষ করে আমি এখন সরাসরি ক্লায়েন্ট পাচ্ছি। কোর্স চলাকালীন লাইভ প্রজেক্ট অনেক সাহায্য করেছে।',
                'review_date' => '১ সপ্তাহ আগে',
                'review_url' => 'https://maps.google.com',
                'is_active' => true,
                'is_featured' => true,
                'order' => 2,
            ],
            [
                'platform' => 'google',
                'reviewer_name' => 'শারমিন আক্তার',
                'reviewer_avatar' => null,
                'reviewer_title' => 'Digital Marketing Batch 14',
                'rating' => 5.0,
                'review_text' => 'একদম জিরো লেভেল থেকে এসইও এবং ফেসবুক মার্কেটিং শিখেছি। যেকোনো প্রয়োজনে মেন্টরদের সরাসরি সাপোর্ট পাওয়া যায়।',
                'review_date' => '২ সপ্তাহ আগে',
                'review_url' => 'https://maps.google.com',
                'is_active' => true,
                'is_featured' => false,
                'order' => 3,
            ],

            // Facebook Reviews
            [
                'platform' => 'facebook',
                'reviewer_name' => 'ফারহান শাহরিয়ার',
                'reviewer_avatar' => null,
                'reviewer_title' => 'Verified Student • Graphics Design',
                'rating' => 5.0,
                'review_text' => 'প্রফেশনাল গ্রাফিক্স ডিজাইন শেখার জন্য সেরা প্ল্যাটফর্ম। এখানকার মার্কেটপ্লেস গাইডলাইন ও ক্লায়েন্ট কমিউনিকেশন ট্রেনিং অতুলনীয়।',
                'review_date' => '৪ দিন আগে',
                'review_url' => 'https://facebook.com',
                'is_active' => true,
                'is_featured' => true,
                'order' => 4,
            ],
            [
                'platform' => 'facebook',
                'reviewer_name' => 'নুসরাত জাহান রিয়া',
                'reviewer_avatar' => null,
                'reviewer_title' => 'UI/UX Designer',
                'rating' => 5.0,
                'review_text' => 'Morning-IT এর ল্যাব সাপোর্ট ও প্রতিটি টপিকের গভীর ব্যাখ্যা আমাকে আন্তর্জাতিক ক্লায়েন্টের সাথে কাজ করতে সক্ষম করেছে।',
                'review_date' => '১ সপ্তাহ আগে',
                'review_url' => 'https://facebook.com',
                'is_active' => true,
                'is_featured' => true,
                'order' => 5,
            ],
            [
                'platform' => 'facebook',
                'reviewer_name' => 'শাকিল আহমেদ',
                'reviewer_avatar' => null,
                'reviewer_title' => 'Freelancer at Upwork',
                'rating' => 5.0,
                'review_text' => 'কোর্স চলাকালীন সময়েই লাইভ প্রজেক্টের অভিজ্ঞতা আমাকে মার্কেটপ্লেসে প্রথম অর্ডার পেতে সাহায্য করেছে। ধন্যবাদ মর্নিং আইটি!',
                'review_date' => '৩ সপ্তাহ আগে',
                'review_url' => 'https://facebook.com',
                'is_active' => true,
                'is_featured' => false,
                'order' => 6,
            ],

            // Trustpilot Reviews
            [
                'platform' => 'trustpilot',
                'reviewer_name' => 'Kamrul Islam',
                'reviewer_avatar' => null,
                'reviewer_title' => 'Verified Student • North Bengal',
                'rating' => 5.0,
                'review_text' => '100% recommended! Exceptional practical lab facility and life-time mentor support for IT learners in Bangladesh.',
                'review_date' => '৫ দিন আগে',
                'review_url' => 'https://trustpilot.com',
                'is_active' => true,
                'is_featured' => true,
                'order' => 7,
            ],
            [
                'platform' => 'trustpilot',
                'reviewer_name' => 'Ashiqur Rahman',
                'reviewer_avatar' => null,
                'reviewer_title' => 'Tech Entrepreneur',
                'rating' => 4.8,
                'review_text' => 'Great mentorship and real-world practical project experience. Truly the best IT institution in North Bengal.',
                'review_date' => '২ সপ্তাহ আগে',
                'review_url' => 'https://trustpilot.com',
                'is_active' => true,
                'is_featured' => true,
                'order' => 8,
            ],
            [
                'platform' => 'trustpilot',
                'reviewer_name' => 'Sabrina Yasmin',
                'reviewer_avatar' => null,
                'reviewer_title' => 'Full-Stack Trainee',
                'rating' => 5.0,
                'review_text' => 'Morning-IT delivers exactly what they promise. Practical classes, friendly environment, and real marketplace work!',
                'review_date' => '১ মাস আগে',
                'review_url' => 'https://trustpilot.com',
                'is_active' => true,
                'is_featured' => false,
                'order' => 9,
            ],
        ];

        foreach ($reviews as $data) {
            PlatformReview::firstOrCreate(
                [
                    'platform' => $data['platform'],
                    'reviewer_name' => $data['reviewer_name']
                ],
                $data
            );
        }
    }
}

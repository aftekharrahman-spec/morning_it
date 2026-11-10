<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\PlatformReview;
use App\Models\AgencyService;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Update Agency Services Banners for Packaging Design & Content Writing
        if (Schema::hasTable('agency_services')) {
            // Content Writing service (E-Commerce & Blog Posts in English)
            DB::table('agency_services')
                ->where('slug', 'client-english-business-content')
                ->orWhere('english_title', 'like', '%content%')
                ->orWhere('title', 'like', '%কনটেন্ট%')
                ->orWhere('title', 'like', '%কন্টেন্ট%')
                ->orWhere('gig_title', 'like', '%content writing%')
                ->update([
                    'image_url' => '/images/gigs/gig-content-writing-ecommerce.jpg',
                    'gallery_images' => json_encode(['/images/gigs/gig-content-writing-ecommerce.jpg']),
                    'updated_at' => now(),
                ]);

            // Product & Package Design service (if exists or any service with packaging)
            DB::table('agency_services')
                ->where('slug', 'like', '%packag%')
                ->orWhere('english_title', 'like', '%packag%')
                ->orWhere('title', 'like', '%প্যাকেজ%')
                ->orWhere('gig_title', 'like', '%package design%')
                ->update([
                    'image_url' => '/images/gigs/gig-product-packaging-design.jpg',
                    'gallery_images' => json_encode(['/images/gigs/gig-product-packaging-design.jpg']),
                    'updated_at' => now(),
                ]);
        }

        // 2. Insert/Update authentic student reviews into platform_reviews table
        if (Schema::hasTable('platform_reviews')) {
            $reviews = [
                [
                    'platform' => 'google',
                    'reviewer_name' => 'তানভীর আহমেদ',
                    'reviewer_avatar' => null,
                    'reviewer_title' => 'ফাইবার লেভেল-১ সেলার • গ্রাফিক ডিজাইন ব্যাচ ২৪',
                    'rating' => 5.0,
                    'review_text' => 'ল্যাবে বসে সুজিত ভাইয়ার সামনে প্র্যাকটিস করার সুবিধাটাই অন্যরকম। প্রথম দিকে ফটোশপের পেন টুল আর টাইপোগ্রাফি নিয়ে অনেক ভয় লাগত। ভাইয়া প্রতিটা ক্লাসে হাতে-কলমে ভুল ধরিয়ে দিয়েছেন। এখন ফাইবারে রেগুলার বাইরের ক্লায়েন্টদের টি-শার্ট ও প্যাকেজিং ডিজাইন করছি।',
                    'review_date' => '৩ দিন আগে',
                    'review_url' => 'https://maps.google.com',
                    'is_active' => true,
                    'is_featured' => true,
                    'order' => 1,
                ],
                [
                    'platform' => 'facebook',
                    'reviewer_name' => 'সাদিয়া আফরিন',
                    'reviewer_avatar' => null,
                    'reviewer_title' => 'মেটা অ্যাডস স্পেশালিস্ট • ডিজিটাল মার্কেটিং ব্যাচ',
                    'rating' => 5.0,
                    'review_text' => 'অনলাইনে অনেক কোর্স দেখেছি, কিন্তু মর্নিং আইটির মেটা অ্যাডস ফানেল আর কনভার্সন এপিআই ট্র্যাকিং একদম রিয়েল প্রজেক্টে দেখানো হয়েছে। কোর্স চলাকালীন সময়েই একটা ক্লথিং ব্র্যান্ডের ক্যাম্পেইন রান করে ২.৮ লাখ টাকার সেল জেনারেট করি।',
                    'review_date' => '১ সপ্তাহ আগে',
                    'review_url' => 'https://facebook.com',
                    'is_active' => true,
                    'is_featured' => true,
                    'order' => 2,
                ],
                [
                    'platform' => 'google',
                    'reviewer_name' => 'মেহেদী হাসান শুভ',
                    'reviewer_avatar' => null,
                    'reviewer_title' => 'রিমোট ডেভেলপার • ফুলস্ট্যাক ওয়েব ব্যাচ',
                    'rating' => 5.0,
                    'review_text' => 'নিজের ভালো কোনো ল্যাপটপ ছিল না বলে ভর্তি হতে ভয় পাচ্ছিলাম। মর্নিং আইটির ফ্রি কম্পিউটার ল্যাব সুবিধা আমার জন্য আশীর্বাদ ছিল। সারাদিন বসে কাজ করতাম, আটকে গেলে মেন্টররা ডেকে সমাধান করতেন। এখন রিমোটলি সফটওয়্যার হাউজে কাজ করছি।',
                    'review_date' => '৪ দিন আগে',
                    'review_url' => 'https://maps.google.com',
                    'is_active' => true,
                    'is_featured' => true,
                    'order' => 3,
                ],
                [
                    'platform' => 'trustpilot',
                    'reviewer_name' => 'মোস্তাফিজুর রহমান',
                    'reviewer_avatar' => null,
                    'reviewer_title' => 'প্রোডাক্ট ও প্যাকেজিং ডিজাইনার • অ্যাডভান্সড গ্রাফিক্স',
                    'rating' => 5.0,
                    'review_text' => 'আমি আগে লোকাল প্রিন্টিং প্রেসে কাজ করতাম। কিন্তু ক্লায়েন্টদের আন্তর্জাতিক মানের থ্রিডি মকআপ ও ডাই-লাইন প্রেজেন্টেশন কীভাবে দেখাতে হয় তা এখান থেকেই শিখেছি। রিসেন্টলি দুবাইয়ের একটি ব্র্যান্ডের ফুল প্যাকেজিং কাজ শেষ করলাম।',
                    'review_date' => '২ সপ্তাহ আগে',
                    'review_url' => 'https://trustpilot.com',
                    'is_active' => true,
                    'is_featured' => true,
                    'order' => 4,
                ],
                [
                    'platform' => 'google',
                    'reviewer_name' => 'নুসরাত জাহান লিয়া',
                    'reviewer_avatar' => null,
                    'reviewer_title' => 'আপওয়ার্ক রাইটার • কন্টেন্ট ও এসইও ব্যাচ',
                    'rating' => 5.0,
                    'review_text' => 'ইংরেজি জানা সত্ত্বেও বায়ারদের কীভাবে উইনিং প্রপোজাল পাঠাতে হয় আর এসইও-ফ্রেন্ডলি আর্টিকেল র‍্যাংক করাতে হয় তা জানা ছিল না। কোর্সের বায়ার কমিউনিকেশন ট্রেনিং আমাকে প্রথম মাসেই আপওয়ার্কে ৩টি ক্লায়েন্ট পাইয়ে দেয়।',
                    'review_date' => '৫ দিন আগে',
                    'review_url' => 'https://maps.google.com',
                    'is_active' => true,
                    'is_featured' => true,
                    'order' => 5,
                ],
                [
                    'platform' => 'google',
                    'reviewer_name' => 'রাকিবুল হাসান',
                    'reviewer_avatar' => null,
                    'reviewer_title' => 'কমার্শিয়াল ভিডিও এডিটর • ভিডিও ও মোশন ব্যাচ',
                    'rating' => 5.0,
                    'review_text' => 'প্রিমিয়ার প্রো আর আফটার ইফেক্টসের সাউন্ড ডিজাইন ও সিনেমাটিক কালার গ্রেডিংয়ের ক্লাসগুলো সেরা ছিল। ট্রেইনার ভাইয়ের দেখানো টেকনিক ফলো করে এখন প্রতি মাসে একাধিক ইউটিউবার ও ব্র্যান্ডের রিলস এবং কমার্শিয়াল ভিডিও বানাচ্ছি।',
                    'review_date' => '১ সপ্তাহ আগে',
                    'review_url' => 'https://maps.google.com',
                    'is_active' => true,
                    'is_featured' => true,
                    'order' => 6,
                ],
                [
                    'platform' => 'facebook',
                    'reviewer_name' => 'আরিফুল ইসলাম জয়',
                    'reviewer_avatar' => null,
                    'reviewer_title' => 'ওয়েব ও ওয়ার্ডপ্রেস ডেভেলপার • ব্যাচ ২৩',
                    'rating' => 5.0,
                    'review_text' => 'ক্লাসের বাইরেও রাত ১২টাতে ডিসকর্ড বা গ্রুপে যখনই কোনো কোডিং সমস্যায় পড়তাম, মেন্টররা ইনস্ট্যান্ট স্ক্রিন-শেয়ার করে সলভ করে দিয়েছেন। এই ডেডিকেশন সত্যিই অতুলনীয়। এখন লোকাল কয়েকটা বিজনেসের ওয়েবসাইট মেইনটেইন করছি।',
                    'review_date' => '২ সপ্তাহ আগে',
                    'review_url' => 'https://facebook.com',
                    'is_active' => true,
                    'is_featured' => true,
                    'order' => 7,
                ],
                [
                    'platform' => 'google',
                    'reviewer_name' => 'ফারহানা ইয়াসমিন',
                    'reviewer_avatar' => null,
                    'reviewer_title' => 'ফিগমা প্রোটোটাইপার • ইউআই/ইউএক্স ব্যাচ',
                    'rating' => 5.0,
                    'review_text' => 'ফিগমার অটো-লেআউট আর কম্পোনেন্ট সিস্টেম নিয়ে আগে অনেক দ্বিধায় ছিলাম। ট্রেইনার আপু খুব ধৈর্য নিয়ে একদম রিয়েল মোবাইল অ্যাপ স্ক্রিন রিডিজাইন করিয়েছেন। পোর্টফোলিও দেখেই লিংকডইন থেকে প্রথম পেইড প্রজেক্ট অফার পেয়েছি।',
                    'review_date' => '৩ দিন আগে',
                    'review_url' => 'https://maps.google.com',
                    'is_active' => true,
                    'is_featured' => true,
                    'order' => 8,
                ],
                [
                    'platform' => 'google',
                    'reviewer_name' => 'ইশতিয়াক চৌধুরী',
                    'reviewer_avatar' => null,
                    'reviewer_title' => 'বায়ার হান্টিং সাকসেস • ফ্রিল্যান্সিং গাইডলাইন',
                    'rating' => 5.0,
                    'review_text' => 'কোর্স চলাকালীন সময়েই কীভাবে বায়ার ইন্টারভিউ ফেস করতে হয় আর ডলার পেমেন্ট নিরাপদে ব্যাংকে ট্রান্সফার করতে হয়—এই বাস্তব গাইডলাইনগুলো আমাকে সবচেয়ে বেশি সাহায্য করেছে। মর্নিং আইটি শুধু কোর্স করায় না, ক্যারিয়ার গড়ে দেয়।',
                    'review_date' => '১ সপ্তাহ আগে',
                    'review_url' => 'https://maps.google.com',
                    'is_active' => true,
                    'is_featured' => true,
                    'order' => 9,
                ],
                [
                    'platform' => 'google',
                    'reviewer_name' => 'নাজমুল হক শান্ত',
                    'reviewer_avatar' => null,
                    'reviewer_title' => 'লোকাল ব্র্যান্ড ডিজাইনার • গ্রাফিক ব্যাচ',
                    'rating' => 5.0,
                    'review_text' => 'ফ্রিল্যান্সিংয়ের পাশাপাশি লোকাল মার্কেটের ক্লায়েন্ট হ্যান্ডলিং ও বিলিং নিয়ে অনেক কিছু শিখেছি। ক্লাসের রিয়েল প্রজেক্টগুলো পোর্টফোলিওতে শোকেস করেই প্রথম সপ্তাহে ৩টি রেস্তোরাঁর মেনুকার্ড ও সোশ্যাল ব্যানারের অর্ডার পাই।',
                    'review_date' => '৪ দিন আগে',
                    'review_url' => 'https://maps.google.com',
                    'is_active' => true,
                    'is_featured' => true,
                    'order' => 10,
                ],
                [
                    'platform' => 'facebook',
                    'reviewer_name' => 'সুমাইয়া পারভীন',
                    'reviewer_avatar' => null,
                    'reviewer_title' => 'ওমেন এন্টারপ্রেনার • ডিজিটাল মার্কেটিং',
                    'rating' => 5.0,
                    'review_text' => 'গুগল সার্চ কনসোল ও ইউটিউব অ্যাডস শেখার পর নিজের ছোট হস্তশিল্পের বিজনেসের অ্যাড রান করি। কোর্স ফি-এর টাকা ২ মাসের সেলস প্রফিটেই উঠে এসেছে! মেয়েদের শেখার জন্য মর্নিং আইটির পরিবেশ অত্যন্ত সম্মানজনক ও নিরাপদ।',
                    'review_date' => '৩ দিন আগে',
                    'review_url' => 'https://facebook.com',
                    'is_active' => true,
                    'is_featured' => true,
                    'order' => 11,
                ],
                [
                    'platform' => 'google',
                    'reviewer_name' => 'কামরুল হাসান রিফাত',
                    'reviewer_avatar' => null,
                    'reviewer_title' => '২D মোশন এক্সপার্ট • মোশন গ্রাফিক্স ব্যাচ',
                    'rating' => 5.0,
                    'review_text' => 'ল্যাবে হাই-কনফিগ পিসি থাকার কারণে আফটার ইফেক্টসের হেভি রেন্ডারিং ও প্র্যাকটিস করতে এক ফোঁটাও কষ্ট হয়নি। ট্রেইনারদের ফ্রেন্ডলি ব্যবহার ও গাইডলাইন যেকোনো নতুন শিক্ষার্থীর শেখার আগ্রহ বহুগুণ বাড়িয়ে দেয়।',
                    'review_date' => '২ দিন আগে',
                    'review_url' => 'https://maps.google.com',
                    'is_active' => true,
                    'is_featured' => true,
                    'order' => 12,
                ],
            ];

            foreach ($reviews as $rev) {
                DB::table('platform_reviews')->updateOrInsert(
                    ['reviewer_name' => $rev['reviewer_name']],
                    array_merge($rev, [
                        'created_at' => now(),
                        'updated_at' => now(),
                    ])
                );
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Safe no-op to preserve customer operational data
    }
};


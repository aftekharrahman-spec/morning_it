<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AgencyService;

class AgencyServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'title' => '১. লোগো ও ব্র্যান্ড আইডেন্টিটি ডিজাইন',
                'english_title' => 'Logo Design & Brand Identity',
                'slug' => 'logo-design-brand-identity',
                'badge_text' => 'ব্র্যান্ডিং সলিউশন',
                'badge_color' => 'pink',
                'icon_key' => 'logo',
                'tagline' => 'ব্যবসায়ের লক্ষ্য ও দর্শনের সাথে মানানসই সম্পূর্ণ মৌলিক ও প্রিমিয়াম ভেক্টর লোগো, ব্র্যান্ড কালার প্যালেট, টাইপোগ্রাফি এবং কমপ্লিট ব্র্যান্ড স্টাইল গাইড তৈরি।',
                'features' => [
                    '১০০% ইউনিক ও কপিরাইট সুরক্ষিত ভেক্টর লোগো',
                    'কমপ্লিট ব্র্যান্ড বুক ও স্টাইল গাইডলাইন',
                    'প্রিন্ট ও ডিজিটালের সব সোর্স ফাইল (AI, EPS, SVG, PNG)',
                ],
                'starting_price' => '৳ ৩,০০০+',
                'sort_order' => 1,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'title' => '২. গ্রাফিক ডিজাইন ও UI/UX ইন্টারফেস',
                'english_title' => 'Graphic Design & UI/UX Interface',
                'slug' => 'graphic-design-ui-ux',
                'badge_text' => 'গ্রাফিক ও UI/UX',
                'badge_color' => 'purple',
                'icon_key' => 'design',
                'tagline' => 'সোশ্যাল মিডিয়া অ্যাড ব্যানার, প্রোডাক্ট প্যাকেজিং, ব্রোশার এবং ফিগমা (Figma) দিয়ে আধুনিক হাই-কনভার্টিং ওয়েবসাইট ও মোবাইল অ্যাপ ইউজার ইন্টারফেস ডিজাইন।',
                'features' => [
                    'সোশ্যাল মিডিয়া ক্যাম্পেইন ব্যানার ও ফ্লায়ার',
                    'Figma ল্যান্ডিং পেজ ও অ্যাপ প্রোটোটাইপ ডিজাইন',
                    'কমার্শিয়াল প্যাকেজিং ও ৩D মকআপ প্রেজেন্টেশন',
                ],
                'starting_price' => '৳ ২,৫০০+',
                'sort_order' => 2,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'title' => '৩. ওয়েবসাইট ও কাস্টম সফটওয়্যার ডেভেলপমেন্ট',
                'english_title' => 'Web & Custom Software Development',
                'slug' => 'web-software-development',
                'badge_text' => 'MOST POPULAR',
                'badge_color' => 'blue',
                'icon_key' => 'web',
                'tagline' => 'ব্যবসার জন্য ফাস্ট-লোডিং, মোবাইল ফ্রেন্ডলি ও এসইও অপ্টিমাইজড আধুনিক বিজনেস ওয়েবসাইট, ইকমার্স প্ল্যাটফর্ম ও পূর্ণাঙ্গ ওয়েব অ্যাপ্লিকেশন ডেভেলপমেন্ট।',
                'features' => [
                    '১০০% রেস্পন্সিভ ও আল্ট্রাফাস্ট ওয়েবসাইট',
                    'অ্যাডমিন ড্যাশবোর্ড ও কন্টেন্ট ম্যানেজমেন্ট',
                    'পেমেন্ট গেটওয়ে ও কাস্টম API ইন্টিগ্রেশন',
                ],
                'starting_price' => '৳ ১৫,০০০+',
                'sort_order' => 3,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => '৪. ডিজিটাল মার্কেটিং ও মেটা/গুগল অ্যাডস',
                'english_title' => 'Digital Marketing & Performance Ads',
                'slug' => 'digital-marketing-performance-ads',
                'badge_text' => 'হাই কনভার্সন',
                'badge_color' => 'pink',
                'icon_key' => 'marketing',
                'tagline' => 'টার্গেটেড ফেসবুক ও ইনস্টাগ্রাম (Meta) অ্যাডস ক্যাম্পেইন, গুগল সার্চ ও ইউটিউব ভিডিও মার্কেটিং, রিটার্গেটিং সেলস ফানেল এবং লিড জেনারেশন সলিউশন।',
                'features' => [
                    'Meta Pixel ও Conversion API ট্র্যাকিং সেটআপ',
                    'হাই ROAS সেলস ক্যাম্পেইন ও লিড ফানেল',
                    'Google Ads, YouTube Ads ও লোকাল এসইও বৃদ্ধি',
                ],
                'starting_price' => '৳ ৫,০০০+',
                'sort_order' => 4,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'title' => '৫. কমার্শিয়াল ভিডিও এডিটিং ও মোশন',
                'english_title' => 'Commercial Video Editing & Motion Graphics',
                'slug' => 'video-editing-motion-graphics',
                'badge_text' => 'ভিডিও ও মোশন',
                'badge_color' => 'rose',
                'icon_key' => 'video',
                'tagline' => 'ইউটিউব কনটেন্ট, ফেসবুক ও ইনস্টাগ্রাম রিলস, শর্টস, বিজ্ঞাপনী প্রমো ভিডিও, সিনেমাটিক কালার গ্রেডিং এবং ২D মোশন গ্রাফিক্স টাইটেল অ্যানিমেশন।',
                'features' => [
                    'সোশ্যাল মিডিয়া রিলস, শর্টস ও বিজ্ঞাপনী কাট',
                    'সিনেমাটিক কালার গ্রেডিং ও মোশন গ্রাফিক্স',
                    'হাই-কোয়ালিটি সাউন্ড মিক্সিং ও ডায়ালগ সিঙ্ক',
                ],
                'starting_price' => '৳ ৩,৫০০+',
                'sort_order' => 5,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'title' => '৬. প্রফেশনাল ভয়েস ওভার ও অডিও প্রোডাকশন',
                'english_title' => 'Voice Over & Audio Production',
                'slug' => 'voice-over-audio-production',
                'badge_text' => 'অডিও ও ডাবিং',
                'badge_color' => 'amber',
                'icon_key' => 'audio',
                'tagline' => 'টিভি/ডিজিটাল বিজ্ঞাপনের জন্য স্পষ্ট ও আকর্ষণীয় ভয়েস ওভার, বাংলা ও ইংরেজি ডাবিং, স্টুডিও সাউন্ড ক্লিনিং, নয়েজ রিমুভাল ও পডকাস্ট অডিও মাস্টারিং।',
                'features' => [
                    'বাণিজ্যিক বিজ্ঞাপনের ভয়েসওভার ও স্টোরিটেলিং',
                    'Adobe Audition স্টুডিও নয়েজ ক্লিনিং ও EQ',
                    'পডকাস্ট ও ডাবিং প্রজেক্টের ক্রিস্টাল ক্লিয়ার ডেলিভারি',
                ],
                'starting_price' => '৳ ২,০০০+',
                'sort_order' => 6,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'title' => '৭. ক্লায়েন্ট ইংলিশ ও বিজনেস কনটেন্ট রাইটিং',
                'english_title' => 'Client English & Business Content Writing',
                'slug' => 'client-english-business-content',
                'badge_text' => 'কনটেন্ট ও বিজনেস',
                'badge_color' => 'emerald',
                'icon_key' => 'content',
                'tagline' => 'বিদেশি বায়ারদের সাথে প্রফেশনাল বিজনেস কমিউনিকেশন হ্যান্ডলিং, হাই-কনভার্টিং প্রপোজাল ও পিচ ডেক তৈরি, এসইও ব্লগ আর্টিকেল ও ওয়েবসাইট কনটেন্ট রাইটিং।',
                'features' => [
                    'উইনিং ক্লায়েন্ট প্রপোজাল ও বিজনেস পিচ রাইটিং',
                    'এসইও অপ্টিমাইজড ব্র্যান্ড কনটেন্ট ও কপিরাইটিং',
                    'আন্তর্জাতিক মার্কেটপ্লেস ও ইমেইল ড্রাফটিং সহায়তা',
                ],
                'starting_price' => '৳ ২,০০০+',
                'sort_order' => 7,
                'is_featured' => false,
                'is_active' => true,
            ],
        ];

        foreach ($services as $srv) {
            AgencyService::updateOrCreate(
                ['slug' => $srv['slug']],
                $srv
            );
        }
    }
}

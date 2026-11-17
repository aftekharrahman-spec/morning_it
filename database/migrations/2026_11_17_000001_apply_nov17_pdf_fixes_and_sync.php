<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        // 1. Site Settings Fixes (Footer spelling, Micro Jobs heading & Bangla typo, Flagship Skills capitalization)
        if (Schema::hasTable('site_settings')) {
            $footerDesc = DB::table('site_settings')->where('key', 'footer_description')->first();
            if ($footerDesc && is_string($footerDesc->value)) {
                $cleanFooter = str_ireplace(
                    ['there online presence', 'grow there '],
                    ['their online presence', 'grow their '],
                    $footerDesc->value
                );
                if ($cleanFooter !== $footerDesc->value) {
                    DB::table('site_settings')
                        ->where('key', 'footer_description')
                        ->update(['value' => $cleanFooter, 'updated_at' => $now]);
                }
            }

            $headingRow = DB::table('site_settings')->where('key', 'scholarship_heading_title')->first();
            if ($headingRow && is_string($headingRow->value)) {
                $cleanHeading = trim((string) preg_replace(
                    '/without any admission fee\s+or\s+admission\.?/i',
                    'without any admission fee.',
                    $headingRow->value
                ));
                if ($cleanHeading !== $headingRow->value) {
                    DB::table('site_settings')
                        ->where('key', 'scholarship_heading_title')
                        ->update(['value' => $cleanHeading, 'updated_at' => $now]);
                }
            }

            foreach (['scholarship_check_1', 'scholarship_check_2', 'scholarship_check_3', 'scholarship_check_4'] as $checkKey) {
                $row = DB::table('site_settings')->where('key', $checkKey)->first();
                if ($row && is_string($row->value) && str_contains($row->value, 'তুলা')) {
                    DB::table('site_settings')
                        ->where('key', $checkKey)
                        ->update([
                            'value' => str_replace('তুলা', 'তোলা', $row->value),
                            'updated_at' => $now,
                        ]);
                }
            }

            $skillsRow = DB::table('site_settings')->where('key', 'flagship_skills_list')->first();
            if ($skillsRow && is_string($skillsRow->value) && $skillsRow->value !== '') {
                $decoded = json_decode($skillsRow->value, true);
                if (is_array($decoded)) {
                    $replacements = [
                        'Ai Prompt Engineering' => 'AI Prompt Engineering',
                        'OpenAi' => 'OpenAI',
                        'Vue.Js' => 'Vue.js',
                    ];
                    foreach ($decoded as &$item) {
                        if (is_array($item)) {
                            foreach (['title', 'subtitle', 'desc'] as $field) {
                                if (!empty($item[$field]) && is_string($item[$field])) {
                                    $item[$field] = strtr($item[$field], $replacements);
                                }
                            }
                        }
                    }
                    unset($item);

                    DB::table('site_settings')
                        ->where('key', 'flagship_skills_list')
                        ->update([
                            'value' => json_encode($decoded, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                            'updated_at' => $now,
                        ]);
                }
            }
        }

        // 2. Agency Services Normalization (Sequential ordering 1..N, consistent ৳ prices & accurate categories)
        if (Schema::hasTable('agency_services')) {
            $services = DB::table('agency_services')->get();
            if ($services->isNotEmpty()) {
                $rankForService = function ($srv): int {
                    $haystack = mb_strtolower(($srv->slug ?? '') . ' ' . ($srv->title ?? '') . ' ' . ($srv->english_title ?? ''));
                    if (str_contains($haystack, 'logo') || str_contains($haystack, 'লোগো')) {
                        return 10;
                    }
                    if (str_contains($haystack, 'uiux') || str_contains($haystack, 'ui/ux') || str_contains($haystack, 'গ্রাফিক')) {
                        return 20;
                    }
                    if (str_contains($haystack, 'packag') || str_contains($haystack, 'প্যাকেজ')) {
                        return 30;
                    }
                    if (str_contains($haystack, 'cover') || str_contains($haystack, 'কভার')) {
                        return 40;
                    }
                    if (str_contains($haystack, 'web') || str_contains($haystack, 'software') || str_contains($haystack, 'ওয়েবসাইট') || str_contains($haystack, 'ওয়েবসাইট')) {
                        return 50;
                    }
                    if (str_contains($haystack, 'marketing') || str_contains($haystack, 'মার্কেটিং')) {
                        return 60;
                    }
                    if (str_contains($haystack, 'video') || str_contains($haystack, 'ভিডিও')) {
                        return 70;
                    }
                    if (str_contains($haystack, 'audio') || str_contains($haystack, 'voice') || str_contains($haystack, 'ভয়েস') || str_contains($haystack, 'ভয়েস')) {
                        return 80;
                    }
                    if (str_contains($haystack, 'content') || str_contains($haystack, 'writing') || str_contains($haystack, 'ইংলিশ') || str_contains($haystack, 'কনটেন্ট') || str_contains($haystack, 'কন্টেন্ট')) {
                        return 90;
                    }
                    return 100 + (int) ($srv->sort_order ?? $srv->id);
                };

                $sorted = $services->sortBy(fn ($s) => sprintf('%04d_%06d', $rankForService($s), $s->id))->values();
                $bnDigits = ['0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯'];

                foreach ($sorted as $index => $srv) {
                    $seq = $index + 1;
                    $seqBn = strtr((string) $seq, $bnDigits);
                    $cleanTitle = trim((string) preg_replace('/^[0-9০-৯]+[\.\)]\s*/u', '', (string) $srv->title));
                    $newTitle = $seqBn . '. ' . $cleanTitle;

                    $haystack = mb_strtolower(($srv->slug ?? '') . ' ' . $cleanTitle . ' ' . ($srv->english_title ?? ''));
                    $newCategory = $srv->category;
                    if (str_contains($haystack, 'packag') || str_contains($haystack, 'প্যাকেজ')) {
                        $newCategory = 'packaging';
                    } elseif (str_contains($haystack, 'cover') || str_contains($haystack, 'কভার')) {
                        $newCategory = 'cover_design';
                    }

                    $price = trim((string) ($srv->starting_price ?? ''));
                    if ($price === '1499') {
                        $price = '৳ ১,৪৯৯+';
                    } elseif ($price === '499+') {
                        $price = '৳ ৪৯৯+';
                    } elseif ($price !== '' && preg_match('/^[0-9০-৯]/u', $price) && !str_contains($price, '৳')) {
                        $price = '৳ ' . $price;
                    }

                    $updatePayload = [
                        'title' => $newTitle,
                        'category' => $newCategory,
                        'starting_price' => $price !== '' ? $price : $srv->starting_price,
                        'sort_order' => $seq,
                        'updated_at' => $now,
                    ];

                    if (!empty($srv->packages) && is_string($srv->packages)) {
                        $pkgs = json_decode($srv->packages, true);
                        if (is_array($pkgs) && isset($pkgs['basic']['price']) && $pkgs['basic']['price'] === '1499') {
                            $pkgs['basic']['price'] = '৳ ১,৪৯৯';
                            $updatePayload['packages'] = json_encode($pkgs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                        }
                    }

                    DB::table('agency_services')->where('id', $srv->id)->update($updatePayload);
                }
            }
        }

        // 3. Blog Posts Fixes (AI Prompt Engineering featured image + deterministic chronological published_at dates)
        if (Schema::hasTable('blog_posts')) {
            DB::table('blog_posts')
                ->where('slug', 'ai-prompt-engineering-faster-design-workflow')
                ->update([
                    'thumbnail' => 'images/blogs/blog-ai-prompt-engineering.jpg',
                    'published_at' => '2026-11-16 09:00:00',
                    'updated_at' => $now,
                ]);

            $chronologicalDates = [
                'upwork-vs-fiverr-where-new-freelancers-start' => '2026-11-15 14:00:00',
                '20-english-sentences-for-client-communication' => '2026-11-15 09:00:00',
                'logo-design-pricing-guide-for-beginners' => '2026-11-14 10:00:00',
                'photoshop-10-seconds-background-remove' => '2026-11-13 10:00:00',
                'fiverr-first-order-5-proven-tips' => '2026-11-12 10:00:00',
                'web-design-development-service-expert-training-modern-tech' => '2026-11-07 10:00:00',
                'digital-marketing-service-expert-training-business-growth' => '2026-11-06 10:00:00',
                'graphic-design-service-expert-training-elevate-branding' => '2026-11-05 10:00:00',
            ];

            foreach ($chronologicalDates as $slug => $pubAt) {
                DB::table('blog_posts')
                    ->where('slug', $slug)
                    ->update(['published_at' => $pubAt, 'updated_at' => $now]);
            }
        }

        // 4. Courses: remove fake equal/higher discount_price so ৳ 8,000 is not shown struck through alongside ৳ 8,000
        if (Schema::hasTable('courses') && Schema::hasColumn('courses', 'discount_price')) {
            DB::table('courses')
                ->whereNotNull('discount_price')
                ->whereColumn('discount_price', '>=', 'price')
                ->update([
                    'discount_price' => null,
                    'updated_at' => $now,
                ]);
        }
    }

    public function down(): void
    {
        // Preserve fixed copy, ordering, and course fee integrity
    }
};

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AgencyService extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'english_title',
        'gig_title',
        'slug',
        'category',
        'badge_text',
        'badge_color',
        'seller_level',
        'icon_key',
        'image_url',
        'gallery_images',
        'packages',
        'tagline',
        'about_gig',
        'description',
        'features',
        'starting_price',
        'delivery_time',
        'revisions',
        'rating',
        'reviews_count',
        'orders_in_queue',
        'sort_order',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'features' => 'array',
        'gallery_images' => 'array',
        'packages' => 'array',
        'rating' => 'float',
        'orders_in_queue' => 'integer',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected $appends = [
        'packages_data',
        'gallery_list',
        'display_image',
        'display_gig_title',
        'category_label',
    ];

    public function getPackagesDataAttribute(): array
    {
        return $this->getPackages();
    }

    public function getCategoryLabelAttribute(): string
    {
        return $this->getCategoryLabel();
    }

    public function getDisplayImageAttribute(): string
    {
        return $this->getDisplayImage();
    }

    public function getGalleryListAttribute(): array
    {
        return $this->getGallery();
    }

    public function getDisplayGigTitleAttribute(): string
    {
        return $this->getDisplayGigTitle();
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($service) {
            if (empty($service->slug)) {
                $service->slug = Str::slug($service->english_title ?: $service->title) . '-' . Str::random(4);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Badge styles matching color scheme.
     */
    public function getBadgeClass(): string
    {
        return match ($this->badge_color) {
            'purple' => 'bg-purple-50 text-purple-700 border-purple-200',
            'blue' => 'bg-blue-50 text-blue-700 border-blue-200',
            'rose' => 'bg-rose-50 text-rose-700 border-rose-200',
            'amber' => 'bg-amber-50 text-amber-800 border-amber-200',
            'emerald' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'indigo' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            default => 'bg-pink-50 text-pink-700 border-pink-200',
        };
    }

    /**
     * Card top gradient bar.
     */
    public function getGradientBarClass(): string
    {
        return match ($this->badge_color) {
            'purple' => 'from-purple-500 via-indigo-600 to-purple-600',
            'blue' => 'from-blue-600 via-indigo-600 to-cyan-500',
            'rose' => 'from-rose-500 via-pink-600 to-red-500',
            'amber' => 'from-amber-400 via-orange-500 to-amber-600',
            'emerald' => 'from-emerald-500 via-teal-500 to-cyan-500',
            'indigo' => 'from-indigo-600 via-blue-600 to-indigo-700',
            default => 'from-pink-500 via-rose-500 to-pink-600',
        };
    }

    /**
     * Icon container gradient.
     */
    public function getIconGradientClass(): string
    {
        return match ($this->badge_color) {
            'purple' => 'from-purple-600 to-indigo-500 text-white shadow-purple-500/25',
            'blue' => 'from-blue-600 via-indigo-600 to-cyan-500 text-white shadow-blue-500/30',
            'rose' => 'from-rose-600 to-red-500 text-white shadow-rose-500/25',
            'amber' => 'from-amber-500 via-orange-500 to-amber-600 text-white shadow-amber-500/25',
            'emerald' => 'from-emerald-600 to-teal-600 text-white shadow-emerald-500/25',
            'indigo' => 'from-indigo-600 to-blue-600 text-white shadow-indigo-500/25',
            default => 'from-pink-600 to-rose-500 text-white shadow-pink-500/25',
        };
    }

    /**
     * Get display image for gig with fallback.
     */
    public function getDisplayImage(): string
    {
        if (!empty($this->image_url)) {
            if ($this->image_url === '/images/gigs/gig-packaging-design.jpg') {
                return '/images/gigs/gig-product-packaging-design.jpg';
            }
            return $this->image_url;
        }

        $allText = strtolower($this->slug . ' ' . $this->title . ' ' . $this->english_title . ' ' . $this->gig_title);
        if (str_contains($allText, 'packag') || str_contains($allText, 'প্যাকেজ')) {
            return '/images/gigs/gig-product-packaging-design.jpg';
        }

        if (str_contains($allText, 'writing') || str_contains($allText, 'রাইটিং') || str_contains($allText, 'content')) {
            return '/images/gigs/gig-content-writing-ecommerce.jpg';
        }

        return match ($this->category ?: $this->icon_key) {
            'branding', 'logo' => '/images/gigs/gig-logo-design.jpg',
            'packaging', 'product' => '/images/gigs/gig-product-packaging-design.jpg',
            'cover_design', 'uiux', 'design' => '/images/gigs/gig-uiux-design.jpg',
            'web', 'software' => '/images/gigs/gig-web-development.jpg',
            'marketing' => '/images/gigs/gig-digital-marketing.jpg',
            'video' => '/images/gigs/gig-video-editing.jpg',
            'audio' => '/images/gigs/gig-voice-over.jpg',
            'content' => '/images/gigs/gig-content-writing-ecommerce.jpg',
            default => '/images/gigs/gig-logo-design.jpg',
        };
    }

    /**
     * Get all gallery images for this gig (always includes main cover image).
     *
     * @return array<int, string>
     */
    public function getGallery(): array
    {
        $gallery = [];
        $mainImage = $this->getDisplayImage();
        if (!empty($mainImage)) {
            $gallery[] = $mainImage;
        }

        if (is_array($this->gallery_images)) {
            foreach ($this->gallery_images as $img) {
                if ($img === '/images/gigs/gig-packaging-design.jpg') {
                    $img = '/images/gigs/gig-product-packaging-design.jpg';
                }
                if (!empty($img) && !in_array($img, $gallery)) {
                    $gallery[] = $img;
                }
            }
        }

        if (empty($gallery)) {
            $gallery[] = $this->getDisplayImage();
        }

        return array_values($gallery);
    }

    /**
     * Alias for getGallery() to ensure backward compatibility.
     *
     * @return array<int, string>
     */
    public function getGalleryList(): array
    {
        return $this->getGallery();
    }

    /**
     * Get Fiverr-style gig headline/title.
     */
    public function getDisplayGigTitle(): string
    {
        if (!empty($this->gig_title)) {
            return $this->gig_title;
        }

        if (!empty($this->english_title)) {
            return "I will provide professional " . strtolower($this->english_title) . " services";
        }

        return "I will provide high quality " . $this->title;
    }

    /**
     * Get human-readable category name.
     */
    public function getCategoryLabel(): string
    {
        return match ($this->category) {
            'branding', 'logo' => 'Logo & Branding',
            'packaging', 'product' => 'Product & Package Design',
            'cover_design' => 'Cover Photo Design',
            'uiux', 'design' => $this->inferUiUxSubcategoryLabel(),
            'web', 'software' => 'Web & Software',
            'marketing' => 'Digital Marketing',
            'video' => 'Video & Motion',
            'audio' => 'Audio & Voice',
            'content' => 'Content Writing',
            default => 'Creative Service',
        };
    }

    /**
     * Disambiguate legacy 'uiux' records for Packaging or Cover Photo without misclassifying Graphic & UI/UX.
     */
    private function inferUiUxSubcategoryLabel(): string
    {
        $titleAndSlug = mb_strtolower($this->slug . ' ' . $this->title);
        $isPrimaryGraphicUiUx = str_contains($titleAndSlug, 'uiux')
            || str_contains($titleAndSlug, 'ui-ux')
            || str_contains($titleAndSlug, 'ui/ux')
            || str_contains($titleAndSlug, 'গ্রাফিক');

        if (!$isPrimaryGraphicUiUx) {
            if (str_contains($titleAndSlug, 'প্যাকেজ') || str_contains($titleAndSlug, 'packag')) {
                return 'Product & Package Design';
            }
            if (str_contains($titleAndSlug, 'কভার ফটো') || str_contains($titleAndSlug, 'cover-photo') || str_contains($titleAndSlug, 'cover photo')) {
                return 'Cover Photo Design';
            }
        }

        return 'Graphic & UI/UX';
    }

    /**
     * Return consistently formatted starting price with currency prefix (৳ ).
     */
    public function getFormattedStartingPrice(string $fallback = 'প্রজেক্ট অনুযায়ী'): string
    {
        $raw = trim((string) ($this->starting_price ?? ''));
        if ($raw === '') {
            return $fallback;
        }

        if ($raw === '1499') {
            return '৳ ১,৪৯৯+';
        }
        if ($raw === '499+') {
            return '৳ ৪৯৯+';
        }

        if (preg_match('/^[0-9০-৯]/u', $raw) && !str_contains($raw, '৳')) {
            return '৳ ' . $raw;
        }

        return str_starts_with($raw, '৳') && !str_starts_with($raw, '৳ ')
            ? '৳ ' . ltrim(mb_substr($raw, 1))
            : $raw;
    }

    /**
     * SVG icon representation.
     */
    public function renderIcon(): string
    {
        return match ($this->icon_key) {
            'web' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>',
            'design', 'uiux' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>',
            'marketing' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>',
            'video' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>',
            'audio' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>',
            'content' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>',
            default => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>',
        };
    }

    /**
     * Get seller badge style.
     */
    public function getSellerBadgeClass(): string
    {
        return match ($this->seller_level) {
            'Pro Verified Agency', 'Top Rated Plus' => 'bg-emerald-600 text-white shadow-emerald-500/20',
            'Top Rated Agency' => 'bg-amber-500 text-white shadow-amber-500/20',
            'Level 2 Agency' => 'bg-sky-600 text-white shadow-sky-500/20',
            default => 'bg-primary-600 text-white shadow-primary-500/20',
        };
    }

    /**
     * Get 3-tier Fiverr pricing packages (Basic, Standard, Premium) with smart defaults.
     */
    public function getPackages(): array
    {
        $raw = is_array($this->packages) ? $this->packages : [];
        $basePrice = $this->starting_price ?: '৳ ২,৫০০';
        $numPrice = (int) preg_replace('/[^\d]/', '', $basePrice);
        if ($numPrice <= 0) $numPrice = 2500;

        $stdPriceNum = (int) round($numPrice * 2.2);
        $premPriceNum = (int) round($numPrice * 4.5);

        $defaultFeatures = is_array($this->features) && count($this->features) > 0 
            ? $this->features 
            : ['১০০% ইউনিক ও প্রফেশনাল কাজ', 'ফুল কমার্শিয়াল রাইটস লাইসেন্স', 'দ্রুত ডেলিভারি ও সাপোর্ট'];

        $defaultPackages = [
            'basic' => [
                'name' => 'বেসিক প্যাকেজ (Starter)',
                'price' => $basePrice,
                'delivery_time' => $this->delivery_time ?: '২-৩ দিন',
                'revisions' => $this->revisions ?: '৩ বার রিভিশন',
                'description' => 'বেসিক স্টার্টার সলিউশন — দ্রুত এবং কোয়ালিটি সম্পন্ন কাজ। প্রজেক্টের প্রাথমিক কাজের জন্য উপযুক্ত।',
                'features' => array_slice($defaultFeatures, 0, 3),
            ],
            'standard' => [
                'name' => 'স্ট্যান্ডার্ড প্যাকেজ (Recommended)',
                'price' => '৳ ' . number_format($stdPriceNum),
                'delivery_time' => '৩-৪ দিন',
                'revisions' => '৫ বার রিভিশন',
                'description' => 'স্ট্যান্ডার্ড প্রফেশনাল সলিউশন — এডিটেবল সোর্স ফাইল, একাধিক ভ্যারিয়েশন ও কমপ্লিট অ্যাসেটস সহ।',
                'features' => array_slice(array_merge($defaultFeatures, ['এডিটেবল সোর্স ও ভেক্টর ফাইল', '৩ডি রিয়্যালিস্টিক প্রিভিউ মকআপ']), 0, 5),
            ],
            'premium' => [
                'name' => 'প্রিমিয়াম ভিআইপি স্যুট (VIP Agency)',
                'price' => '৳ ' . number_format($premPriceNum),
                'delivery_time' => '৫-৭ দিন',
                'revisions' => 'আনলিমিটেড রিভিশন',
                'description' => 'আল্ট্রা প্রিমিয়াম ফুল স্যুট — সম্পূর্ণ এজেন্সি লেভেল ডেলিভারেবলস, লাইফটাইম সাপোর্ট ও প্রায়োরিটি হ্যান্ডলিং।',
                'features' => array_slice(array_merge($defaultFeatures, ['সম্পূর্ণ সোর্স ও ভেক্টর ফাইল', 'কমপ্লিট ব্র্যান্ড গাইডলাইন', 'ভিআইপি প্রায়োরিটি সাপোর্ট ও আনলিমিটেড রিভিশন']), 0, 6),
            ],
        ];

        return [
            'basic' => array_merge($defaultPackages['basic'], $raw['basic'] ?? []),
            'standard' => array_merge($defaultPackages['standard'], $raw['standard'] ?? []),
            'premium' => array_merge($defaultPackages['premium'], $raw['premium'] ?? []),
        ];
    }

    /**
     * Get specific package tier.
     */
    public function getPackage(string $tier): array
    {
        $all = $this->getPackages();
        return $all[$tier] ?? $all['basic'];
    }

    /**
     * Get detailed 'About this gig' text.
     */
    public function getAboutGig(): string
    {
        if (!empty($this->about_gig)) {
            return $this->about_gig;
        }

        if (!empty($this->description)) {
            return $this->description;
        }

        return ($this->tagline ?: $this->title) . "। মর্নিং-আইটি ডিজিটাল এজেন্সির টপ-রেটেড প্রফেশনাল টিম দ্বারা আন্তর্জাতিক কোয়ালিটিতে আপনার প্রজেক্ট সম্পূর্ণ তৈরি করা হবে। আমরা শতভাগ ক্লায়েন্ট সন্তুষ্টি এবং অন-টাইম ডেলিভারি নিশ্চিত করি।";
    }
}

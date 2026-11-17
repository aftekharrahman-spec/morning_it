<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AgencyService;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class AdminAgencyServiceController extends Controller
{
    /**
     * Display all agency services with stats and management controls.
     */
    public function index(Request $request)
    {
        $query = AgencyService::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('english_title', 'like', "%{$search}%")
                  ->orWhere('gig_title', 'like', "%{$search}%")
                  ->orWhere('tagline', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $services = $query->orderBy('sort_order', 'asc')->get();

        $stats = [
            'total' => AgencyService::count(),
            'active' => AgencyService::where('is_active', true)->count(),
            'inactive' => AgencyService::where('is_active', false)->count(),
            'featured' => AgencyService::where('is_featured', true)->count(),
        ];

        $editServiceId = $request->input('edit');

        return view('admin.services.index', compact('services', 'stats', 'editServiceId'));
    }

    /**
     * Show full JSON details for a specific gig (for live preview & edit).
     */
    public function show($id)
    {
        $service = AgencyService::findOrFail($id);

        return response()->json([
            'success' => true,
            'service' => $service,
            'packages' => $service->getPackages(),
            'gallery' => $service->getGallery(),
            'category_label' => $service->getCategoryLabel(),
            'seller_badge_class' => $service->getSellerBadgeClass(),
        ]);
    }

    /**
     * Store a newly created agency service / gig with multiple gallery images.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:191',
            'english_title' => 'nullable|string|max:191',
            'gig_title' => 'nullable|string|max:255',
            'category' => 'required|string|in:branding,uiux,packaging,cover_design,web,marketing,video,audio,content,custom',
            'badge_text' => 'nullable|string|max:100',
            'badge_color' => 'required|string|in:pink,purple,blue,rose,amber,emerald,indigo',
            'seller_level' => 'nullable|string|max:100',
            'icon_key' => 'required|string|in:logo,design,web,marketing,video,audio,content,custom',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
            'image_url' => 'nullable|string|max:500',
            'gallery' => 'nullable|array',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
            'gallery_urls' => 'nullable|string',
            'tagline' => 'required|string|max:500',
            'about_gig' => 'nullable|string',
            'features_text' => 'nullable|string',
            'packages' => 'nullable|array',
            'starting_price' => 'nullable|string|max:100',
            'delivery_time' => 'nullable|string|max:100',
            'revisions' => 'nullable|string|max:100',
            'orders_in_queue' => 'nullable|integer|min:0|max:999',
            'rating' => 'nullable|numeric|min:1|max:5',
            'reviews_count' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer',
        ], [
            'title.required' => 'সার্ভিসের বাংলা নাম প্রদান করুন।',
            'category.required' => 'একটি ক্যাটাগরি নির্বাচন করুন।',
            'tagline.required' => 'সার্ভিসের সংক্ষিপ্ত বিবরণ বা ট্যাগলাইন লিখুন।',
            'image.image' => 'কভার ছবিটি একটি বৈধ ইমেজ হতে হবে।',
            'gallery.*.image' => 'গ্যালারির প্রতিটি ফাইল বৈধ ইমেজ হতে হবে।',
        ]);

        $destination = public_path('uploads/services');
        if (!File::isDirectory($destination)) {
            File::makeDirectory($destination, 0755, true, true);
        }

        // 1. Handle Primary Cover Image Upload
        $imageUrl = $request->input('image_url');
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $inspection = \App\Services\SecurityUploadService::inspectUploadedFile($file, ['jpeg', 'png', 'jpg', 'webp', 'svg']);
            if (!$inspection['safe']) {
                return back()->withErrors(['image' => $inspection['error']])->withInput();
            }
            $fileName = 'gig_' . time() . '_' . Str::random(8) . '.' . $inspection['extension'];
            $file->move($destination, $fileName);
            $imageUrl = '/uploads/services/' . $fileName;
        }

        // 2. Handle Multiple Gallery Images
        $galleryImages = [];

        // Add main cover first if present
        if (!empty($imageUrl)) {
            $galleryImages[] = $imageUrl;
        }

        // Multiple files upload
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $index => $gFile) {
                if ($gFile && $gFile->isValid()) {
                    $gInspection = \App\Services\SecurityUploadService::inspectUploadedFile($gFile, ['jpeg', 'png', 'jpg', 'webp', 'svg']);
                    if ($gInspection['safe']) {
                        $gFileName = 'gig_gallery_' . time() . '_' . $index . '_' . Str::random(6) . '.' . $gInspection['extension'];
                        $gFile->move($destination, $gFileName);
                        $galleryImages[] = '/uploads/services/' . $gFileName;
                    }
                }
            }
        }

        // Additional text URLs
        if ($request->filled('gallery_urls')) {
            $lines = preg_split('/[\r\n,]+/', $request->input('gallery_urls'));
            foreach ($lines as $urlLine) {
                $trimmedUrl = trim($urlLine);
                if (!empty($trimmedUrl) && !in_array($trimmedUrl, $galleryImages)) {
                    $galleryImages[] = $trimmedUrl;
                }
            }
        }

        // Fallback default image if none provided
        if (empty($imageUrl)) {
            if (!empty($galleryImages)) {
                $imageUrl = $galleryImages[0];
            } else {
                $imageUrl = match ($request->input('category')) {
                    'branding' => '/images/gigs/gig-logo-design.jpg',
                    'packaging' => '/images/gigs/gig-product-packaging-design.jpg',
                    'cover_design', 'uiux' => '/images/gigs/gig-uiux-design.jpg',
                    'web' => '/images/gigs/gig-web-development.jpg',
                    'marketing' => '/images/gigs/gig-digital-marketing.jpg',
                    'video' => '/images/gigs/gig-video-editing.jpg',
                    'audio' => '/images/gigs/gig-voice-over.jpg',
                    'content' => '/images/gigs/gig-content-writing.jpg',
                    default => '/images/gigs/gig-logo-design.jpg',
                };
                $galleryImages[] = $imageUrl;
            }
        }

        // Parse features from newline-separated text
        $features = [];
        if ($request->filled('features_text')) {
            $lines = explode("\n", $request->input('features_text'));
            foreach ($lines as $line) {
                $trimmed = trim($line, " \t\n\r\0\x0B-•*");
                if (!empty($trimmed)) {
                    $features[] = $trimmed;
                }
            }
        }

        $slug = Str::slug($request->input('english_title') ?: $request->input('title'));
        if (empty($slug) || AgencyService::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::random(4);
        }

        $nextOrder = $request->filled('sort_order') 
            ? (int)$request->input('sort_order') 
            : ((AgencyService::max('sort_order') ?? 0) + 1);

        $packages = $this->parsePackages($request);
        $startingPrice = $request->input('starting_price') 
            ?: ($packages['basic']['price'] ?? '৳ ২,৫০০+');

        $service = AgencyService::create([
            'title' => $request->input('title'),
            'english_title' => $request->input('english_title'),
            'gig_title' => $request->input('gig_title') ?: ('I will provide ' . ($request->input('english_title') ?: $request->input('title'))),
            'slug' => $slug,
            'category' => $request->input('category', 'branding'),
            'badge_text' => $request->input('badge_text', 'স্পেশালাইজড সার্ভিস'),
            'badge_color' => $request->input('badge_color', 'pink'),
            'seller_level' => $request->input('seller_level', 'Top Rated Agency'),
            'icon_key' => $request->input('icon_key', 'design'),
            'image_url' => $imageUrl,
            'gallery_images' => array_values(array_unique(array_filter($galleryImages))),
            'packages' => $packages,
            'tagline' => $request->input('tagline'),
            'about_gig' => $request->input('about_gig'),
            'features' => $features,
            'starting_price' => $startingPrice,
            'delivery_time' => $packages['basic']['delivery_time'] ?? $request->input('delivery_time', '২-৩ দিন'),
            'revisions' => $packages['basic']['revisions'] ?? $request->input('revisions', 'আনলিমিটেড রিভিশন'),
            'orders_in_queue' => (int)$request->input('orders_in_queue', 3),
            'rating' => $request->input('rating', 5.0),
            'reviews_count' => $request->input('reviews_count', '২৮+ ক্লায়েন্ট রিভিউ'),
            'sort_order' => $nextOrder,
            'is_featured' => $request->has('is_featured'),
            'is_active' => $request->has('is_active'),
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'নতুন গিগ একাধিক ছবিসহ সফলভাবে তৈরি হয়েছে এবং লাইভ হয়েছে!',
                'service' => $service,
            ]);
        }

        return redirect()->route('admin.agency-services.index')
            ->with('success', 'নতুন গিগ একাধিক ছবিসহ সফলভাবে তৈরি হয়েছে এবং ওয়েবসাইটে লাইভ হয়েছে!');
    }

    /**
     * Update an existing agency service / gig with multiple gallery images.
     */
    public function update(Request $request, $id)
    {
        $service = AgencyService::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:191',
            'english_title' => 'nullable|string|max:191',
            'gig_title' => 'nullable|string|max:255',
            'category' => 'required|string|in:branding,uiux,packaging,cover_design,web,marketing,video,audio,content,custom',
            'badge_text' => 'nullable|string|max:100',
            'badge_color' => 'required|string|in:pink,purple,blue,rose,amber,emerald,indigo',
            'seller_level' => 'nullable|string|max:100',
            'icon_key' => 'required|string|in:logo,design,web,marketing,video,audio,content,custom',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
            'image_url' => 'nullable|string|max:500',
            'gallery' => 'nullable|array',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
            'gallery_urls' => 'nullable|string',
            'kept_gallery_images' => 'nullable|string',
            'tagline' => 'required|string|max:500',
            'about_gig' => 'nullable|string',
            'features_text' => 'nullable|string',
            'packages' => 'nullable|array',
            'starting_price' => 'nullable|string|max:100',
            'delivery_time' => 'nullable|string|max:100',
            'revisions' => 'nullable|string|max:100',
            'orders_in_queue' => 'nullable|integer|min:0|max:999',
            'rating' => 'nullable|numeric|min:1|max:5',
            'reviews_count' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer',
        ], [
            'image.image' => 'আপলোড করা ফাইলটি একটি বৈধ ছবি হতে হবে।',
            'image.max' => 'ছবির সাইজ সর্বোচ্চ ৫ মেগাবাইট হতে পারবে।',
            'gallery.*.image' => 'গ্যালারির প্রতিটি ফাইল বৈধ ইমেজ হতে হবে।',
        ]);

        $destination = public_path('uploads/services');
        if (!File::isDirectory($destination)) {
            File::makeDirectory($destination, 0755, true, true);
        }

        // 1. Handle Primary Cover Image Upload
        $imageUrl = $request->input('image_url');
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $inspection = \App\Services\SecurityUploadService::inspectUploadedFile($file, ['jpeg', 'png', 'jpg', 'webp', 'svg']);
            if (!$inspection['safe']) {
                return back()->withErrors(['image' => $inspection['error']])->withInput();
            }
            $fileName = 'gig_' . time() . '_' . Str::random(8) . '.' . $inspection['extension'];
            $file->move($destination, $fileName);
            $imageUrl = '/uploads/services/' . $fileName;
        }

        // 2. Handle Existing Kept Gallery Images
        $galleryImages = [];
        if ($request->has('kept_gallery_images')) {
            $decoded = json_decode($request->input('kept_gallery_images'), true);
            if (is_array($decoded)) {
                $galleryImages = $decoded;
            }
        } else {
            $galleryImages = is_array($service->gallery_images) ? $service->gallery_images : [];
        }

        // Ensure newly uploaded or specified cover image is in gallery
        if (!empty($imageUrl) && !in_array($imageUrl, $galleryImages)) {
            array_unshift($galleryImages, $imageUrl);
        }

        // 3. Handle Newly Uploaded Gallery Files
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $index => $gFile) {
                if ($gFile && $gFile->isValid()) {
                    $gInspection = \App\Services\SecurityUploadService::inspectUploadedFile($gFile, ['jpeg', 'png', 'jpg', 'webp', 'svg']);
                    if ($gInspection['safe']) {
                        $gFileName = 'gig_gallery_' . time() . '_' . $index . '_' . Str::random(6) . '.' . $gInspection['extension'];
                        $gFile->move($destination, $gFileName);
                        $galleryImages[] = '/uploads/services/' . $gFileName;
                    }
                }
            }
        }

        // 4. Handle Additional text URLs
        if ($request->filled('gallery_urls')) {
            $lines = preg_split('/[\r\n,]+/', $request->input('gallery_urls'));
            foreach ($lines as $urlLine) {
                $trimmedUrl = trim($urlLine);
                if (!empty($trimmedUrl) && !in_array($trimmedUrl, $galleryImages)) {
                    $galleryImages[] = $trimmedUrl;
                }
            }
        }

        $galleryImages = array_values(array_unique(array_filter($galleryImages)));
        if (empty($imageUrl) && !empty($galleryImages)) {
            $imageUrl = $galleryImages[0];
        }

        $features = [];
        if ($request->filled('features_text')) {
            $lines = explode("\n", $request->input('features_text'));
            foreach ($lines as $line) {
                $trimmed = trim($line, " \t\n\r\0\x0B-•*");
                if (!empty($trimmed)) {
                    $features[] = $trimmed;
                }
            }
        } else {
            $features = $service->features ?? [];
        }

        $packages = $this->parsePackages($request, $service->packages);
        $startingPrice = $request->input('starting_price')
            ?: ($packages['basic']['price'] ?? ($service->starting_price ?: '৳ ২,৫০০+'));

        $service->update([
            'title' => $request->input('title'),
            'english_title' => $request->input('english_title'),
            'gig_title' => $request->input('gig_title') ?: $service->gig_title,
            'category' => $request->input('category', $service->category ?? 'branding'),
            'badge_text' => $request->input('badge_text', 'স্পেশালাইজড সার্ভিস'),
            'badge_color' => $request->input('badge_color', 'pink'),
            'seller_level' => $request->input('seller_level', $service->seller_level ?? 'Top Rated Agency'),
            'icon_key' => $request->input('icon_key', 'design'),
            'image_url' => $imageUrl,
            'gallery_images' => $galleryImages,
            'packages' => $packages,
            'tagline' => $request->input('tagline'),
            'about_gig' => $request->input('about_gig', $service->about_gig),
            'features' => $features,
            'starting_price' => $startingPrice,
            'delivery_time' => $packages['basic']['delivery_time'] ?? $request->input('delivery_time', $service->delivery_time ?? '২-৩ দিন'),
            'revisions' => $packages['basic']['revisions'] ?? $request->input('revisions', $service->revisions ?? 'আনলিমিটেড রিভিশন'),
            'orders_in_queue' => (int)$request->input('orders_in_queue', $service->orders_in_queue ?? 3),
            'rating' => $request->input('rating', $service->rating ?? 5.0),
            'reviews_count' => $request->input('reviews_count', $service->reviews_count ?? '২৮+ ক্লায়েন্ট রিভিউ'),
            'sort_order' => (int)$request->input('sort_order', $service->sort_order),
            'is_featured' => $request->has('is_featured'),
            'is_active' => $request->has('is_active'),
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'গিগ, ৩-টায়ার প্রাইসিং প্যাকেজ ও গ্যালারি সফলভাবে আপডেট করা হয়েছে!',
                'service' => $service->fresh(),
            ]);
        }

        return redirect()->route('admin.agency-services.index')
            ->with('success', 'গিগ, ৩-টায়ার প্রাইসিং প্যাকেজ ও গ্যালারি সফলভাবে আপডেট করা হয়েছে!');
    }

    /**
     * Parse 3-tier Fiverr pricing packages from request inputs.
     */
    private function parsePackages(Request $request, ?array $existingPackages = null): array
    {
        $tiers = ['basic', 'standard', 'premium'];
        $parsed = is_array($existingPackages) ? $existingPackages : [];

        $inputPackages = $request->input('packages', []);
        if (!is_array($inputPackages) || empty($inputPackages)) {
            return $parsed;
        }

        foreach ($tiers as $tier) {
            if (isset($inputPackages[$tier]) && is_array($inputPackages[$tier])) {
                $tData = $inputPackages[$tier];
                
                // Parse features from newline separated text
                $features = [];
                if (!empty($tData['features_text'])) {
                    $lines = explode("\n", $tData['features_text']);
                    foreach ($lines as $line) {
                        $tr = trim($line, " \t\n\r\0\x0B-•*");
                        if (!empty($tr)) {
                            $features[] = $tr;
                        }
                    }
                } elseif (isset($tData['features']) && is_array($tData['features'])) {
                    $features = $tData['features'];
                }

                $parsed[$tier] = [
                    'name' => $tData['name'] ?? (ucfirst($tier) . ' Package'),
                    'price' => $tData['price'] ?? '',
                    'delivery_time' => $tData['delivery_time'] ?? '',
                    'revisions' => $tData['revisions'] ?? '',
                    'description' => $tData['description'] ?? '',
                    'features' => $features,
                ];
            }
        }

        return $parsed;
    }

    /**
     * 1-Click Toggle Active status.
     */
    public function toggle($id)
    {
        $service = AgencyService::findOrFail($id);
        $service->is_active = !$service->is_active;
        $service->save();

        return back()->with('success', "সার্ভিসটি সফলভাবে " . ($service->is_active ? 'সক্রিয় (Active)' : 'নিষ্ক্রিয় (Inactive)') . " করা হয়েছে!");
    }

    /**
     * Delete an agency service.
     */
    public function destroy($id)
    {
        $service = AgencyService::findOrFail($id);
        $title = $service->title;
        $service->delete();

        return redirect()->route('admin.agency-services.index')
            ->with('success', "\"{$title}\" সার্ভিসটি মুছে ফেলা হয়েছে।");
    }
}

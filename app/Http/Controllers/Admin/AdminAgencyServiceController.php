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

        return view('admin.services.index', compact('services', 'stats'));
    }

    /**
     * Store a newly created agency service / gig.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:191',
            'english_title' => 'nullable|string|max:191',
            'gig_title' => 'nullable|string|max:255',
            'category' => 'required|string|in:branding,uiux,web,marketing,video,audio,content,custom',
            'badge_text' => 'nullable|string|max:100',
            'badge_color' => 'required|string|in:pink,purple,blue,rose,amber,emerald,indigo',
            'seller_level' => 'nullable|string|max:100',
            'icon_key' => 'required|string|in:logo,design,web,marketing,video,audio,content,custom',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
            'image_url' => 'nullable|string|max:500',
            'tagline' => 'required|string|max:500',
            'features_text' => 'nullable|string',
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
            'image.image' => 'আপলোড করা ফাইলটি একটি বৈধ ছবি হতে হবে।',
            'image.max' => 'ছবির সাইজ সর্বোচ্চ ৫ মেগাবাইট হতে পারবে।',
        ]);

        // Handle Image Upload
        $imageUrl = $request->input('image_url');
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = 'gig_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/services');
            if (!File::isDirectory($destination)) {
                File::makeDirectory($destination, 0755, true, true);
            }
            $file->move($destination, $fileName);
            $imageUrl = '/uploads/services/' . $fileName;
        }

        // If no image provided, assign smart category default
        if (empty($imageUrl)) {
            $imageUrl = match ($request->input('category')) {
                'branding' => '/images/gigs/gig-logo-design.jpg',
                'uiux' => '/images/gigs/gig-uiux-design.jpg',
                'web' => '/images/gigs/gig-web-development.jpg',
                'marketing' => '/images/gigs/gig-digital-marketing.jpg',
                'video' => '/images/gigs/gig-video-editing.jpg',
                'audio' => '/images/gigs/gig-voice-over.jpg',
                'content' => '/images/gigs/gig-content-writing.jpg',
                default => '/images/gigs/gig-logo-design.jpg',
            };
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

        AgencyService::create([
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
            'tagline' => $request->input('tagline'),
            'features' => $features,
            'starting_price' => $request->input('starting_price', '৳ ২,৫০০+'),
            'delivery_time' => $request->input('delivery_time', '২-৩ দিন'),
            'revisions' => $request->input('revisions', 'আনলিমিটেড রিভিশন'),
            'orders_in_queue' => (int)$request->input('orders_in_queue', 3),
            'rating' => $request->input('rating', 5.0),
            'reviews_count' => $request->input('reviews_count', '২৮+ ক্লায়েন্ট রিভিউ'),
            'sort_order' => $nextOrder,
            'is_featured' => $request->has('is_featured'),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.agency-services.index')
            ->with('success', 'নতুন গিগ ও সার্ভিস সফলভাবে তৈরি হয়েছে এবং ওয়েবসাইটে লাইভ হয়েছে!');
    }

    /**
     * Update an existing agency service / gig.
     */
    public function update(Request $request, $id)
    {
        $service = AgencyService::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:191',
            'english_title' => 'nullable|string|max:191',
            'gig_title' => 'nullable|string|max:255',
            'category' => 'required|string|in:branding,uiux,web,marketing,video,audio,content,custom',
            'badge_text' => 'nullable|string|max:100',
            'badge_color' => 'required|string|in:pink,purple,blue,rose,amber,emerald,indigo',
            'seller_level' => 'nullable|string|max:100',
            'icon_key' => 'required|string|in:logo,design,web,marketing,video,audio,content,custom',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
            'image_url' => 'nullable|string|max:500',
            'tagline' => 'required|string|max:500',
            'features_text' => 'nullable|string',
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
        ]);

        // Handle Image Upload
        $imageUrl = $request->input('image_url', $service->image_url);
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = 'gig_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/services');
            if (!File::isDirectory($destination)) {
                File::makeDirectory($destination, 0755, true, true);
            }
            $file->move($destination, $fileName);
            $imageUrl = '/uploads/services/' . $fileName;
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
            'tagline' => $request->input('tagline'),
            'features' => $features,
            'starting_price' => $request->input('starting_price'),
            'delivery_time' => $request->input('delivery_time', $service->delivery_time ?? '২-৩ দিন'),
            'revisions' => $request->input('revisions', $service->revisions ?? 'আনলিমিটেড রিভিশন'),
            'orders_in_queue' => (int)$request->input('orders_in_queue', $service->orders_in_queue ?? 3),
            'rating' => $request->input('rating', $service->rating ?? 5.0),
            'reviews_count' => $request->input('reviews_count', $service->reviews_count ?? '২৮+ ক্লায়েন্ট রিভিউ'),
            'sort_order' => (int)$request->input('sort_order', $service->sort_order),
            'is_featured' => $request->has('is_featured'),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.agency-services.index')
            ->with('success', 'গিগ ও সার্ভিসের বিবরণ সফলভাবে আপডেট করা হয়েছে!');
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

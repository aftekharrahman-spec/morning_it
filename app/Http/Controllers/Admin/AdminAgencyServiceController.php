<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AgencyService;
use Illuminate\Support\Str;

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
                  ->orWhere('tagline', 'like', "%{$search}%");
            });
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
     * Store a newly created agency service.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:191',
            'english_title' => 'nullable|string|max:191',
            'badge_text' => 'nullable|string|max:100',
            'badge_color' => 'required|string|in:pink,purple,blue,rose,amber,emerald,indigo',
            'icon_key' => 'required|string|in:logo,design,web,marketing,video,audio,content,custom',
            'tagline' => 'required|string|max:500',
            'features_text' => 'nullable|string',
            'starting_price' => 'nullable|string|max:100',
            'rating' => 'nullable|numeric|min:1|max:5',
            'reviews_count' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer',
        ], [
            'title.required' => 'সার্ভিসের বাংলা নাম প্রদান করুন।',
            'tagline.required' => 'সার্ভিসের সংক্ষিপ্ত বিবরণ বা ট্যাগলাইন লিখুন।',
        ]);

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
        if (AgencyService::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::random(4);
        }

        $nextOrder = $request->filled('sort_order') 
            ? (int)$request->input('sort_order') 
            : ((AgencyService::max('sort_order') ?? 0) + 1);

        AgencyService::create([
            'title' => $request->input('title'),
            'english_title' => $request->input('english_title'),
            'slug' => $slug,
            'badge_text' => $request->input('badge_text', 'স্পেশালাইজড সার্ভিস'),
            'badge_color' => $request->input('badge_color', 'pink'),
            'icon_key' => $request->input('icon_key', 'design'),
            'tagline' => $request->input('tagline'),
            'features' => $features,
            'starting_price' => $request->input('starting_price'),
            'rating' => $request->input('rating', 5.0),
            'reviews_count' => $request->input('reviews_count', '২৮+ ক্লায়েন্ট রিভিউ'),
            'sort_order' => $nextOrder,
            'is_featured' => $request->has('is_featured'),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.agency-services.index')
            ->with('success', 'নতুন এজেন্সি সার্ভিস সফলভাবে তৈরি হয়েছে এবং ওয়েবসাইটে লাইভ হয়েছে!');
    }

    /**
     * Update an existing agency service.
     */
    public function update(Request $request, $id)
    {
        $service = AgencyService::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:191',
            'english_title' => 'nullable|string|max:191',
            'badge_text' => 'nullable|string|max:100',
            'badge_color' => 'required|string|in:pink,purple,blue,rose,amber,emerald,indigo',
            'icon_key' => 'required|string|in:logo,design,web,marketing,video,audio,content,custom',
            'tagline' => 'required|string|max:500',
            'features_text' => 'nullable|string',
            'starting_price' => 'nullable|string|max:100',
            'rating' => 'nullable|numeric|min:1|max:5',
            'reviews_count' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer',
        ]);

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

        $service->update([
            'title' => $request->input('title'),
            'english_title' => $request->input('english_title'),
            'badge_text' => $request->input('badge_text', 'স্পেশালাইজড সার্ভিস'),
            'badge_color' => $request->input('badge_color', 'pink'),
            'icon_key' => $request->input('icon_key', 'design'),
            'tagline' => $request->input('tagline'),
            'features' => $features,
            'starting_price' => $request->input('starting_price'),
            'rating' => $request->input('rating', $service->rating ?? 5.0),
            'reviews_count' => $request->input('reviews_count', $service->reviews_count ?? '২৮+ ক্লায়েন্ট রিভিউ'),
            'sort_order' => (int)$request->input('sort_order', $service->sort_order),
            'is_featured' => $request->has('is_featured'),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.agency-services.index')
            ->with('success', 'সার্ভিসের বিবরণ সফলভাবে আপডেট করা হয়েছে!');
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

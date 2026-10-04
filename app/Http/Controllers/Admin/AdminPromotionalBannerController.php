<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromotionalBanner;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class AdminPromotionalBannerController extends Controller
{
    /**
     * Display a listing of the promotional banners with management options.
     */
    public function index(Request $request)
    {
        $query = PromotionalBanner::query()->orderBy('sort_order', 'asc')->orderBy('id', 'desc');

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('subtitle', 'like', "%{$search}%")
                  ->orWhere('link_url', 'like', "%{$search}%");
            });
        }

        $banners = $query->paginate(15)->withQueryString();

        $totalBanners = PromotionalBanner::count();
        $activeBanners = PromotionalBanner::where('is_active', true)->count();
        $hiddenBanners = PromotionalBanner::where('is_active', false)->count();
        $totalClicks = PromotionalBanner::sum('clicks_count');

        $promoSectionEnabled = SiteSetting::get('promo_banner_enabled', '1') !== '0';

        return view('admin.promotional_banners.index', compact(
            'banners',
            'totalBanners',
            'activeBanners',
            'hiddenBanners',
            'totalClicks',
            'promoSectionEnabled'
        ));
    }

    /**
     * Store a newly created promotional banner in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'badge_text' => 'nullable|string|max:50',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg,gif|max:10240',
            'image_url' => 'nullable|string|max:1000',
            'mobile_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg,gif|max:10240',
            'mobile_image_url' => 'nullable|string|max:1000',
            'link_url' => 'nullable|string|max:500',
            'button_text' => 'nullable|string|max:50',
            'target' => 'nullable|string|in:_self,_blank',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $imageUrl = $request->input('image_url');

        // Handle Desktop Banner Image Upload
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $uploadDir = public_path('uploads/banners');
            if (!File::isDirectory($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true, true);
            }

            $filename = 'banner_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $imageUrl = '/uploads/banners/' . $filename;
        }

        if (empty($imageUrl)) {
            return back()->with('error', 'Please upload a banner image or provide an image URL.')->withInput();
        }

        $mobileImageUrl = $request->input('mobile_image_url');
        // Handle Optional Mobile Banner Image Upload
        if ($request->hasFile('mobile_image_file')) {
            $mFile = $request->file('mobile_image_file');
            $uploadDir = public_path('uploads/banners');
            $mFilename = 'banner_mob_' . time() . '_' . Str::random(8) . '.' . $mFile->getClientOriginalExtension();
            $mFile->move($uploadDir, $mFilename);
            $mobileImageUrl = '/uploads/banners/' . $mFilename;
        }

        $isActive = $request->has('is_active') ? (bool) $request->input('is_active') : true;

        PromotionalBanner::create([
            'title' => $request->input('title'),
            'subtitle' => $request->input('subtitle'),
            'badge_text' => $request->input('badge_text'),
            'image_url' => $imageUrl,
            'mobile_image_url' => $mobileImageUrl,
            'link_url' => $request->input('link_url', '/courses'),
            'button_text' => $request->input('button_text', 'Enroll Now'),
            'target' => $request->input('target', '_self'),
            'is_active' => $isActive,
            'sort_order' => (int) $request->input('sort_order', 0),
        ]);

        return redirect()->route('admin.promotional-banners.index')
            ->with('success', 'Promotional Banner created successfully! It is now live on the homepage.');
    }

    /**
     * Update the specified promotional banner in storage.
     */
    public function update(Request $request, $id)
    {
        $banner = PromotionalBanner::findOrFail($id);

        $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'badge_text' => 'nullable|string|max:50',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg,gif|max:10240',
            'image_url' => 'nullable|string|max:1000',
            'mobile_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg,gif|max:10240',
            'mobile_image_url' => 'nullable|string|max:1000',
            'link_url' => 'nullable|string|max:500',
            'button_text' => 'nullable|string|max:50',
            'target' => 'nullable|string|in:_self,_blank',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $imageUrl = $request->input('image_url', $banner->image_url);

        // Handle Image Replacement
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $uploadDir = public_path('uploads/banners');
            if (!File::isDirectory($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true, true);
            }

            // Remove previous local file if it exists and is custom
            if (!empty($banner->image_url) && str_starts_with($banner->image_url, '/uploads/banners/')) {
                $oldPath = public_path(ltrim($banner->image_url, '/'));
                if (File::exists($oldPath) && !str_contains($oldPath, 'morning-it-masterclass-banner')) {
                    @File::delete($oldPath);
                }
            }

            $filename = 'banner_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $imageUrl = '/uploads/banners/' . $filename;
        }

        $mobileImageUrl = $request->input('mobile_image_url', $banner->mobile_image_url);
        if ($request->hasFile('mobile_image_file')) {
            $mFile = $request->file('mobile_image_file');
            $uploadDir = public_path('uploads/banners');
            $mFilename = 'banner_mob_' . time() . '_' . Str::random(8) . '.' . $mFile->getClientOriginalExtension();
            $mFile->move($uploadDir, $mFilename);
            $mobileImageUrl = '/uploads/banners/' . $mFilename;
        }

        $isActive = $request->has('is_active') ? (bool) $request->input('is_active') : $banner->is_active;

        $banner->update([
            'title' => $request->input('title'),
            'subtitle' => $request->input('subtitle'),
            'badge_text' => $request->input('badge_text'),
            'image_url' => $imageUrl,
            'mobile_image_url' => $mobileImageUrl,
            'link_url' => $request->input('link_url'),
            'button_text' => $request->input('button_text'),
            'target' => $request->input('target', '_self'),
            'is_active' => $isActive,
            'sort_order' => (int) $request->input('sort_order', 0),
        ]);

        return redirect()->route('admin.promotional-banners.index')
            ->with('success', 'Promotional Banner updated successfully!');
    }

    /**
     * Single-click toggle Active/Inactive status for a banner.
     */
    public function toggleStatus(Request $request, $id)
    {
        $banner = PromotionalBanner::findOrFail($id);
        $banner->is_active = !$banner->is_active;
        $banner->save();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'id' => $banner->id,
                'is_active' => $banner->is_active,
                'message' => $banner->is_active ? 'Banner is now active on the homepage!' : 'Banner is now hidden.',
            ]);
        }

        return back()->with('success', $banner->is_active ? 'Banner is now active on the homepage!' : 'Banner is now hidden.');
    }

    /**
     * Toggle the entire promotional banner section visibility on/off.
     */
    public function toggleSection(Request $request)
    {
        $current = SiteSetting::get('promo_banner_enabled', '1');
        $newStatus = ($current === '0' || $current === 0) ? '1' : '0';

        if ($request->has('status')) {
            $newStatus = $request->input('status') ? '1' : '0';
        }

        SiteSetting::set('promo_banner_enabled', $newStatus, 'sections');

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'status' => $newStatus,
                'message' => $newStatus === '1' ? 'Promotional Banner section activated' : 'Promotional Banner section hidden',
            ]);
        }

        return back()->with('success', 'Promotional banner section visibility updated!');
    }

    /**
     * Remove the specified promotional banner from storage.
     */
    public function destroy($id)
    {
        $banner = PromotionalBanner::findOrFail($id);

        // Delete uploaded file if custom
        if (!empty($banner->image_url) && str_starts_with($banner->image_url, '/uploads/banners/')) {
            $filePath = public_path(ltrim($banner->image_url, '/'));
            if (File::exists($filePath) && !str_contains($filePath, 'morning-it-masterclass-banner')) {
                @File::delete($filePath);
            }
        }

        $banner->delete();

        return redirect()->route('admin.promotional-banners.index')
            ->with('success', 'Promotional banner deleted successfully.');
    }

    /**
     * Track click on banner and redirect.
     */
    public function click($id)
    {
        $banner = PromotionalBanner::find($id);

        if (!$banner) {
            return redirect()->route('courses.index');
        }

        $banner->increment('clicks_count');

        return redirect()->away($banner->resolved_link_url);
    }
}

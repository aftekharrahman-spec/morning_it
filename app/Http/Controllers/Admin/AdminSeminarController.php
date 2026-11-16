<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seminar;
use App\Models\SiteSetting;
use App\Services\CloudStorageService;
use App\Services\SecurityUploadService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AdminSeminarController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all'); // all, live, upcoming, draft, past
        $search = trim((string) $request->get('search', ''));

        $query = Seminar::query()
            ->orderByDesc('is_live')
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('start_at', 'desc');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('speaker_name', 'like', "%{$search}%")
                  ->orWhere('platform', 'like', "%{$search}%");
            });
        }

        if ($status === 'live') {
            $query->where('is_live', true);
        } elseif ($status === 'upcoming') {
            $query->where('is_active', true)->where(function ($q) {
                $q->where('is_live', true)->orWhere('start_at', '>=', now());
            });
        } elseif ($status === 'draft') {
            $query->where('is_active', false);
        } elseif ($status === 'past') {
            $query->where('is_live', false)->where(function ($q) {
                $q->where('end_at', '<', now())->orWhere(function ($sq) {
                    $sq->whereNull('end_at')->where('start_at', '<', now());
                });
            });
        }

        $seminars = $query->paginate(12)->withQueryString();

        $totalSeminarsCount = Seminar::count();
        $liveNowCount = Seminar::where('is_live', true)->count();
        $upcomingCount = Seminar::where('is_active', true)->where('start_at', '>=', now())->count();
        $activeCount = Seminar::where('is_active', true)->count();
        $draftCount = Seminar::where('is_active', false)->count();
        $totalRegisteredCount = (int) Seminar::sum('registered_count');

        $bannerPresets = [
            [
                'path' => 'images/seminar-graphic-design.jpg',
                'label' => '🎨 গ্রাফিক্স ও ব্র্যান্ডিং',
            ],
            [
                'path' => 'images/seminar-logo-design.jpg',
                'label' => '💼 লোগো ও ক্যারিয়ার',
            ],
            [
                'path' => 'images/seminar-digital-marketing.jpg',
                'label' => '📢 ডিজিটাল মার্কেটিং',
            ],
            [
                'path' => 'images/training/training-web-design-development.jpg',
                'label' => '💻 ওয়েব ও AI ডেভেলপমেন্ট',
            ],
            [
                'path' => 'images/training/training-video-editing.jpg',
                'label' => '🎬 ভিডিও এডিটিং ও মোশন',
            ],
            [
                'path' => 'images/training-uiux-design-banner.jpg',
                'label' => '📱 UI/UX ও ফিগমা',
            ],
            [
                'path' => 'images/training/training-digital-marketing-growth.jpg',
                'label' => '📈 বিজনেস গ্রোথ ও SEO',
            ],
            [
                'path' => 'images/morning-it-training-lab-banner.jpg',
                'label' => '🏫 ক্যাম্পাস টেক ল্যাব',
            ],
        ];

        $pageSettings = [
            'section_seminars_enabled' => SiteSetting::get('section_seminars_enabled', '1'),
            'seminars_hero_badge' => SiteSetting::get('seminars_hero_badge', '১০০% ফ্রি ক্যারিয়ার সেমিনার ও গাইডলাইন সেশন'),
            'seminars_hero_title' => SiteSetting::get('seminars_hero_title', 'Free Seminars & Live Masterclasses'),
            'seminars_hero_subtitle' => SiteSetting::get('seminars_hero_subtitle', 'কোনো প্রকার কোর্স ফি ছাড়া সরাসরি ইন্ডাস্ট্রি এক্সপার্ট স্পিকার ও সিনিয়র মেন্টরদের সাথে সংযুক্ত হয়ে আন্তর্জাতিক ফ্রিল্যান্সিং ক্যারিয়ারের সঠিক রোডম্যাপ ও মার্কেটপ্লেস টিপস গ্রহণ করুন।'),
            'sec_seminars_title' => SiteSetting::get('sec_seminars_title', 'Free Online & Campus Seminars'),
            'sec_seminars_desc' => SiteSetting::get('sec_seminars_desc', 'গুগল মিট এবং চাঁপাইনবাবগঞ্জ সদর ল্যাবে ফ্রি রেজিস্ট্রেশন করে অংশগ্রহণ করুন'),
        ];

        return view('admin.seminars.index', compact(
            'seminars',
            'status',
            'search',
            'totalSeminarsCount',
            'liveNowCount',
            'upcomingCount',
            'activeCount',
            'draftCount',
            'totalRegisteredCount',
            'bannerPresets',
            'pageSettings'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'speaker_name' => 'required|string|max:255',
            'speaker_title' => 'nullable|string|max:191',
            'platform' => 'required|string|max:100',
            'venue' => 'nullable|string|max:255',
            'meet_link' => 'required|url|max:500',
            'start_at' => 'required|date',
            'end_at' => 'nullable|date',
            'topic_outline' => 'nullable|string',
            'banner_badge' => 'nullable|string|max:100',
            'max_seats' => 'nullable|integer|min:1|max:50000',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'recording_url' => 'nullable|url|max:500',
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
            'thumbnail_preset' => 'nullable|string|max:255',
            'thumbnail_url' => 'nullable|string|max:500',
        ], [
            'thumbnail_file.image' => 'সেমিনার ব্যানার ফাইলটি অবশ্যই একটি ইমেজ (JPG, PNG, WEBP) হতে হবে।',
            'thumbnail_file.max' => 'ব্যানার ফাইলের সাইজ সর্বোচ্চ ৫ মেগাবাইট হতে পারে।',
        ]);

        $endAt = $request->end_at ?: Carbon::parse($request->start_at)->addHours(2);
        $thumbnailPath = $this->handleThumbnailUpload($request);

        Seminar::create([
            'title' => $request->title,
            'category' => $request->category,
            'speaker_name' => $request->speaker_name,
            'speaker_title' => $request->input('speaker_title'),
            'platform' => $request->platform,
            'venue' => $request->input('venue'),
            'meet_link' => $request->meet_link,
            'start_at' => $request->start_at,
            'end_at' => $endAt,
            'topic_outline' => $request->topic_outline ?? 'ফ্রি ক্যারিয়ার সেমিনার ও গাইডলাইন সেশন।',
            'thumbnail' => $thumbnailPath,
            'banner_badge' => $request->input('banner_badge'),
            'recording_url' => $request->recording_url,
            'is_live' => $request->boolean('is_live'),
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => (int) $request->input('sort_order', 0),
            'max_seats' => $request->filled('max_seats') ? (int) $request->input('max_seats') : 200,
            'registered_count' => (int) $request->input('registered_count', rand(18, 45)),
        ]);

        return back()->with('success', 'ফ্রি সেমিনার সফলভাবে তৈরি ও কাস্টম ব্যানারসহ পাবলিশ করা হয়েছে!');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'speaker_name' => 'required|string|max:255',
            'speaker_title' => 'nullable|string|max:191',
            'platform' => 'required|string|max:100',
            'venue' => 'nullable|string|max:255',
            'meet_link' => 'required|url|max:500',
            'start_at' => 'required|date',
            'end_at' => 'nullable|date',
            'topic_outline' => 'nullable|string',
            'banner_badge' => 'nullable|string|max:100',
            'max_seats' => 'nullable|integer|min:1|max:50000',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'recording_url' => 'nullable|url|max:500',
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
            'thumbnail_preset' => 'nullable|string|max:255',
            'thumbnail_url' => 'nullable|string|max:500',
        ]);

        $seminar = Seminar::findOrFail($id);
        $endAt = $request->end_at ?: Carbon::parse($request->start_at)->addHours(2);
        $thumbnailPath = $this->handleThumbnailUpload($request, $seminar->thumbnail);

        $seminar->update([
            'title' => $request->title,
            'category' => $request->category,
            'speaker_name' => $request->speaker_name,
            'speaker_title' => $request->input('speaker_title'),
            'platform' => $request->platform,
            'venue' => $request->input('venue'),
            'meet_link' => $request->meet_link,
            'start_at' => $request->start_at,
            'end_at' => $endAt,
            'topic_outline' => $request->topic_outline,
            'thumbnail' => $thumbnailPath,
            'banner_badge' => $request->input('banner_badge'),
            'recording_url' => $request->recording_url,
            'is_live' => $request->boolean('is_live'),
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => (int) $request->input('sort_order', $seminar->sort_order ?? 0),
            'max_seats' => $request->filled('max_seats') ? (int) $request->input('max_seats') : $seminar->max_seats,
        ]);

        return back()->with('success', '"' . $seminar->title . '" সেমিনারের তথ্য ও ব্যানার সফলভাবে আপডেট করা হয়েছে।');
    }

    /**
     * Handle seminar poster / banner image upload with multi-storage and preset support
     */
    protected function handleThumbnailUpload(Request $request, ?string $currentThumbnail = null): ?string
    {
        // 1. Direct file upload (validated through SecurityUploadService)
        if ($request->hasFile('thumbnail_file') && $request->file('thumbnail_file')->isValid()) {
            $file = $request->file('thumbnail_file');
            $inspection = SecurityUploadService::inspectUploadedFile(
                $file,
                ['jpeg', 'png', 'jpg', 'webp', 'svg']
            );
            if (!$inspection['safe']) {
                abort(422, $inspection['error']);
            }

            $ext = $inspection['extension'] ?: 'jpg';
            $fileName = 'seminar_banner_' . time() . '_' . Str::random(10) . '.' . $ext;

            $destinationPath = public_path('uploads/seminars');
            if (!file_exists($destinationPath)) {
                @mkdir($destinationPath, 0755, true);
            }

            $file->move($destinationPath, $fileName);
            $localPath = 'uploads/seminars/' . $fileName;

            if (!app()->environment('testing') && class_exists(CloudStorageService::class) && CloudStorageService::isCloudinaryConfigured() && file_exists(public_path($localPath))) {
                try {
                    $client = CloudStorageService::getClient();
                    if ($client) {
                        $res = $client->uploadApi()->upload(public_path($localPath), [
                            'folder' => 'morning_it/seminars',
                            'public_id' => pathinfo($fileName, PATHINFO_FILENAME),
                            'resource_type' => 'image',
                            'overwrite' => true,
                        ]);
                        if (!empty($res['secure_url'])) {
                            return $res['secure_url'];
                        }
                    }
                } catch (\Throwable $e) {
                    Log::warning('Cloudinary Seminar Upload fallback to local: ' . $e->getMessage());
                }
            }

            return $localPath;
        }

        // 2. Preset banner selection
        if ($request->filled('thumbnail_preset')) {
            return trim($request->thumbnail_preset);
        }

        // 3. Custom image URL
        if ($request->filled('thumbnail_url')) {
            return trim($request->thumbnail_url);
        }

        // 4. Retain current
        return $currentThumbnail;
    }

    public function updateLink(Request $request, int $id)
    {
        $request->validate([
            'meet_link' => 'required|url|max:500',
        ]);

        $seminar = Seminar::findOrFail($id);
        $seminar->update(['meet_link' => $request->meet_link]);

        return back()->with('success', '"' . $seminar->title . '" সেমিনারের লাইভ লিংক আপডেট করা হয়েছে।');
    }

    public function toggleLive(int $id)
    {
        $seminar = Seminar::findOrFail($id);
        $seminar->update(['is_live' => !$seminar->is_live]);

        $msg = $seminar->is_live ? 'সেমিনারটি এখন সরাসরি লাইভ ব্রডকাস্টিং হচ্ছে!' : 'সেমিনার লাইভ বন্ধ করা হয়েছে।';
        return back()->with('success', $msg);
    }

    public function toggleActive(int $id)
    {
        $seminar = Seminar::findOrFail($id);
        $seminar->update(['is_active' => !$seminar->is_active]);

        $msg = $seminar->is_active
            ? '"' . $seminar->title . '" পাবলিক ওয়েবসাইটে প্রকাশিত (Active) করা হয়েছে।'
            : '"' . $seminar->title . '" ড্রাফট/হাইড করা হয়েছে (ওয়েবসাইটে দেখানো হবে না)।';

        return back()->with('success', $msg);
    }

    public function toggleFeatured(int $id)
    {
        $seminar = Seminar::findOrFail($id);
        $seminar->update(['is_featured' => !$seminar->is_featured]);

        $msg = $seminar->is_featured
            ? '"' . $seminar->title . '" হোমপেজ ও ফিচার্ড লিস্টে পিন করা হয়েছে।'
            : '"' . $seminar->title . '" আনপিন করা হয়েছে।';

        return back()->with('success', $msg);
    }

    public function duplicate(int $id)
    {
        $source = Seminar::findOrFail($id);

        $clone = $source->replicate();
        $clone->title = $source->title . ' (নতুন সেশন)';
        $clone->start_at = now()->addDays(7)->setTime(20, 0);
        $clone->end_at = now()->addDays(7)->setTime(22, 0);
        $clone->is_live = false;
        $clone->is_active = true;
        $clone->registered_count = 0;
        $clone->save();

        return back()->with('success', 'সেমিনার ও ব্যানার সফলভাবে ক্লোন করা হয়েছে! সময় ও তারিখ প্রয়োজনমতো আপডেট করুন।');
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'seminars_hero_badge' => 'nullable|string|max:120',
            'seminars_hero_title' => 'required|string|max:200',
            'seminars_hero_subtitle' => 'nullable|string|max:600',
            'sec_seminars_title' => 'nullable|string|max:200',
            'sec_seminars_desc' => 'nullable|string|max:400',
        ]);

        SiteSetting::set('section_seminars_enabled', $request->boolean('section_seminars_enabled') ? '1' : '0', 'sections');
        SiteSetting::set('seminars_hero_badge', (string) $request->input('seminars_hero_badge', ''), 'seminars');
        SiteSetting::set('seminars_hero_title', (string) $request->input('seminars_hero_title', ''), 'seminars');
        SiteSetting::set('seminars_hero_subtitle', (string) $request->input('seminars_hero_subtitle', ''), 'seminars');

        if ($request->filled('sec_seminars_title')) {
            SiteSetting::set('sec_seminars_title', $request->input('sec_seminars_title'), 'home');
        }
        if ($request->filled('sec_seminars_desc')) {
            SiteSetting::set('sec_seminars_desc', $request->input('sec_seminars_desc'), 'home');
        }

        return back()->with('success', 'সেমিনার সেকশনের হেডলাইন, হোমপেজ প্রদর্শন ও সেটিংস সফলভাবে আপডেট করা হয়েছে!');
    }

    public function destroy(int $id)
    {
        $seminar = Seminar::findOrFail($id);
        $seminar->delete();

        return back()->with('success', 'সেমিনার সফলভাবে মুছে ফেলা হয়েছে।');
    }
}

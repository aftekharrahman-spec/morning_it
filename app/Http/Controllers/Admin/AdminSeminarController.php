<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Seminar;

class AdminSeminarController extends Controller
{
    public function index()
    {
        $seminars = Seminar::orderBy('start_at', 'desc')->paginate(15);
        $totalSeminarsCount = Seminar::count();
        $liveNowCount = Seminar::where('is_live', true)->count();
        $upcomingCount = Seminar::where('start_at', '>=', now())->count();

        return view('admin.seminars.index', compact(
            'seminars',
            'totalSeminarsCount',
            'liveNowCount',
            'upcomingCount'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'speaker_name' => 'required|string|max:255',
            'platform' => 'required|string|max:100',
            'meet_link' => 'required|url|max:500',
            'start_at' => 'required|date',
            'end_at' => 'nullable|date',
            'topic_outline' => 'nullable|string',
            'recording_url' => 'nullable|url|max:500',
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
            'thumbnail_preset' => 'nullable|string|max:255',
            'thumbnail_url' => 'nullable|string|max:500',
        ], [
            'thumbnail_file.image' => 'সেমিনার ব্যানার ফাইলটি অবশ্যই একটি ইমেজ (JPG, PNG, WEBP) হতে হবে।',
            'thumbnail_file.max' => 'ব্যানার ফাইলের সাইজ সর্বোচ্চ ৫ মেগাবাইট হতে পারে।',
        ]);

        $endAt = $request->end_at ?: \Carbon\Carbon::parse($request->start_at)->addHours(2);
        $thumbnailPath = $this->handleThumbnailUpload($request);

        Seminar::create([
            'title' => $request->title,
            'category' => $request->category,
            'speaker_name' => $request->speaker_name,
            'platform' => $request->platform,
            'meet_link' => $request->meet_link,
            'start_at' => $request->start_at,
            'end_at' => $endAt,
            'topic_outline' => $request->topic_outline ?? 'ফ্রি ক্যারিয়ার সেমিনার ও গাইডলাইন সেশন।',
            'thumbnail' => $thumbnailPath,
            'recording_url' => $request->recording_url,
            'is_live' => $request->boolean('is_live'),
            'registered_count' => rand(15, 45),
        ]);

        return back()->with('success', 'ফ্রি সেমিনার সফলভাবে তৈরি ও কাস্টম ব্যানারসহ পাবলিশ করা হয়েছে!');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'speaker_name' => 'required|string|max:255',
            'platform' => 'required|string|max:100',
            'meet_link' => 'required|url|max:500',
            'start_at' => 'required|date',
            'end_at' => 'nullable|date',
            'topic_outline' => 'nullable|string',
            'recording_url' => 'nullable|url|max:500',
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
            'thumbnail_preset' => 'nullable|string|max:255',
            'thumbnail_url' => 'nullable|string|max:500',
        ]);

        $seminar = Seminar::findOrFail($id);
        $endAt = $request->end_at ?: \Carbon\Carbon::parse($request->start_at)->addHours(2);
        $thumbnailPath = $this->handleThumbnailUpload($request, $seminar->thumbnail);

        $seminar->update([
            'title' => $request->title,
            'category' => $request->category,
            'speaker_name' => $request->speaker_name,
            'platform' => $request->platform,
            'meet_link' => $request->meet_link,
            'start_at' => $request->start_at,
            'end_at' => $endAt,
            'topic_outline' => $request->topic_outline,
            'thumbnail' => $thumbnailPath,
            'recording_url' => $request->recording_url,
            'is_live' => $request->boolean('is_live'),
        ]);

        return back()->with('success', '"' . $seminar->title . '" সেমিনারের তথ্য ও ব্যানার সফলভাবে আপডেট করা হয়েছে।');
    }

    /**
     * Handle seminar poster / banner image upload with multi-storage and preset support
     */
    protected function handleThumbnailUpload(Request $request, ?string $currentThumbnail = null): ?string
    {
        // 1. Direct file upload
        if ($request->hasFile('thumbnail_file') && $request->file('thumbnail_file')->isValid()) {
            $file = $request->file('thumbnail_file');
            $ext = strtolower($file->getClientOriginalExtension()) ?: 'jpg';
            $fileName = 'seminar_banner_' . time() . '_' . \Illuminate\Support\Str::random(10) . '.' . $ext;

            // Ensure public uploads directory exists
            $destinationPath = public_path('uploads/seminars');
            if (!file_exists($destinationPath)) {
                @mkdir($destinationPath, 0755, true);
            }

            $file->move($destinationPath, $fileName);
            $localPath = 'uploads/seminars/' . $fileName;

            // Also stream to Cloudinary if active for cloud CDN persistence
            if (class_exists(\App\Services\CloudStorageService::class)) {
                if (\App\Services\CloudStorageService::isCloudinaryConfigured() && file_exists(public_path($localPath))) {
                    try {
                        $client = \App\Services\CloudStorageService::getClient();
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
                        \Illuminate\Support\Facades\Log::warning('Cloudinary Seminar Upload fallback to local: ' . $e->getMessage());
                    }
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

        // 4. Retain current or fallback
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

    public function destroy(int $id)
    {
        $seminar = Seminar::findOrFail($id);
        $seminar->delete();

        return back()->with('success', 'সেমিনার সফলভাবে মুছে ফেলা হয়েছে।');
    }
}

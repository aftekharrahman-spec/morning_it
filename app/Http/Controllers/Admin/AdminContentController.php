<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SiteSetting;
use Illuminate\Support\Str;

class AdminContentController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'home');
        $settings = SiteSetting::all()->pluck('value', 'key');

        return view('admin.content.index', compact('tab', 'settings'));
    }

    public function update(Request $request)
    {
        $group = $request->input('group', 'general');
        $prevDirections = SiteSetting::get('contact_map_directions_url');

        foreach ($request->except(['_token', 'group', 'tab', 'sync_to_micro_jobs', 'sync_to_hero']) as $key => $value) {
            SiteSetting::set($key, $value ?? '', $group);
        }

        // Optional 1-click cross-section video sync between Hero Banner & Micro Jobs Program
        if ($request->boolean('sync_to_micro_jobs') && $request->filled('hero_media_video')) {
            SiteSetting::set('scholarship_media_video', $request->input('hero_media_video'), $group);
            SiteSetting::set('scholarship_media_type', $request->input('hero_media_type', 'video'), $group);
        }
        if ($request->boolean('sync_to_hero') && $request->filled('scholarship_media_video')) {
            SiteSetting::set('hero_media_video', $request->input('scholarship_media_video'), $group);
            SiteSetting::set('hero_media_type', $request->input('scholarship_media_type', 'video'), $group);
        }

        // Auto-normalize Contact Map input if raw <iframe ...> or share URL was saved from Contact CMS tab
        if ($request->has('contact_map_embed_url') || $request->has('contact_map_query')) {
            $submittedDirections = $request->input('contact_map_directions_url');
            $directionsOverride = ($submittedDirections && $submittedDirections !== $prevDirections)
                ? $submittedDirections
                : null;

            $normalizedMap = SiteSetting::normalizeCampusMapLocation([
                'raw_input' => $request->input('contact_map_embed_url'),
                'query' => $request->input('contact_map_query'),
                'latitude' => $request->input('contact_map_lat'),
                'longitude' => $request->input('contact_map_lng'),
                'zoom' => $request->input('contact_map_zoom', SiteSetting::get('contact_map_zoom', '15')),
                'map_type' => $request->input('contact_map_type', SiteSetting::get('contact_map_type', 'roadmap')),
                'directions_url' => $directionsOverride,
                'mode' => 'auto',
            ]);
            SiteSetting::set('contact_map_embed_url', $normalizedMap['embed_url'], $group);
            SiteSetting::set('contact_map_directions_url', $normalizedMap['directions_url'], $group);
            if ($normalizedMap['latitude'] && $normalizedMap['longitude']) {
                SiteSetting::set('contact_map_lat', $normalizedMap['latitude'], $group);
                SiteSetting::set('contact_map_lng', $normalizedMap['longitude'], $group);
            }
            if ($normalizedMap['query']) {
                SiteSetting::set('contact_map_query', $normalizedMap['query'], $group);
            }
        }

        $tab = $request->input('tab', 'home');

        return redirect()->route('admin.content.index', ['tab' => $tab])
            ->with('success', 'Website content updated successfully! Changes are live across the site.');
    }

    public function toggleSection(Request $request)
    {
        $key = $request->input('section_key');
        $group = $request->input('group', 'sections');

        if (!$key) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Invalid section key'], 400);
            }
            return back()->with('error', 'Invalid section key.');
        }

        $current = SiteSetting::get($key, '1');
        $newStatus = ($current === '0' || $current === 0) ? '1' : '0';

        if ($request->has('status')) {
            $newStatus = $request->input('status') ? '1' : '0';
        }

        SiteSetting::set($key, $newStatus, $group);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'key' => $key,
                'status' => $newStatus,
                'label' => $newStatus === '1' ? 'Active' : 'Hidden',
                'message' => $newStatus === '1' ? 'Section activated on public website' : 'Section hidden from public website',
            ]);
        }

        return back()->with('success', 'Section visibility updated successfully!');
    }

    public function visualSave(Request $request)
    {
        $data = $request->input('data', []);
        $group = $request->input('group', 'visual_editor');

        if (!is_array($data)) {
            return response()->json(['success' => false, 'message' => 'Invalid payload format'], 400);
        }

        $savedCount = 0;
        foreach ($data as $key => $value) {
            if (!empty($key)) {
                SiteSetting::set($key, $value, $group);
                $savedCount++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "{$savedCount} changes saved successfully to live website!",
            'saved_count' => $savedCount,
        ]);
    }

    public function uploadMedia(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpeg,png,jpg,webp,gif,svg,mp4,webm,pdf|max:51200', // 50MB max
        ], [
            'file.mimes' => 'শুধুমাত্র ইমেজ (JPG, PNG, WEBP, GIF, SVG), ভিডিও (MP4, WEBM) অথবা PDF ফাইল আপলোড করা যাবে।',
            'file.max' => 'ফাইলের সাইজ সর্বোচ্চ ৫০ মেগাবাইট হতে পারবে।',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            
            // Comprehensive inspection: block dangerous extensions & SVG script injections
            $inspection = \App\Services\SecurityUploadService::inspectUploadedFile(
                $file,
                ['jpeg', 'png', 'jpg', 'webp', 'gif', 'svg', 'mp4', 'webm', 'pdf']
            );

            if (!$inspection['safe']) {
                return response()->json([
                    'success' => false,
                    'message' => $inspection['error'],
                ], 422);
            }

            $extension = $inspection['extension'];
            $filename = 'media_' . time() . '_' . Str::random(8) . '.' . $extension;
            
            $destinationPath = public_path('uploads/cms');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $file->move($destinationPath, $filename);
            $localFullPath = public_path('uploads/cms/' . $filename);
            $url = '/uploads/cms/' . $filename;
            $fullUrl = asset('uploads/cms/' . $filename);

            // Optimize uploaded MP4/WebM with moov-first faststart (and compact web bitrate) when ffmpeg is available
            if (!app()->environment('testing') && in_array($extension, ['mp4', 'webm'], true) && file_exists($localFullPath)) {
                $this->optimizeVideoForWebFaststart($localFullPath, $extension);
            }

            // Persist uploaded CMS media (especially videos/banners) to Cloudinary CDN in production
            if (!app()->environment('testing')
                && class_exists(\App\Services\CloudStorageService::class)
                && \App\Services\CloudStorageService::isCloudinaryConfigured()
                && file_exists(public_path('uploads/cms/' . $filename))
            ) {
                try {
                    $client = \App\Services\CloudStorageService::getClient();
                    if ($client) {
                        $resourceType = in_array($extension, ['mp4', 'webm'], true) ? 'video' : ($extension === 'pdf' ? 'raw' : 'image');
                        $cloudRes = $client->uploadApi()->upload(public_path('uploads/cms/' . $filename), [
                            'folder' => 'morning_it/cms',
                            'public_id' => pathinfo($filename, PATHINFO_FILENAME),
                            'resource_type' => $resourceType,
                            'overwrite' => true,
                        ]);
                        if (!empty($cloudRes['secure_url'])) {
                            $url = $cloudRes['secure_url'];
                            $fullUrl = $cloudRes['secure_url'];
                        }
                    }
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning('CMS Cloudinary upload fallback to local: ' . $e->getMessage());
                }
            }

            return response()->json([
                'success' => true,
                'url' => $url,
                'full_url' => $fullUrl,
                'filename' => $filename,
                'message' => 'Media uploaded successfully!',
            ]);
        }

        return response()->json(['success' => false, 'message' => 'No file uploaded'], 400);
    }

    /**
     * Optimize uploaded MP4/WebM with moov-first faststart (and 720p bitrate cap when large)
     * so browsers begin video playback immediately without buffering stalls.
     */
    protected function optimizeVideoForWebFaststart(string $filePath, string $extension): void
    {
        if ($extension !== 'mp4' || !function_exists('exec') || !file_exists($filePath)) {
            return;
        }

        try {
            $whichCmd = stripos(PHP_OS, 'WIN') === 0 ? 'where ffmpeg 2>NUL' : 'command -v ffmpeg 2>/dev/null';
            $whichOut = [];
            $whichRet = 1;
            @exec($whichCmd, $whichOut, $whichRet);
            if ($whichRet !== 0 || empty($whichOut)) {
                return;
            }

            $ffmpegBin = trim($whichOut[0]);
            $tmpOut = $filePath . '.faststart.mp4';
            $sizeBytes = @filesize($filePath) ?: 0;

            // If uploaded file is large (> 6MB), downscale safely to crisp 720p streaming MP4; otherwise instant lossless moov-shift
            $cmd = $sizeBytes > 6 * 1024 * 1024
                ? sprintf(
                    '%s -y -i %s -vf %s -c:v libx264 -profile:v main -level:v 3.1 -preset fast -crf 24 -maxrate 950k -bufsize 1900k -g 60 -c:a aac -b:a 64k -movflags +faststart %s 2>&1',
                    escapeshellarg($ffmpegBin),
                    escapeshellarg($filePath),
                    escapeshellarg("scale='min(1280,iw)':-2,format=yuv420p"),
                    escapeshellarg($tmpOut)
                )
                : sprintf(
                    '%s -y -i %s -c copy -movflags +faststart %s 2>&1',
                    escapeshellarg($ffmpegBin),
                    escapeshellarg($filePath),
                    escapeshellarg($tmpOut)
                );

            $out = [];
            $ret = 1;
            @exec($cmd, $out, $ret);

            if ($ret === 0 && file_exists($tmpOut) && filesize($tmpOut) > 1024) {
                @rename($tmpOut, $filePath);
            } elseif (file_exists($tmpOut)) {
                @unlink($tmpOut);
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::info('Skipped ffmpeg video optimization: ' . $e->getMessage());
        }
    }
}

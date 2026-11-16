<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Seminar;
use App\Models\LiveClass;

class LiveClassController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'all'); // all, today, upcoming, past
        $category = $request->get('category', 'all');

        $query = Seminar::active()
            ->orderByDesc('is_live')
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByRaw('CASE WHEN start_at >= ? THEN 0 ELSE 1 END ASC', [now()])
            ->orderBy('start_at', 'asc');

        if ($category !== 'all' && $category !== 'All Categories') {
            $query->where('category', 'like', '%' . $category . '%');
        }

        if ($tab === 'today') {
            $query->whereDate('start_at', today());
        } elseif ($tab === 'upcoming') {
            $query->where(function ($q) {
                $q->where('is_live', true)
                  ->orWhere('start_at', '>=', now());
            });
        } elseif ($tab === 'past') {
            $query->where('is_live', false)
                  ->where(function ($q) {
                      $q->where('end_at', '<', now())
                        ->orWhere(function ($sq) {
                            $sq->whereNull('end_at')->where('start_at', '<', now());
                        });
                  });
        }

        $classes = $query->get();

        // Fallback to LiveClass only if no seminars created yet
        if ($classes->isEmpty() && Seminar::count() === 0) {
            $classes = LiveClass::orderBy('start_at', 'asc')->get();
        }

        $activeLiveNow = Seminar::active()
            ->where(function ($q) {
                $q->where('is_live', true)
                  ->orWhere(function ($sq) {
                      $sq->where('start_at', '<=', now())
                         ->where('end_at', '>=', now());
                  });
            })
            ->orderByDesc('is_live')
            ->orderByDesc('is_featured')
            ->first();

        if (!$activeLiveNow && Seminar::count() === 0) {
            $activeLiveNow = LiveClass::where('is_live', true)->first();
        }

        $dynamicCategories = Seminar::active()
            ->whereNotNull('category')
            ->pluck('category')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $presetCategories = [
            'ওয়েব ডেভেলপমেন্ট ও AI',
            'গ্রাফিক্স ও UI/UX ডিজাইন',
            'ডিজিটাল মার্কেটিং ও SEO',
            'ফ্রিল্যান্সিং ক্যারিয়ার',
            'লোগো ডিজাইন ও ব্র্যান্ডিং',
            'ভিডিও এডিটিং ও মোশন',
        ];

        $categories = array_values(array_unique(array_merge(['All Categories'], $dynamicCategories, $presetCategories)));

        $tabCounts = [
            'all' => Seminar::active()->count(),
            'today' => Seminar::active()->whereDate('start_at', today())->count(),
            'upcoming' => Seminar::active()->where(fn($q) => $q->where('is_live', true)->orWhere('start_at', '>=', now()))->count(),
            'past' => Seminar::active()->where('is_live', false)->where(fn($q) => $q->where('end_at', '<', now())->orWhere(fn($sq) => $sq->whereNull('end_at')->where('start_at', '<', now())))->count(),
        ];

        return view('pages.live_classes.index', compact('classes', 'activeLiveNow', 'tab', 'category', 'categories', 'tabCounts'));
    }

    public function join(int $id)
    {
        $seminar = Seminar::find($id) ?? LiveClass::find($id);

        if (!$seminar) {
            return redirect()->route('seminars.index')->with('error', 'সেমিনার পাওয়া যায়নি।');
        }

        // Increment registered / click count
        if ($seminar instanceof Seminar) {
            $seminar->increment('registered_count');
        }

        // Allow instant 100% free access for all visitors & students to Google Meet / Zoom
        if (!empty($seminar->meet_link)) {
            return redirect()->away($seminar->meet_link);
        }

        if (!empty($seminar->recording_url)) {
            return redirect()->away($seminar->recording_url);
        }

        return redirect()->route('seminars.index')->with('info', 'সেমিনার লিঙ্কটি প্রস্তুত করা হচ্ছে।');
    }
}

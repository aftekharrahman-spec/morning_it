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

        $query = Seminar::orderBy('start_at', 'asc');

        if ($category !== 'all') {
            $query->where('category', 'like', '%' . $category . '%');
        }

        if ($tab === 'today') {
            $query->whereDate('start_at', today());
        } elseif ($tab === 'upcoming') {
            $query->where('start_at', '>', now());
        } elseif ($tab === 'past') {
            $query->where('end_at', '<', now());
        }

        $classes = $query->get();

        // Fallback to LiveClass if no seminars created yet
        if ($classes->isEmpty() && Seminar::count() === 0) {
            $classes = LiveClass::orderBy('start_at', 'asc')->get();
        }

        $activeLiveNow = Seminar::where('is_live', true)
            ->orWhere(function ($q) {
                $q->where('start_at', '<=', now())
                  ->where('end_at', '>=', now());
            })
            ->first();

        if (!$activeLiveNow && Seminar::count() === 0) {
            $activeLiveNow = LiveClass::where('is_live', true)->first();
        }

        $categories = [
            'All Categories',
            'ফ্রিল্যান্সিং ক্যারিয়ার',
            'লোগো ডিজাইন ও ব্র্যান্ডিং',
            'গ্রাফিক্স ও UI/UX ডিজাইন',
            'ডিজিটাল মার্কেটিং ও SEO',
            'ভিডিও এডিটিং ও মোশন',
            'ভয়েস ওভার ও অডিও',
            'বেসিক ও স্পোকেন ইংলিশ'
        ];

        return view('pages.live_classes.index', compact('classes', 'activeLiveNow', 'tab', 'category', 'categories'));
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

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AffiliateLead;
use App\Models\AffiliateCommission;
use App\Models\AffiliateLinkClick;
use App\Models\Course;
use App\Models\SiteSetting;
use App\Services\AffiliateService;

class AdminAffiliateController extends Controller
{
    /**
     * Display Affiliate Management Center with Course Commission & Live Link Telemetry
     */
    public function index(Request $request)
    {
        $query = AffiliateLead::with('user');

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('client_name', 'like', "%{$s}%")
                  ->orWhere('client_phone', 'like', "%{$s}%")
                  ->orWhere('project_title', 'like', "%{$s}%")
                  ->orWhereHas('user', function ($uq) use ($s) {
                      $uq->where('name', 'like', "%{$s}%")
                         ->orWhere('email', 'like', "%{$s}%");
                  });
            });
        }

        $leads = $query->latest()->paginate(15)->withQueryString();

        $recentCommissions = AffiliateCommission::with(['affiliate', 'referredUser', 'lead', 'enrollment.course'])
            ->latest()
            ->take(15)
            ->get();

        $stats = [
            'total_leads' => AffiliateLead::count(),
            'pending_leads' => AffiliateLead::where('status', 'pending')->count(),
            'in_progress_leads' => AffiliateLead::where('status', 'in_progress')->count(),
            'completed_deals' => AffiliateLead::where('status', 'completed_paid')->count(),
            'total_paid_commissions' => (float) AffiliateCommission::where('status', 'approved')->sum('commission_amount'),
            'total_deal_volume' => (float) AffiliateLead::where('status', 'completed_paid')->sum('deal_amount'),
        ];

        // All approved courses for commission rate configuration
        $courses = Course::where('status', 'approved')->orderBy('id')->get();

        // Referral Link Telemetry & Clicks Query
        $clicksQuery = AffiliateLinkClick::with(['affiliate', 'convertedUser', 'enrollment.course']);

        if ($request->filled('click_status') && $request->click_status !== 'all') {
            if ($request->click_status === 'converted') {
                $clicksQuery->where('is_converted', true);
            } elseif ($request->click_status === 'active') {
                $clicksQuery->where('is_converted', false)
                    ->where(function ($q) {
                        $q->whereNull('expires_at')
                          ->orWhere('expires_at', '>', now());
                    });
            } elseif ($request->click_status === 'expired') {
                $clicksQuery->where('is_converted', false)
                    ->whereNotNull('expires_at')
                    ->where('expires_at', '<=', now());
            }
        }

        if ($request->filled('click_search')) {
            $cs = $request->click_search;
            $clicksQuery->where(function ($q) use ($cs) {
                $q->where('affiliate_code', 'like', "%{$cs}%")
                  ->orWhere('ip_address', 'like', "%{$cs}%")
                  ->orWhere('target_url', 'like', "%{$cs}%")
                  ->orWhere('device_type', 'like', "%{$cs}%")
                  ->orWhereHas('affiliate', function ($uq) use ($cs) {
                      $uq->where('name', 'like', "%{$cs}%")
                         ->orWhere('email', 'like', "%{$cs}%");
                  });
            });
        }

        $linkClicks = $clicksQuery->latest('clicked_at')->paginate(15, ['*'], 'clicks_page')->withQueryString();

        $clickStats = [
            'total_clicks' => AffiliateLinkClick::count(),
            'active_tracking' => AffiliateLinkClick::where('is_converted', false)
                ->where(function ($q) {
                    $q->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
                })->count(),
            'converted_enrollments' => AffiliateLinkClick::where('is_converted', true)->count(),
            'expired_clicks' => AffiliateLinkClick::where('is_converted', false)
                ->whereNotNull('expires_at')
                ->where('expires_at', '<=', now())->count(),
            'total_telemetry_commission' => (float) AffiliateLinkClick::where('is_converted', true)->sum('commission_amount'),
        ];

        $currentCommissionPercent = SiteSetting::get('affiliate_course_commission_percent', '10.00');

        return view('admin.affiliates.index', compact(
            'leads',
            'recentCommissions',
            'stats',
            'courses',
            'linkClicks',
            'clickStats',
            'currentCommissionPercent'
        ));
    }

    /**
     * Update Lead Status, Deal Value and Credit Commission to Student Wallet
     */
    public function updateLead(Request $request, int $id)
    {
        $lead = AffiliateLead::with('user')->findOrFail($id);

        $action = $request->input('action', 'update');

        if ($action === 'approve_and_pay') {
            $request->validate([
                'deal_amount' => 'required|numeric|min:1',
                'commission_amount' => 'required|numeric|min:1',
                'admin_notes' => 'nullable|string|max:500',
            ], [
                'deal_amount.required' => 'চূড়ান্ত ডিলের টাকার অঙ্ক (Deal Amount) লিখুন।',
                'commission_amount.required' => 'ছাত্রের প্রাপ্য কমিশন (Commission Amount) লিখুন।',
            ]);

            $dealAmount = (float) $request->deal_amount;
            $commissionAmount = (float) $request->commission_amount;
            $notes = $request->admin_notes ?: 'অ্যাডমিন কর্তৃক ডিল সফলভাবে অনুমোদিত ও ওয়ালেটে পে করা হয়েছে।';

            // Credit directly to student wallet and record commission
            AffiliateService::creditClientLeadCommission($lead, $dealAmount, $commissionAmount, $notes);

            return back()->with('success', "✅ প্রজেক্ট ডিলটি সম্পন্ন হয়েছে এবং ৳ " . number_format($commissionAmount, 2) . " সরাসরি শিক্ষার্থী '{$lead->user->name}'-এর ওয়ালেটে ট্রান্সফার করা হয়েছে!");
        }

        if ($action === 'set_in_progress') {
            $lead->update([
                'status' => 'in_progress',
                'admin_notes' => $request->admin_notes ?: 'ক্লায়েন্টের সাথে প্রজেক্ট নিয়ে আলোচনা চলছে।',
            ]);
            return back()->with('info', "প্রজেক্টের স্ট্যাটাস 'চলমান (In Progress)' করা হয়েছে।");
        }

        if ($action === 'reject') {
            $lead->update([
                'status' => 'rejected',
                'admin_notes' => $request->admin_notes ?: 'ক্লায়েন্ট ডিল চূড়ান্ত হয়নি বা বাতিল করা হয়েছে।',
            ]);
            return back()->with('info', "প্রজেক্ট লিডটি বাতিল (Rejected) করা হয়েছে।");
        }

        // Generic update
        $lead->update([
            'deal_amount' => $request->filled('deal_amount') ? (float)$request->deal_amount : $lead->deal_amount,
            'admin_notes' => $request->admin_notes ?: $lead->admin_notes,
        ]);

        return back()->with('success', 'লিডের তথ্য সফলভাবে আপডেট করা হয়েছে।');
    }

    /**
     * Update Global Affiliate Settings
     */
    public function updateSettings(Request $request)
    {
        $request->validate([
            'affiliate_course_commission_percent' => 'required|numeric|min:1|max:100',
        ]);

        SiteSetting::set('affiliate_course_commission_percent', number_format((float)$request->affiliate_course_commission_percent, 2, '.', ''));

        return back()->with('success', '✨ কোর্স রেফারেল কমিশন রেট সফলভাবে আপডেট করা হয়েছে!');
    }

    /**
     * Update Course-Specific Affiliate Commission Configuration
     */
    public function updateCourseCommission(Request $request, int $id)
    {
        $course = Course::findOrFail($id);

        $request->validate([
            'affiliate_commission_type' => 'required|in:default,percent,fixed',
            'affiliate_commission_rate' => 'nullable|numeric|min:0',
        ], [
            'affiliate_commission_type.required' => 'কমিশনের ধরন নির্ধারণ করুন।',
            'affiliate_commission_type.in' => 'কমিশনের ধরন সঠিক নয়।',
            'affiliate_commission_rate.numeric' => 'কমিশনের হার/অঙ্ক একটি সঠিক সংখ্যা হতে হবে।',
        ]);

        $type = $request->affiliate_commission_type;
        $rate = $type === 'default' ? null : ($request->filled('affiliate_commission_rate') ? (float)$request->affiliate_commission_rate : null);

        // If percent or fixed selected, ensure rate is specified
        if ($type !== 'default' && ($rate === null || $rate < 0)) {
            return back()->withErrors(['affiliate_commission_rate' => 'কাস্টম শতাংশ বা নির্দিষ্ট টাকার অঙ্ক উল্লেখ করুন।']);
        }

        $course->update([
            'affiliate_commission_type' => $type,
            'affiliate_commission_rate' => $rate,
        ]);

        $typeLabel = $type === 'percent' ? "{$rate}% কমিশন" : ($type === 'fixed' ? "৳" . number_format($rate, 2) . " ফিক্সড কমিশন" : "গ্লোবাল ডিফল্ট");

        return back()->with('success', "🎯 '{$course->title}' কোর্সের অ্যাফিলিয়েট কমিশন '{$typeLabel}' হিসেবে সফলভাবে সংরক্ষণ করা হয়েছে!");
    }
}

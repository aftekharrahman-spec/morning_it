<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AffiliateLead;
use App\Models\AffiliateCommission;
use App\Models\Enrollment;
use App\Models\SiteSetting;

use App\Models\AffiliateLinkClick;
use App\Models\Course;

class StudentAffiliateController extends Controller
{
    /**
     * Display Student Affiliate & Client Leads Hub
     */
    public function index()
    {
        $user = auth()->user();
        $affiliateCode = $user->getOrCreateAffiliateCode();
        $affiliateLink = $user->affiliate_link;
        $courseAffiliateLink = $user->course_affiliate_link;
        $wallet = $user->getOrCreateWallet();

        // Suggested Services for Client Lead Submission
        $services = [
            'লোগো ও ব্র্যান্ড আইডেন্টিটি ডিজাইন',
            'প্রফেশনাল ওয়েবসাইট ডেভেলপমেন্ট',
            'মেটা ও গুগল অ্যাডস ক্যাম্পেইন (ডিজিটাল মার্কেটিং)',
            'কমার্শিয়াল ভিডিও এডিটিং ও রিলস প্রোডাকশন',
            'সোশ্যাল মিডিয়া গ্রাফিক্স ও ব্যানার ডিজাইন',
            'কমার্শিয়াল ভয়েস ওভার ও অডিও প্রোডাকশন',
            'লোকাল এসইও ও গুগল ম্যাপস র‍্যাংকিং',
            'অন্যান্য কাস্টম আইটি প্রজেক্ট',
        ];

        // Stats
        $referredUserIds = User::where('referred_by', $user->id)->pluck('id');
        $totalReferralsCount = $referredUserIds->count();
        $totalEnrolledCount = Enrollment::whereIn('user_id', $referredUserIds)
            ->where('status', 'approved')
            ->count();

        $leads = $user->affiliateLeads()->paginate(10, ['*'], 'leads_page');
        $commissions = $user->affiliateCommissions()->with(['referredUser', 'lead'])->take(20)->get();

        // Telemetry & Clicks
        $totalClicks = AffiliateLinkClick::where('affiliate_id', $user->id)->count();
        $activeClicks = AffiliateLinkClick::where('affiliate_id', $user->id)
            ->where('is_converted', false)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            })->count();
        $convertedClicks = AffiliateLinkClick::where('affiliate_id', $user->id)
            ->where('is_converted', true)
            ->count();

        $recentClicks = AffiliateLinkClick::where('affiliate_id', $user->id)
            ->latest('clicked_at')
            ->take(8)
            ->get();

        // Available Courses & Commission Matrix (Approved Only)
        $courses = Course::where('status', 'approved')->orderBy('id')->get();

        $stats = [
            'total_referrals' => $totalReferralsCount,
            'total_enrolled' => $totalEnrolledCount,
            'total_leads' => $user->affiliateLeads()->count(),
            'closed_leads' => $user->affiliateLeads()->where('status', 'completed_paid')->count(),
            'total_earned' => (float) $user->affiliateCommissions()->where('status', 'approved')->sum('commission_amount'),
            'wallet_balance' => (float) $wallet->balance,
            'default_commission_rate' => SiteSetting::get('affiliate_course_commission_percent', '10.00'),
            'total_clicks' => $totalClicks,
            'active_clicks' => $activeClicks,
            'converted_clicks' => $convertedClicks,
            'click_conversion_rate' => $totalClicks > 0 ? round(($convertedClicks / $totalClicks) * 100, 1) : 0,
        ];

        return view('student.affiliate.index', compact(
            'user',
            'affiliateCode',
            'affiliateLink',
            'courseAffiliateLink',
            'services',
            'leads',
            'commissions',
            'courses',
            'recentClicks',
            'stats'
        ));
    }

    /**
     * Submit an external client project/work lead
     */
    public function submitLead(Request $request)
    {
        $request->validate([
            'client_name' => 'required|string|max:100',
            'client_phone' => 'required|string|max:30',
            'client_email' => 'nullable|email|max:100',
            'service_type' => 'required|string|max:150',
            'project_title' => 'required|string|max:200',
            'project_description' => 'required|string|max:2500',
            'estimated_budget' => 'nullable|numeric|min:0',
        ], [
            'client_name.required' => 'ক্লায়েন্টের নাম লিখুন।',
            'client_phone.required' => 'ক্লায়েন্টের মোবাইল বা হোয়াটসঅ্যাপ নাম্বার প্রদান করুন।',
            'service_type.required' => 'সার্ভিসের ধরন নির্বাচন করুন।',
            'project_title.required' => 'প্রজেক্ট বা কাজের শিরোনাম লিখুন।',
            'project_description.required' => 'কাজের বিস্তারিত বিবরণ লিখুন।',
        ]);

        AffiliateLead::create([
            'user_id' => auth()->id(),
            'client_name' => trim($request->client_name),
            'client_phone' => trim($request->client_phone),
            'client_email' => $request->client_email ? trim($request->client_email) : null,
            'service_type' => $request->service_type,
            'project_title' => trim($request->project_title),
            'project_description' => trim($request->project_description),
            'estimated_budget' => $request->filled('estimated_budget') ? (float)$request->estimated_budget : 0.00,
            'deal_amount' => null,
            'commission_rate' => 10.00,
            'commission_amount' => 0.00,
            'status' => 'pending',
            'admin_notes' => null,
        ]);

        return redirect()->route('student.affiliate.index')
            ->with('success', '🎉 আপনার ক্লায়েন্ট প্রজেক্ট লিডটি সফলভাবে জমা হয়েছে! মর্নিং-আইটি এজেন্সি টিম ক্লায়েন্টের সাথে যোগাযোগ করে ডিল কনফার্ম হওয়ার পর আপনার ওয়ালেটে কমিশন ট্রান্সফার করা হবে।');
    }
}

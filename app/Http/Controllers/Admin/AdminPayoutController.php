<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PayoutRequest;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Models\AffiliateCommission;
use App\Models\JobSubmission;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\DB;

class AdminPayoutController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'pending');
        $search = $request->get('search');

        $query = PayoutRequest::with(['user.wallet'])->latest();

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('account_number', 'like', "%{$search}%")
                  ->orWhere('trx_id', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        $payouts = $query->paginate(20)->withQueryString();

        // Calculate student earnings breakdown with high-performance batch queries (O(1) in-memory mapping)
        $userIds = $payouts->getCollection()->pluck('user_id')->filter()->unique()->values();

        $courseEarnings = [];
        $leadEarnings = [];
        $microjobEarnings = [];

        if ($userIds->isNotEmpty()) {
            try {
                $courseEarnings = AffiliateCommission::whereIn('affiliate_id', $userIds)
                    ->where('source_type', 'course_admission')
                    ->where('status', 'approved')
                    ->select('affiliate_id', DB::raw('SUM(commission_amount) as total'))
                    ->groupBy('affiliate_id')
                    ->pluck('total', 'affiliate_id')
                    ->all();
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning("Payout courseEarnings query fallback: " . $e->getMessage());
            }

            try {
                $leadEarnings = AffiliateCommission::whereIn('affiliate_id', $userIds)
                    ->where('source_type', 'client_project')
                    ->where('status', 'approved')
                    ->select('affiliate_id', DB::raw('SUM(commission_amount) as total'))
                    ->groupBy('affiliate_id')
                    ->pluck('total', 'affiliate_id')
                    ->all();
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning("Payout leadEarnings query fallback: " . $e->getMessage());
            }

            try {
                $microjobEarnings = JobSubmission::whereIn('job_submissions.user_id', $userIds)
                    ->where('job_submissions.status', 'approved')
                    ->join('micro_jobs', 'job_submissions.job_id', '=', 'micro_jobs.id')
                    ->select('job_submissions.user_id', DB::raw('SUM(micro_jobs.reward_amount) as total'))
                    ->groupBy('job_submissions.user_id')
                    ->pluck('total', 'user_id')
                    ->all();
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning("Payout microjobEarnings query fallback: " . $e->getMessage());
            }
        }

        $payouts->getCollection()->transform(function ($payout) use ($courseEarnings, $leadEarnings, $microjobEarnings) {
            $uid = $payout->user_id;
            $payout->referral_course_earnings = (float)($courseEarnings[$uid] ?? 0);
            $payout->referral_lead_earnings = (float)($leadEarnings[$uid] ?? 0);
            $payout->microjob_earnings = (float)($microjobEarnings[$uid] ?? 0);
            return $payout;
        });

        $counts = [
            'total' => PayoutRequest::count(),
            'pending' => PayoutRequest::where('status', 'pending')->count(),
            'approved' => PayoutRequest::where('status', 'approved')->count(),
            'rejected' => PayoutRequest::where('status', 'rejected')->count(),
        ];

        $totalDisbursed = (float) PayoutRequest::where('status', 'approved')->sum('amount');
        $pendingAmount = (float) PayoutRequest::where('status', 'pending')->sum('amount');
        $minPayoutAmount = (float) SiteSetting::get('minimum_payout_amount', 200.00);

        return view('admin.payouts.index', compact('payouts', 'status', 'counts', 'totalDisbursed', 'pendingAmount', 'minPayoutAmount', 'search'));
    }

    public function approve(Request $request, int $id)
    {
        $request->validate([
            'trx_id' => 'required|string|max:100',
            'admin_note' => 'nullable|string|max:500',
        ]);

        $studentId = null;
        $response = DB::transaction(function () use ($request, $id, &$studentId) {
            $payout = PayoutRequest::with('user.wallet')->lockForUpdate()->findOrFail($id);

            if ($payout->status !== 'pending') {
                return back()->with('error', 'এই উইথড্র রিকোয়েস্টটি ইতোমধ্যেই প্রসেস করা হয়েছে।');
            }

            if (!$payout->user) {
                return back()->with('error', 'ত্রুটি: সংশ্লিষ্ট শিক্ষার্থী অ্যাকাউন্ট খুঁজে পাওয়া যায়নি।');
            }

            $wallet = $payout->user->getOrCreateWallet();
            $wallet->increment('total_withdrawn', $payout->amount);

            $payout->update([
                'status' => 'approved',
                'trx_id' => $request->trx_id,
                'admin_note' => $request->admin_note ?: 'টাকা সফলভাবে প্রদান করা হয়েছে।',
                'processed_at' => now(),
            ]);
            $studentId = $payout->user_id;

            // Update matching debit ledger transaction with approval TrxID
            $tx = WalletTransaction::where('wallet_id', $wallet->id)
                ->where('reference_id', 'PAYOUT_REQ_' . $payout->id)
                ->first();

            if ($tx) {
                $tx->update([
                    'description' => "উইথড্র পরিশোধিত ✓: " . strtoupper($payout->payment_method) . " ({$payout->account_number}) - TrxID: {$request->trx_id}",
                ]);
            }

            // Trigger WhatsApp Payout Confirmation
            try {
                \App\Services\WhatsAppService::sendPayoutNotice($payout);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Payout WhatsApp Error: " . $e->getMessage());
            }

            return back()->with('success', 'উইথড্র রিকোয়েস্ট #' . $payout->id . ' (৳ ' . number_format($payout->amount, 2) . ') সফলভাবে পরিশোধ করা হয়েছে! TrxID: ' . $request->trx_id);
        });

        if ($studentId) {
            app(\App\Services\PushNotificationService::class)->notifyStudent(
                $studentId,
                'payout_updates',
                'Payout approved',
                'আপনার payout request অনুমোদিত ও পরিশোধ করা হয়েছে।',
                route('student.wallet'),
            );
        }

        return $response;
    }

    public function reject(Request $request, int $id)
    {
        $request->validate([
            'admin_note' => 'required|string|max:500',
        ]);

        $studentId = null;
        $response = DB::transaction(function () use ($request, $id, &$studentId) {
            $payout = PayoutRequest::with('user.wallet')->lockForUpdate()->findOrFail($id);

            if ($payout->status !== 'pending') {
                return back()->with('error', 'এই উইথড্র রিকোয়েস্টটি ইতোমধ্যেই প্রসেস করা হয়েছে।');
            }

            if (!$payout->user) {
                return back()->with('error', 'ত্রুটি: সংশ্লিষ্ট শিক্ষার্থী অ্যাকাউন্ট খুঁজে পাওয়া যায়নি।');
            }

            // Refund the debited amount back to user's wallet balance
            $wallet = $payout->user->getOrCreateWallet();
            $wallet->increment('balance', $payout->amount);

            // Record audited refund credit ledger entry
            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'amount' => $payout->amount,
                'type' => 'credit',
                'description' => "উইথড্র বাতিল ও ওয়ালেটে রিফান্ড: " . $request->admin_note,
                'reference_id' => 'PAYOUT_REFUND_' . $payout->id,
                'created_at' => now(),
            ]);

            $payout->update([
                'status' => 'rejected',
                'admin_note' => $request->admin_note,
                'processed_at' => now(),
            ]);
            $studentId = $payout->user_id;

            return back()->with('success', 'উইথড্র রিকোয়েস্ট #' . $payout->id . ' বাতিল করা হয়েছে এবং ৳ ' . number_format($payout->amount, 2) . ' ব্যালেন্স শিক্ষার্থীর ওয়ালেটে ফেরত দেওয়া হয়েছে।');
        });

        if ($studentId) {
            app(\App\Services\PushNotificationService::class)->notifyStudent(
                $studentId,
                'payout_updates',
                'Payout request update',
                'আপনার payout request বাতিল করা হয়েছে এবং ব্যালেন্স ফেরত দেওয়া হয়েছে।',
                route('student.wallet'),
            );
        }

        return $response;
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'minimum_payout_amount' => 'required|numeric|min:10',
            'payout_instructions' => 'nullable|string|max:1000',
        ]);

        SiteSetting::set('minimum_payout_amount', $request->minimum_payout_amount, 'payout');
        if ($request->filled('payout_instructions')) {
            SiteSetting::set('payout_instructions', $request->payout_instructions, 'payout');
        }

        return back()->with('success', 'উইথড্র সেটিংস ও সর্বনিম্ন উত্তোলন সীমা (৳ ' . number_format($request->minimum_payout_amount, 0) . ') সফলভাবে আপডেট করা হয়েছে!');
    }
}

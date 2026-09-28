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

        // Calculate student earnings breakdown for each payout to provide complete audit transparency
        $payouts->getCollection()->transform(function ($payout) {
            if ($payout->user) {
                $uid = $payout->user->id;
                $payout->referral_course_earnings = AffiliateCommission::where('affiliate_id', $uid)
                    ->where('source_type', 'course_admission')
                    ->where('status', 'approved')
                    ->sum('commission_amount');

                $payout->referral_lead_earnings = AffiliateCommission::where('affiliate_id', $uid)
                    ->where('source_type', 'client_project')
                    ->where('status', 'approved')
                    ->sum('commission_amount');

                $payout->microjob_earnings = JobSubmission::where('user_id', $uid)
                    ->where('status', 'approved')
                    ->sum('reward_amount');
            } else {
                $payout->referral_course_earnings = 0;
                $payout->referral_lead_earnings = 0;
                $payout->microjob_earnings = 0;
            }
            return $payout;
        });

        $counts = [
            'pending' => PayoutRequest::where('status', 'pending')->count(),
            'approved' => PayoutRequest::where('status', 'approved')->count(),
            'rejected' => PayoutRequest::where('status', 'rejected')->count(),
        ];

        $totalDisbursed = PayoutRequest::where('status', 'approved')->sum('amount');
        $minPayoutAmount = (float)SiteSetting::get('minimum_payout_amount', 200.00);

        return view('admin.payouts.index', compact('payouts', 'status', 'counts', 'totalDisbursed', 'minPayoutAmount', 'search'));
    }

    public function approve(Request $request, int $id)
    {
        $request->validate([
            'trx_id' => 'required|string|max:100',
            'admin_note' => 'nullable|string|max:500',
        ]);

        return DB::transaction(function () use ($request, $id) {
            $payout = PayoutRequest::with('user.wallet')->lockForUpdate()->findOrFail($id);

            if ($payout->status !== 'pending') {
                return back()->with('error', 'এই উইথড্র রিকোয়েস্টটি ইতোমধ্যেই প্রসেস করা হয়েছে।');
            }

            $wallet = $payout->user->getOrCreateWallet();
            $wallet->increment('total_withdrawn', $payout->amount);

            $payout->update([
                'status' => 'approved',
                'trx_id' => $request->trx_id,
                'admin_note' => $request->admin_note ?: 'টাকা সফলভাবে প্রদান করা হয়েছে।',
                'processed_at' => now(),
            ]);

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
    }

    public function reject(Request $request, int $id)
    {
        $request->validate([
            'admin_note' => 'required|string|max:500',
        ]);

        return DB::transaction(function () use ($request, $id) {
            $payout = PayoutRequest::with('user.wallet')->lockForUpdate()->findOrFail($id);

            if ($payout->status !== 'pending') {
                return back()->with('error', 'এই উইথড্র রিকোয়েস্টটি ইতোমধ্যেই প্রসেস করা হয়েছে।');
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

            return back()->with('success', 'উইথড্র রিকোয়েস্ট #' . $payout->id . ' বাতিল করা হয়েছে এবং ৳ ' . number_format($payout->amount, 2) . ' ব্যালেন্স শিক্ষার্থীর ওয়ালেটে ফেরত দেওয়া হয়েছে।');
        });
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

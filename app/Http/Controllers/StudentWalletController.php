<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wallet;
use App\Models\PayoutRequest;
use App\Models\JobSubmission;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\WalletTransaction;

class StudentWalletController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $wallet = $user->getOrCreateWallet();
        $transactions = $wallet->transactions()->latest()->paginate(10);
        $payoutRequests = $user->payoutRequests()->latest()->take(10)->get();

        $minPayoutBDT = (float)SiteSetting::get('minimum_payout_amount', 200.00);

        // Submissions summary
        $totalSubmissions = JobSubmission::where('user_id', $user->id)->count();
        $approvedSubmissions = JobSubmission::where('user_id', $user->id)->where('status', 'approved')->count();
        $pendingSubmissions = JobSubmission::where('user_id', $user->id)->where('status', 'pending')->count();

        return view('student.wallet', compact(
            'user',
            'wallet',
            'transactions',
            'payoutRequests',
            'minPayoutBDT',
            'totalSubmissions',
            'approvedSubmissions',
            'pendingSubmissions'
        ));
    }

    public function requestPayout(Request $request)
    {
        $user = Auth::user();

        if (!$user->is_active) {
            return back()->with('error', 'আপনার অ্যাকাউন্টটি নিষ্ক্রিয় অবস্থায় রয়েছে। দয়া করে সাপোর্টে যোগাযোগ করুন।');
        }

        $minPayoutBDT = (float)SiteSetting::get('minimum_payout_amount', 200.00);

        $request->validate([
            'amount' => 'required|numeric|min:' . $minPayoutBDT,
            'payment_method' => 'required|in:bkash,nagad,rocket,bank',
            'account_number' => 'required|string|max:50',
            'account_type' => 'required|in:personal,agent',
        ]);

        return DB::transaction(function () use ($user, $request) {
            // Lock the wallet row to prevent concurrent race conditions
            $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();

            if (!$wallet || $wallet->balance < $request->amount) {
                return back()->with('error', 'পর্যাপ্ত ব্যালেন্স নেই। আপনি ৳' . number_format($request->amount, 2) . ' উইথড্র করতে চেয়েছেন, কিন্তু আপনার বর্তমান ব্যালেন্স ৳' . number_format($wallet->balance ?? 0, 2));
            }

            // Debit the wallet balance immediately into pending payout
            $wallet->decrement('balance', $request->amount);

            $payout = PayoutRequest::create([
                'user_id' => $user->id,
                'amount' => $request->amount,
                'payment_method' => $request->payment_method,
                'account_number' => $request->account_number,
                'account_type' => $request->account_type,
                'status' => 'pending',
            ]);

            // Create audited debit ledger record in WalletTransaction
            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'amount' => $request->amount,
                'type' => 'debit',
                'description' => "উইথড্র রিকোয়েস্ট (পেন্ডিং): " . strtoupper($request->payment_method) . " ({$request->account_number} - {$request->account_type})",
                'reference_id' => 'PAYOUT_REQ_' . $payout->id,
                'created_at' => now(),
            ]);

            return back()->with('success', 'আপনার ৳' . number_format($request->amount, 2) . ' উইথড্র রিকোয়েস্ট ' . strtoupper($request->payment_method) . '-এ সফলভাবে গ্রহণ করা হয়েছে। সাধারণত ২-৪ ঘণ্টার মধ্যে অ্যাডমিন ভেরিফাই করে টাকা পাঠিয়ে দিবেন।');
        });
    }

    public function submissions()
    {
        $user = Auth::user();
        $submissions = JobSubmission::where('user_id', $user->id)
            ->with('job')
            ->latest()
            ->paginate(15);

        return view('student.submissions', compact('submissions'));
    }

    public function downloadSubmissionDeliverable(int $id)
    {
        $user = Auth::user();
        $submission = JobSubmission::where('user_id', $user->id)->findOrFail($id);

        return \App\Services\CloudStorageService::downloadDeliverable($submission);
    }
}

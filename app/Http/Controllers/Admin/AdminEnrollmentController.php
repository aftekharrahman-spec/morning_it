<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enrollment;

class AdminEnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Enrollment::with('course');

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%')
                  ->orWhere('transaction_id', 'like', '%' . $request->search . '%');
            });
        }

        $enrollments = $query->latest()->paginate(15);

        return view('admin.enrollments.index', compact('enrollments'));
    }

    public function approve(int $id)
    {
        $enrollment = Enrollment::findOrFail($id);
        $enrollment->status = 'approved';

        // Connect user account and activate if user exists
        $user = $enrollment->user ?? \App\Models\User::where('email', $enrollment->email)
            ->orWhere('phone', $enrollment->phone)
            ->first();

        if ($user) {
            $user->is_active = true;
            $user->is_approved = true;
            $user->save();
            $enrollment->user_id = $user->id;
        }

        $enrollment->save();

        // Automatically generate official invoice and dispatch email & whatsapp
        $invoice = \App\Services\InvoiceService::createFromEnrollment($enrollment, 'paid');

        // Trigger WhatsApp admission confirmation notice
        try {
            \App\Services\WhatsAppService::sendAdmissionNotice($enrollment);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Admission WhatsApp Error: " . $e->getMessage());
        }

        // Process Affiliate Referral Commission if student was referred
        \App\Services\AffiliateService::processCourseEnrollmentCommission($enrollment);

        return back()->with('success', "কোর্স ভর্তি সফলভাবে অনুমোদিত হয়েছে! শিক্ষার্থীর ফুল সাইট এক্সেস আনলক করা হয়েছে এবং ইনভয়েস ({$invoice->invoice_no}) প্রস্তুত করা হয়েছে।");
    }

    public function reject(Request $request, int $id)
    {
        $enrollment = Enrollment::findOrFail($id);
        $enrollment->status = 'rejected';
        $enrollment->notes = $request->input('notes', 'Payment verification failed or was rejected by admin.');
        $enrollment->save();

        return back()->with('info', "ভর্তির আবেদনটি বাতিল (Rejected) করা হয়েছে।");
    }

    public function destroy(int $id)
    {
        $enrollment = Enrollment::findOrFail($id);
        $enrollment->delete();

        return back()->with('success', "Enrollment record deleted.");
    }
}

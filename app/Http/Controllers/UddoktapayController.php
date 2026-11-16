<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Library\UddoktaPay;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Log;

class UddoktapayController extends Controller
{
    /**
     * Initiate online payment via UddoktaPay for Course Admission
     */
    public function initiate(Request $request, string $slug = 'all-in-one-freelancing-course')
    {
        $course = Course::where('slug', $slug)->first() 
               ?? Course::where('slug', 'all-in-one-freelancing-course')->first() 
               ?? Course::firstOrFail();

        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:100',
        ]);

        $amount = (float) ($course->discount_price ?? $course->price);

        // 1. Create a Pending Enrollment Record
        $enrollment = Enrollment::create([
            'course_id' => $course->id,
            'user_id' => auth()->id(),
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'payment_method' => 'uddoktapay',
            'transaction_id' => 'INIT_' . strtoupper(uniqid()),
            'amount' => $amount,
            'status' => 'pending',
            'notes' => $request->input('notes', 'Initiated online admission via UddoktaPay Gateway.'),
        ]);

        // 2. Prepare UddoktaPay Payload
        $payload = [
            'full_name' => $request->name,
            'email' => $request->email,
            'amount' => $amount,
            'metadata' => [
                'enrollment_id' => $enrollment->id,
                'course_id' => $course->id,
                'course_title' => $course->title,
                'phone' => $request->phone,
            ],
            'redirect_url' => route('uddoktapay.success'),
            'return_type' => 'GET',
            'cancel_url' => route('uddoktapay.cancel', ['enrollment_id' => $enrollment->id]),
            'webhook_url' => route('uddoktapay.webhook'),
        ];

        try {
            $paymentUrl = UddoktaPay::init_payment($payload);
            return redirect()->away($paymentUrl);
        } catch (Exception $e) {
            Log::error("UddoktaPay Init Error: " . $e->getMessage());
            return redirect()->route('courses.show', $course->slug)
                ->with('error', 'পেমেন্ট গেটওয়েতে সংযোগ করতে সমস্যা হচ্ছে: ' . $e->getMessage() . '। অনুগ্রহ করে অফলাইন বিকাশ/নগদে চেষ্টা করুন অথবা এডমিনের সাথে যোগাযোগ করুন।');
        }
    }

    /**
     * Handle UddoktaPay Success Return
     */
    public function success(Request $request)
    {
        $invoiceId = $request->get('invoice_id');

        if (empty($invoiceId)) {
            return redirect()->route('home')->with('error', 'অবৈধ পেমেন্ট রিকোয়েস্ট (Invalid Invoice ID)।');
        }

        try {
            $data = UddoktaPay::verify_payment($invoiceId);

            if (isset($data['status']) && $data['status'] === 'COMPLETED') {
                $metadata = $data['metadata'] ?? [];
                $enrollmentId = $metadata['enrollment_id'] ?? null;

                if ($enrollmentId) {
                    $enrollment = Enrollment::find($enrollmentId);
                } else {
                    $enrollment = Enrollment::where('email', $data['email'] ?? '')
                        ->where('status', 'pending')
                        ->latest()
                        ->first();
                }

                if ($enrollment) {
                    $wasApproved = $enrollment->status === 'approved';
                    $enrollment->update([
                        'status' => 'approved',
                        'transaction_id' => $data['transaction_id'] ?? $invoiceId,
                        'notes' => 'Paid via UddoktaPay (' . ($data['payment_method'] ?? 'Online') . '). Invoice: ' . $invoiceId,
                    ]);

                    if (!$wasApproved && $enrollment->course_id) {
                        \App\Models\Course::where('id', $enrollment->course_id)->increment('total_students');
                    }

                    // Automatically approve student account and link user if exists
                    $studentUser = null;
                    if (!empty($enrollment->user_id)) {
                        $studentUser = User::find($enrollment->user_id);
                        if ($studentUser) {
                            $studentUser->update(['is_approved' => true]);
                        }
                    } elseif (!empty($enrollment->email)) {
                        $matchedUser = User::where('email', $enrollment->email)->first();
                        if ($matchedUser) {
                            $matchedUser->update(['is_approved' => true]);
                            $enrollment->update(['user_id' => $matchedUser->id]);
                            $studentUser = $matchedUser;
                        }
                    }

                    if (!auth()->check() && $studentUser) {
                        auth()->login($studentUser);
                    }

                    // Automatically generate digital invoice and dispatch Brevo confirmation email
                    $invoice = \App\Services\InvoiceService::createFromEnrollment($enrollment, 'paid');

                    // Process Affiliate Referral Commission if student was referred
                    \App\Services\AffiliateService::processCourseEnrollmentCommission($enrollment);
                }

                return view('pages.courses.payment_success', [
                    'paymentData' => $data,
                    'enrollment' => $enrollment,
                    'invoice' => $invoice ?? null,
                    'invoiceId' => $invoice->invoice_no ?? $invoiceId
                ]);
            } else {
                return redirect()->route('courses.index')->with('error', 'পেমেন্ট সম্পন্ন হয়নি বা পেন্ডিং অবস্থায় আছে।');
            }
        } catch (Exception $e) {
            Log::error("UddoktaPay Verification Error: " . $e->getMessage());
            return redirect()->route('courses.index')->with('error', 'পেমেন্ট ভেরিফিকেশন ত্রুটি: ' . $e->getMessage());
        }
    }

    /**
     * Handle UddoktaPay Cancel Return
     */
    public function cancel(Request $request)
    {
        $enrollmentId = $request->get('enrollment_id');
        if ($enrollmentId) {
            $enrollment = Enrollment::find($enrollmentId);
            if ($enrollment && $enrollment->status === 'pending') {
                $enrollment->update(['status' => 'rejected', 'notes' => 'User cancelled payment at UddoktaPay gateway.']);
            }
        }

        return redirect()->route('courses.index')
            ->with('info', 'আপনি পেমেন্ট প্রক্রিয়া বাতিল করেছেন। যেকোনো সহযোগিতার জন্য আমাদের সাথে যোগাযোগ করুন।');
    }

    /**
     * Handle UddoktaPay IPN Webhook
     */
    public function webhook(Request $request)
    {
        $headerApiKey = $request->header('RT-UDDOKTAPAY-API-KEY');
        $configuredKey = UddoktaPay::getApiKey();

        if (empty($headerApiKey) || $headerApiKey !== $configuredKey) {
            return response()->json(['status' => false, 'message' => 'Unauthorized API Key'], 403);
        }

        $bodyContent = $request->getContent();
        $payload = json_decode($bodyContent, true);

        if (empty($payload['invoice_id'])) {
            return response()->json(['status' => false, 'message' => 'Invalid Payload'], 400);
        }

        try {
            $data = UddoktaPay::verify_payment($payload['invoice_id']);

            if (isset($data['status']) && $data['status'] === 'COMPLETED') {
                $metadata = $data['metadata'] ?? [];
                $enrollmentId = $metadata['enrollment_id'] ?? null;

                if ($enrollmentId) {
                    $enrollment = Enrollment::find($enrollmentId);
                    if ($enrollment) {
                        $wasApproved = $enrollment->status === 'approved';
                        $enrollment->update([
                            'status' => 'approved',
                            'transaction_id' => $data['transaction_id'] ?? $payload['invoice_id'],
                            'notes' => 'Webhook Approved via UddoktaPay. Method: ' . ($data['payment_method'] ?? 'Online'),
                        ]);

                        if (!$wasApproved && $enrollment->course_id) {
                            \App\Models\Course::where('id', $enrollment->course_id)->increment('total_students');
                        }

                        // Automatically approve student account and link user if exists
                        if (!empty($enrollment->user_id)) {
                            User::where('id', $enrollment->user_id)->update(['is_approved' => true]);
                        } elseif (!empty($enrollment->email)) {
                            $matchedUser = User::where('email', $enrollment->email)->first();
                            if ($matchedUser) {
                                $matchedUser->update(['is_approved' => true]);
                                $enrollment->update(['user_id' => $matchedUser->id]);
                            }
                        }

                        // Automatically generate invoice and send confirmation email
                        \App\Services\InvoiceService::createFromEnrollment($enrollment, 'paid');

                        // Process Affiliate Referral Commission if student was referred
                        \App\Services\AffiliateService::processCourseEnrollmentCommission($enrollment);
                    }
                }

                return response()->json(['status' => true, 'message' => 'Webhook Handled Successfully']);
            }

            return response()->json(['status' => false, 'message' => 'Payment not completed']);
        } catch (Exception $e) {
            Log::error("UddoktaPay Webhook Error: " . $e->getMessage());
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }
}

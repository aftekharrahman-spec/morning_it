<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Exception;

class InvoiceService
{
    /**
     * Create or retrieve invoice for an enrollment and trigger notifications
     */
    public static function createFromEnrollment(Enrollment $enrollment, string $status = 'paid'): Invoice
    {
        $existing = Invoice::where('enrollment_id', $enrollment->id)->first();
        
        $course = $enrollment->course;
        $courseTitle = $course->title ?? 'Morning-IT Course Admission';
        $amount = (float)($enrollment->amount > 0 ? $enrollment->amount : ($course->discount_price ?? ($course->price ?? 0)));

        $invoiceData = [
            'enrollment_id' => $enrollment->id,
            'user_id' => $enrollment->user_id,
            'course_id' => $enrollment->course_id,
            'customer_name' => $enrollment->name,
            'customer_email' => $enrollment->email,
            'customer_phone' => $enrollment->phone,
            'customer_whatsapp' => $enrollment->phone,
            'amount' => $amount,
            'subtotal' => (float)($course->price ?? $amount),
            'discount' => max(0, (float)(($course->price ?? $amount) - $amount)),
            'currency' => 'BDT',
            'payment_method' => $enrollment->payment_method ?? 'online',
            'transaction_id' => $enrollment->transaction_id ?? ('TRX' . strtoupper(uniqid())),
            'status' => $status,
            'payment_date' => now(),
            'description' => "Admission for {$courseTitle}",
            'items' => [
                [
                    'title' => $courseTitle,
                    'subtitle' => 'Live Classes, Computer Lab Access & Mentorship Project Training',
                    'price' => $amount,
                    'qty' => 1,
                ]
            ],
        ];

        if ($existing) {
            $existing->update($invoiceData);
            $invoice = $existing;
        } else {
            $invoiceNo = 'INV-' . date('Ymd') . '-' . str_pad($enrollment->id, 4, '0', STR_PAD_LEFT);
            $invoiceData['invoice_no'] = $invoiceNo;
            $invoice = Invoice::create($invoiceData);
        }

        // Send Email if status is paid and email is provided
        if ($status === 'paid' && !empty($invoice->customer_email)) {
            self::sendInvoiceEmail($invoice);
        }

        // Send WhatsApp if status is paid and phone is provided
        if ($status === 'paid' && (!empty($invoice->customer_phone) || !empty($invoice->customer_whatsapp))) {
            try {
                \App\Services\WhatsAppService::sendInvoiceReceipt($invoice);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Invoice WhatsApp Error: " . $e->getMessage());
            }
        }

        return $invoice;
    }

    /**
     * Send Invoice Email via Brevo SMTP
     */
    public static function sendInvoiceEmail(Invoice $invoice): bool
    {
        try {
            Mail::send('emails.invoice', ['invoice' => $invoice], function ($message) use ($invoice) {
                $fromAddress = config('mail.from.address') ?: 'support@mitlance.org';
                $fromName = config('mail.from.name') ?: 'Morning-IT';

                $message->to($invoice->customer_email, $invoice->customer_name)
                        ->from($fromAddress, $fromName)
                        ->subject("✅ Morning-IT: পেমেন্ট ইনভয়েস ও মানি রিসিট [{$invoice->invoice_no}]");
            });

            $invoice->update(['email_sent_at' => now()]);
            return true;
        } catch (Exception $e) {
            Log::error("Invoice Email Sending Error for {$invoice->invoice_no}: " . $e->getMessage());
            return false;
        }
    }
}

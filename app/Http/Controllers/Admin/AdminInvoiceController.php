<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Services\InvoiceService;

class AdminInvoiceController extends Controller
{
    /**
     * Display all invoices in Admin Center
     */
    public function index(Request $request)
    {
        $query = Invoice::with(['enrollment', 'course', 'user']);

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('invoice_no', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_email', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_phone', 'like', '%' . $request->search . '%')
                  ->orWhere('transaction_id', 'like', '%' . $request->search . '%');
            });
        }

        $invoices = rescue(fn() => $query->latest()->paginate(15), new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15));
        $totalPaidAmount = rescue(fn() => Invoice::where('status', 'paid')->sum('amount'), 0);
        $totalInvoicesCount = rescue(fn() => Invoice::count(), 0);
        $courses = rescue(fn() => \App\Models\Course::all(), collect());

        return view('admin.invoices.index', compact('invoices', 'totalPaidAmount', 'totalInvoicesCount', 'courses'));
    }

    /**
     * Store a new manually created invoice
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'nullable|email|max:255',
            'customer_phone' => 'required|string|max:30',
            'customer_whatsapp' => 'nullable|string|max:30',
            'course_id' => 'nullable|exists:courses,id',
            'item_title' => 'nullable|string|max:255',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string|max:50',
            'transaction_id' => 'nullable|string|max:100',
            'status' => 'required|in:paid,pending,cancelled',
            'send_email' => 'nullable|boolean',
            'description' => 'nullable|string|max:500',
        ]);

        $itemTitle = !empty($validated['item_title']) 
            ? $validated['item_title'] 
            : (!empty($validated['course_id']) ? (\App\Models\Course::find($validated['course_id'])?->title ?? 'All In One Freelancing Course') : 'All In One Freelancing Course');

        $invoiceCountToday = Invoice::whereDate('created_at', today())->count() + 1;
        $invoiceNo = 'INV-' . date('Ymd') . '-' . str_pad($invoiceCountToday, 4, '0', STR_PAD_LEFT);
        
        while (Invoice::where('invoice_no', $invoiceNo)->exists()) {
            $invoiceNo = 'INV-' . date('Ymd') . '-' . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);
        }

        $invoice = Invoice::create([
            'invoice_no' => $invoiceNo,
            'course_id' => $validated['course_id'] ?? null,
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'] ?? null,
            'customer_phone' => $validated['customer_phone'],
            'customer_whatsapp' => (!empty($validated['customer_whatsapp'])) ? $validated['customer_whatsapp'] : $validated['customer_phone'],
            'amount' => (float)$validated['amount'],
            'subtotal' => (float)$validated['amount'],
            'discount' => 0,
            'currency' => 'BDT',
            'payment_method' => $validated['payment_method'],
            'transaction_id' => (!empty($validated['transaction_id'])) ? $validated['transaction_id'] : ('MANUAL_' . strtoupper(uniqid())),
            'status' => $validated['status'],
            'payment_date' => $validated['status'] === 'paid' ? now() : null,
            'description' => (!empty($validated['description'])) ? $validated['description'] : "Official payment invoice for {$itemTitle}",
            'items' => [
                [
                    'title' => $itemTitle,
                    'subtitle' => 'Live Classes, Computer Lab Access & Mentorship Project Training',
                    'price' => (float)$validated['amount'],
                    'qty' => 1,
                ]
            ],
        ]);

        if (!empty($validated['send_email']) && !empty($invoice->customer_email) && $invoice->status === 'paid') {
            InvoiceService::sendInvoiceEmail($invoice);
        }

        return back()->with('success', "নতুন ইনভয়েস [{$invoice->invoice_no}] সফলভাবে তৈরি করা হয়েছে!");
    }

    /**
     * Delete an invoice
     */
    public function destroy(int $id)
    {
        $invoice = Invoice::findOrFail($id);
        $invoiceNo = $invoice->invoice_no;
        $invoice->delete();

        return back()->with('success', "ইনভয়েস [{$invoiceNo}] সফলভাবে ডিলিট করা হয়েছে।");
    }

    /**
     * Resend Invoice Email via Brevo SMTP
     */
    public function resendEmail(int $id)
    {
        $invoice = Invoice::findOrFail($id);
        $success = InvoiceService::sendInvoiceEmail($invoice);

        if ($success) {
            return back()->with('success', "ইনভয়েস ইমেইল সফলভাবে {$invoice->customer_email} ঠিকানায় পুনরায় পাঠানো হয়েছে!");
        }

        return back()->with('error', "ইমেইল পাঠাতে ব্যর্থ হয়েছে। Brevo SMTP কনফিগারেশন চেক করুন।");
    }
}

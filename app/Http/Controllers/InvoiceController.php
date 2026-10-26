<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;

class InvoiceController extends Controller
{
    /**
     * Display public/student verifiable invoice view with PII authorization
     */
    public function show(Request $request, string $invoice_no)
    {
        $invoice = Invoice::with(['enrollment', 'course', 'user'])
            ->where('invoice_no', $invoice_no)
            ->firstOrFail();

        $user = auth()->user();
        $isAuthorized = false;

        // 1. Admin or Manager has full authorization
        if ($user && ($user->isAdmin() || $user->isManager())) {
            $isAuthorized = true;
        }

        // 2. Logged-in matching student has full authorization
        if ($user && ($user->id === $invoice->user_id || $user->email === $invoice->customer_email || $user->phone === $invoice->customer_phone)) {
            $isAuthorized = true;
        }

        // 3. Cryptographically signed token match
        if ($request->filled('token') && $invoice->isValidAccessToken($request->input('token'))) {
            $isAuthorized = true;
        }

        return view('pages.invoices.show', compact('invoice', 'isAuthorized'));
    }

    /**
     * Display print-only clean invoice format
     */
    public function print(Request $request, string $invoice_no)
    {
        $invoice = Invoice::with(['enrollment', 'course', 'user'])
            ->where('invoice_no', $invoice_no)
            ->firstOrFail();

        $user = auth()->user();
        $isAuthorized = false;

        if ($user && ($user->isAdmin() || $user->isManager())) {
            $isAuthorized = true;
        }

        if ($user && ($user->id === $invoice->user_id || $user->email === $invoice->customer_email || $user->phone === $invoice->customer_phone)) {
            $isAuthorized = true;
        }

        if ($request->filled('token') && $invoice->isValidAccessToken($request->input('token'))) {
            $isAuthorized = true;
        }

        return view('pages.invoices.print', compact('invoice', 'isAuthorized'));
    }
}

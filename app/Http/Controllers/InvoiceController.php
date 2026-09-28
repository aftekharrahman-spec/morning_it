<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;

class InvoiceController extends Controller
{
    /**
     * Display public/student verifiable invoice view
     */
    public function show(string $invoice_no)
    {
        $invoice = Invoice::with(['enrollment', 'course', 'user'])
            ->where('invoice_no', $invoice_no)
            ->firstOrFail();

        return view('pages.invoices.show', compact('invoice'));
    }

    /**
     * Display print-only clean invoice format
     */
    public function print(string $invoice_no)
    {
        $invoice = Invoice::with(['enrollment', 'course', 'user'])
            ->where('invoice_no', $invoice_no)
            ->firstOrFail();

        return view('pages.invoices.print', compact('invoice'));
    }
}

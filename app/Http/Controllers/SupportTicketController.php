<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SupportTicket;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class SupportTicketController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $tickets = SupportTicket::where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('student.support', compact('user', 'tickets'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'subject' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'priority' => 'required|in:low,medium,high,urgent',
            'message' => 'required|string|max:5000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,zip,doc,docx|max:10240',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $dir = public_path('uploads/tickets');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0777, true, true);
            }

            $file = $request->file('attachment');
            $fileName = 'tkt_' . time() . '_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $fileName);
            $attachmentPath = 'uploads/tickets/' . $fileName;
        }

        // Generate Ticket Number
        $ticketNum = 'TKT-' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));

        $ticket = SupportTicket::create([
            'user_id' => $user->id,
            'ticket_number' => $ticketNum,
            'subject' => $request->subject,
            'category' => $request->category,
            'priority' => $request->priority,
            'message' => $request->message,
            'attachment' => $attachmentPath,
            'status' => 'open',
        ]);

        return back()->with('success', 'Support Ticket #' . $ticket->ticket_number . ' has been created successfully! A mentor will review and respond soon.');
    }
}

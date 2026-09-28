<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SupportTicket;

class AdminSupportTicketController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'all');

        $query = SupportTicket::with('user')->latest();

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $tickets = $query->paginate(15);
        $openCount = SupportTicket::where('status', 'open')->count();
        $inProgressCount = SupportTicket::where('status', 'in_progress')->count();
        $resolvedCount = SupportTicket::where('status', 'resolved')->count();

        return view('admin.tickets.index', compact('tickets', 'status', 'openCount', 'inProgressCount', 'resolvedCount'));
    }

    public function reply(Request $request, $id)
    {
        $ticket = SupportTicket::findOrFail($id);

        $request->validate([
            'admin_reply' => 'required|string|max:5000',
            'status' => 'required|in:open,in_progress,resolved,closed',
        ]);

        $ticket->update([
            'admin_reply' => $request->admin_reply,
            'status' => $request->status,
            'replied_at' => now(),
        ]);

        return back()->with('success', 'Reply sent and ticket #' . $ticket->ticket_number . ' status updated to ' . ucfirst($ticket->status) . '!');
    }
}

<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ServiceOrder;
use App\Models\ServiceOrderMessage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ClientDashboardController extends Controller
{
    /**
     * Display Client Dashboard with Service Orders and Summary Stats.
     */
    public function index()
    {
        $user = Auth::user();

        // Get orders belonging to user ID or matching user's phone
        $orders = ServiceOrder::where(function ($query) use ($user) {
            $query->where('user_id', $user->id);
            if (!empty($user->phone)) {
                $query->orWhere('customer_phone', $user->phone);
            }
        })
        ->withCount('unreadMessagesForClient')
        ->orderByDesc('created_at')
        ->get();

        $stats = [
            'total' => $orders->count(),
            'pending' => $orders->where('status', 'pending')->count(),
            'in_progress' => $orders->where('status', 'in_progress')->count(),
            'review' => $orders->where('status', 'review')->count(),
            'completed' => $orders->where('status', 'completed')->count(),
        ];

        return view('client.dashboard', compact('orders', 'stats', 'user'));
    }

    /**
     * Display a specific Service Order details with milestones and Direct Messaging Thread.
     */
    public function show($order_number)
    {
        $user = Auth::user();

        $order = ServiceOrder::where('order_number', $order_number)
            ->where(function ($query) use ($user) {
                // Clients can view their own orders; Admins can view any
                if (!$user->isAdmin()) {
                    $query->where('user_id', $user->id);
                    if (!empty($user->phone)) {
                        $query->orWhere('customer_phone', $user->phone);
                    }
                }
            })
            ->with(['messages.user'])
            ->firstOrFail();

        // Mark admin messages as read when viewed by client
        $order->messages()
            ->where('sender_type', 'admin')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $messages = $order->messages()->with('user')->orderBy('created_at', 'asc')->get();

        return view('client.order_show', compact('order', 'messages'));
    }

    /**
     * Send a direct message to Admin from Client dashboard.
     */
    public function sendMessage(Request $request, $order_number)
    {
        $user = Auth::user();

        $order = ServiceOrder::where('order_number', $order_number)
            ->where(function ($query) use ($user) {
                if (!$user->isAdmin()) {
                    $query->where('user_id', $user->id);
                    if (!empty($user->phone)) {
                        $query->orWhere('customer_phone', $user->phone);
                    }
                }
            })
            ->firstOrFail();

        $request->validate([
            'message' => 'required_without:attachment|nullable|string|max:5000',
            'attachment' => 'nullable|file|mimes:jpeg,png,jpg,webp,gif,svg,pdf,doc,docx,zip,rar,txt|max:20480',
        ], [
            'message.required_without' => 'অনুগ্রহ করে মেসেজ লিখুন অথবা ফাইল সংযুক্ত করুন।',
            'attachment.max' => 'ফাইল সাইজ সর্বোচ্চ ২০ মেগাবাইট হতে পারবে।',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');

            $inspection = \App\Services\SecurityUploadService::inspectUploadedFile(
                $file,
                ['jpeg', 'png', 'jpg', 'webp', 'gif', 'svg', 'pdf', 'doc', 'docx', 'zip', 'rar', 'txt']
            );

            if (!$inspection['safe']) {
                return back()->withErrors(['attachment' => $inspection['error']])->withInput();
            }

            $fileName = 'client_msg_' . time() . '_' . Str::random(5) . '.' . $inspection['extension'];
            $attachmentPath = $file->storeAs('service_orders/chat', $fileName, 'public');
        }

        ServiceOrderMessage::create([
            'service_order_id' => $order->id,
            'user_id' => $user->id,
            'sender_type' => 'client',
            'message' => (string)$request->input('message', 'সংযুক্ত ফাইল পাঠানো হয়েছে।'),
            'attachment_path' => $attachmentPath,
            'is_read' => false,
        ]);

        return redirect()->route('client.orders.show', $order->order_number)
            ->with('success', 'আপনার মেসেজটি সরাসরি অ্যাডমিন টিমের নিকট পাঠানো হয়েছে!');
    }
}

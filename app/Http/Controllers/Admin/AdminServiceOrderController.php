<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ServiceOrder;
use App\Models\ServiceOrderMessage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminServiceOrderController extends Controller
{
    /**
     * Display listing of all client service orders with search and status filters.
     */
    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = $request->query('search');

        $query = ServiceOrder::with(['user'])
            ->withCount('unreadMessagesForAdmin')
            ->orderByDesc('created_at');

        if ($status && in_array($status, ['pending', 'in_progress', 'review', 'completed', 'cancelled'])) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%")
                  ->orWhere('service_title', 'like', "%{$search}%")
                  ->orWhere('business_name', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        $counts = [
            'total' => ServiceOrder::count(),
            'all' => ServiceOrder::count(),
            'pending' => ServiceOrder::where('status', 'pending')->count(),
            'in_progress' => ServiceOrder::where('status', 'in_progress')->count(),
            'review' => ServiceOrder::where('status', 'review')->count(),
            'completed' => ServiceOrder::where('status', 'completed')->count(),
            'cancelled' => ServiceOrder::where('status', 'cancelled')->count(),
            'unread_messages' => ServiceOrderMessage::where('sender_type', 'client')->where('is_read', false)->count(),
        ];

        return view('admin.service_orders.index', compact('orders', 'counts', 'status', 'search'));
    }

    /**
     * Show detailed view of a Service Order with direct WhatsApp/Call links and Chat stream.
     */
    public function show($id)
    {
        $order = ServiceOrder::with(['user', 'messages.user'])->findOrFail($id);

        // Mark client messages as read by admin
        $order->messages()
            ->where('sender_type', 'client')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $messages = $order->messages;

        return view('admin.service_orders.show', compact('order', 'messages'));
    }

    /**
     * Update order status, price, deadline, and private admin notes.
     */
    public function update(Request $request, $id)
    {
        $order = ServiceOrder::findOrFail($id);

        $agreedPrice = $request->input('agreed_price', $request->input('final_price', $order->agreed_price));
        $deadline = $request->input('deadline', $request->input('delivery_deadline', $order->deadline));
        $request->merge([
            'agreed_price' => $agreedPrice,
            'deadline' => $deadline,
        ]);

        $request->validate([
            'status' => 'required|in:pending,in_progress,review,completed,cancelled',
            'agreed_price' => 'nullable|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'deadline' => 'nullable|date',
            'priority' => 'nullable|in:normal,medium,high,urgent',
            'admin_notes' => 'nullable|string',
        ]);

        $oldStatus = $order->status;

        $order->update([
            'status' => $request->input('status'),
            'agreed_price' => $request->input('agreed_price', $order->agreed_price),
            'paid_amount' => $request->input('paid_amount', $order->paid_amount),
            'deadline' => $request->input('deadline'),
            'priority' => $request->input('priority', 'normal'),
            'admin_notes' => $request->input('admin_notes'),
        ]);

        // If status changed, post an automated system notification message to chat thread
        if ($oldStatus !== $order->status) {
            ServiceOrderMessage::create([
                'service_order_id' => $order->id,
                'user_id' => Auth::id(),
                'sender_type' => 'admin',
                'message' => "🔔 [স্ট্যাটাস আপডেট]: আপনার অর্ডারের বর্তমান অবস্থা পরিবর্তিত হয়ে \"{$order->status_label}\"-এ আপডেট করা হয়েছে।",
                'is_read' => false,
            ]);
        }

        return redirect()->route('admin.service-orders.show', $order->id)
            ->with('success', 'সার্ভিস অর্ডারের তথ্য ও স্ট্যাটাস সফলভাবে আপডেট করা হয়েছে!');
    }

    public function updateStatus(Request $request, $id)
    {
        return $this->update($request, $id);
    }

    /**
     * Admin direct reply to Client on the order thread.
     */
    public function reply(Request $request, $id)
    {
        $order = ServiceOrder::findOrFail($id);

        $request->validate([
            'message' => 'required_without:attachment|nullable|string|max:5000',
            'attachment' => 'nullable|file|mimes:jpeg,png,jpg,webp,pdf,doc,docx,zip,rar|max:20480',
        ], [
            'message.required_without' => 'অনুগ্রহ করে মেসেজ লিখুন অথবা ডেলিভারি ফাইল সংযুক্ত করুন।',
            'attachment.max' => 'ফাইল সাইজ সর্বোচ্চ ২০ মেগাবাইট হতে পারবে।',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $fileName = 'admin_delivery_' . time() . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $attachmentPath = $file->storeAs('service_orders/delivery', $fileName, 'public');
        }

        ServiceOrderMessage::create([
            'service_order_id' => $order->id,
            'user_id' => Auth::id(),
            'sender_type' => 'admin',
            'message' => (string)$request->input('message', 'ডেলিভারি / ফাইল সংযুক্ত করা হয়েছে।'),
            'attachment_path' => $attachmentPath,
            'is_read' => false,
        ]);

        return redirect()->route('admin.service-orders.show', $order->id)
            ->with('success', 'ক্লায়েন্টের কাছে মেসেজ ও ফাইল সফলভাবে পাঠানো হয়েছে!');
    }
}

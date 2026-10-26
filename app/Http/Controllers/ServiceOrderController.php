<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceOrder;
use App\Models\ServiceOrderMessage;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ServiceOrderController extends Controller
{
    /**
     * Show the public dedicated Service Order / Inquiry Form.
     */
    public function create(Request $request)
    {
        $selectedService = $request->query('service');
        $dbServices = \App\Models\AgencyService::active()->get();
        
        $servicesList = [];
        foreach ($dbServices as $srv) {
            $servicesList[$srv->title] = $srv->english_title ?: $srv->title;
        }

        if (empty($servicesList)) {
            $servicesList = [
                '১. লোগো ও ব্র্যান্ড আইডেন্টিটি ডিজাইন' => 'Logo & Brand Identity Design',
                '২. গ্রাফিক ডিজাইন ও UI/UX ইন্টারফেস' => 'Graphic Design & UI/UX Interface',
                '৩. ওয়েবসাইট ও কাস্টম সফটওয়্যার ডেভেলপমেন্ট' => 'Web & Custom Software Development',
                '৪. ডিজিটাল মার্কেটিং ও মেটা/গুগল অ্যাডস' => 'Digital Marketing & Performance Ads',
                '৫. কমার্শিয়াল ভিডিও এডিটিং ও মোশন' => 'Commercial Video Editing & Motion Graphics',
                '৬. প্রফেশনাল ভয়েস ওভার ও অডিও প্রোডাকশন' => 'Voice Over & Audio Production',
                '৭. ক্লায়েন্ট ইংলিশ ও বিজনেস কনটেন্ট' => 'Business English & Content Solutions',
            ];
        }

        if (empty($selectedService)) {
            $selectedService = array_key_first($servicesList);
        }

        return view('pages.service_order', compact('selectedService', 'servicesList', 'dbServices'));
    }

    public function store(Request $request)
    {
        $serviceTitle = $request->input('service_title') ?: $request->input('service_name');
        $businessName = $request->input('business_name') ?: $request->input('company_name');
        $budgetRange = $request->input('budget_range') ?: $request->input('budget');

        $request->merge([
            'service_title' => $serviceTitle,
            'business_name' => $businessName,
            'budget_range' => $budgetRange,
        ]);

        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:25',
            'email' => 'nullable|email|max:100',
            'service_title' => 'required|string|max:191',
            'business_name' => 'nullable|string|max:150',
            'requirements' => 'required|string|min:10',
            'budget_range' => 'nullable|string|max:100',
            'password' => 'nullable|string|min:6',
            'attachment' => 'nullable|file|mimes:jpeg,png,jpg,webp,gif,svg,jfif,avif,pdf,doc,docx,zip,rar,txt|max:20480',
        ], [
            'name.required' => 'অনুগ্রহ করে আপনার নাম লিখুন।',
            'phone.required' => 'যোগাযোগের জন্য সঠিক ফোন নম্বর প্রদান করুন।',
            'service_title.required' => 'অনুগ্রহ করে একটি সার্ভিস নির্বাচন করুন।',
            'requirements.required' => 'প্রজেক্টের প্রয়োজনীয়তা ও বিবরণ লিখুন।',
            'requirements.min' => 'প্রজেক্টের বিবরণ কমপক্ষে ১০ অক্ষরের হতে হবে।',
            'attachment.max' => 'ফাইল সাইজ সর্বোচ্চ ২০ মেগাবাইট হতে পারবে।',
        ]);

        $cleanPhone = preg_replace('/[^0-9]/', '', (string)$request->input('phone'));

        // Handle User Account Authentication & Creation
        $accountCreated = false;
        $autoPassword = null;

        if (Auth::check()) {
            $user = Auth::user();
            // Update phone if previously empty
            if (empty($user->phone) && $request->filled('phone')) {
                $user->phone = $request->input('phone');
                $user->save();
            }
        } else {
            // Find existing user by phone or email
            $user = User::where('phone', $request->input('phone'))
                        ->orWhere('phone', $cleanPhone)
                        ->first();

            if (!$user && $request->filled('email')) {
                $user = User::where('email', $request->input('email'))->first();
            }

            if (!$user) {
                // Auto-create new Client User account
                $autoPassword = $request->filled('password') 
                    ? $request->input('password') 
                    : ('Morning@' . ($cleanPhone ? substr($cleanPhone, -4) : rand(1000, 9999)));
                
                $email = $request->filled('email') 
                    ? $request->input('email') 
                    : ('client_' . ($cleanPhone ?: time()) . '@client.morningit.org');

                $user = User::create([
                    'name' => $request->input('name'),
                    'phone' => $request->input('phone'),
                    'whatsapp' => $request->input('phone'),
                    'email' => $email,
                    'role' => 'client',
                    'password' => Hash::make($autoPassword),
                    'is_active' => true,
                    'is_approved' => true,
                ]);

                $accountCreated = true;
            }

            Auth::login($user, true);
        }

        // Generate Human-friendly Unique Order Number
        $nextId = (ServiceOrder::max('id') ?? 0) + 1;
        $orderNumber = 'SRV-' . date('ym') . '-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        // Handle Attachment File Upload
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            
            $inspection = \App\Services\SecurityUploadService::inspectUploadedFile(
                $file,
                ['jpeg', 'png', 'jpg', 'webp', 'gif', 'svg', 'jfif', 'avif', 'pdf', 'doc', 'docx', 'zip', 'rar', 'txt']
            );

            if (!$inspection['safe']) {
                return back()->withErrors(['attachment' => $inspection['error']])->withInput();
            }

            $fileName = 'order_' . time() . '_' . Str::random(6) . '.' . $inspection['extension'];
            $attachmentPath = $file->storeAs('service_orders/attachments', $fileName, 'public');
        }

        // Create the Service Order
        $order = ServiceOrder::create([
            'order_number' => $orderNumber,
            'user_id' => $user->id,
            'service_title' => $request->input('service_title'),
            'service_slug' => Str::slug($request->input('service_title')),
            'customer_name' => $request->input('name'),
            'customer_phone' => $request->input('phone'),
            'customer_email' => $request->input('email') ?: $user->email,
            'business_name' => $request->input('business_name'),
            'requirements' => $request->input('requirements'),
            'budget_range' => $request->input('budget_range'),
            'agreed_price' => 0,
            'paid_amount' => 0,
            'attachment_path' => $attachmentPath,
            'status' => 'pending',
            'priority' => 'normal',
        ]);

        // Insert initial requirement as the first message in the chat thread
        ServiceOrderMessage::create([
            'service_order_id' => $order->id,
            'user_id' => $user->id,
            'sender_type' => 'client',
            'message' => "📋 প্রজেক্ট বিবরণ ও প্রাথমিক চাহিদা:\n\n" . $order->requirements . ($order->budget_range ? "\n\n💰 আনুমানিক বাজেট: " . $order->budget_range : ""),
            'attachment_path' => $attachmentPath,
            'is_read' => false,
        ]);

        $successMsg = '🎉 অভিনন্দন! আপনার সার্ভিস অর্ডারটি সফলভাবে গৃহীত হয়েছে। নিচে আপনার অর্ডারের লাইভ স্ট্যাটাস ও ডাইরেক্ট মেসেজিং ড্যাশবোর্ড চালু হয়েছে।';
        if ($accountCreated && $autoPassword) {
            $successMsg .= " আপনার ফোন নম্বর দিয়ে অ্যাকাউন্ট তৈরি হয়েছে (পাসওয়ার্ড: {$autoPassword})।";
        }

        return redirect()->route('client.orders.show', $order->order_number)
            ->with('success', $successMsg);
    }
}

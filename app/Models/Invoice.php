<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_no',
        'enrollment_id',
        'user_id',
        'course_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_whatsapp',
        'amount',
        'subtotal',
        'discount',
        'currency',
        'payment_method',
        'transaction_id',
        'status',
        'payment_date',
        'description',
        'items',
        'email_sent_at',
    ];

    protected $casts = [
        'items' => 'array',
        'amount' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'payment_date' => 'datetime',
        'email_sent_at' => 'datetime',
    ];

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function getCleanWhatsappAttribute(): string
    {
        $num = $this->customer_whatsapp ?: $this->customer_phone;
        return preg_replace('/[^0-9]/', '', (string)$num);
    }

    public function getAccessTokenAttribute(): string
    {
        $secret = config('app.key') ?: 'morning_it_invoice_secret';
        return substr(hash_hmac('sha256', "invoice:{$this->invoice_no}:{$this->id}:{$this->customer_email}", $secret), 0, 16);
    }

    public function isValidAccessToken(?string $token): bool
    {
        if (empty($token)) {
            return false;
        }
        return hash_equals($this->access_token, (string)$token);
    }

    public function getMaskedEmailAttribute(): string
    {
        $email = $this->customer_email;
        if (empty($email) || !str_contains($email, '@')) {
            return '—';
        }
        [$local, $domain] = explode('@', $email, 2);
        $len = strlen($local);
        if ($len <= 2) {
            $maskedLocal = substr($local, 0, 1) . '*';
        } else {
            $maskedLocal = substr($local, 0, 2) . str_repeat('*', max(1, $len - 3)) . substr($local, -1);
        }
        return $maskedLocal . '@' . $domain;
    }

    public function getMaskedPhoneAttribute(): string
    {
        $phone = $this->customer_whatsapp ?: $this->customer_phone;
        if (empty($phone)) {
            return '—';
        }
        $digits = preg_replace('/[^0-9]/', '', $phone);
        $len = strlen($digits);
        if ($len <= 4) {
            return '****';
        }
        return substr($digits, 0, 3) . '*****' . substr($digits, -3);
    }

    public function getWhatsappShareUrlAttribute(): string
    {
        $clean = $this->clean_whatsapp;
        $url = route('invoices.show', ['invoice_no' => $this->invoice_no, 'token' => $this->access_token]);
        $text = urlencode("🎉 অভিনন্দন {$this->customer_name}!\nআপনার Morning-IT কোর্স ভর্তি ও পেমেন্ট সফল হয়েছে।\n\n📄 অফিসিয়াল ইনভয়েস নং: {$this->invoice_no}\n💰 পরিশোধিত ফি: ৳ " . number_format($this->amount, 0) . "\n💳 ট্রানজেকশন আইডি: {$this->transaction_id}\n\nআপনার অনলাইন মানি রিসিট ও ইনভয়েস দেখতে নিচের লিংকে ক্লিক করুন:\n{$url}\n\nধন্যবাদ,\nMorning-IT (mitlance.org)");
        
        return $clean ? "https://wa.me/{$clean}?text={$text}" : "https://wa.me/?text={$text}";
    }
}

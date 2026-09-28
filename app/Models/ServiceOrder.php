<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'service_title',
        'service_slug',
        'customer_name',
        'customer_phone',
        'customer_email',
        'business_name',
        'requirements',
        'budget_range',
        'agreed_price',
        'paid_amount',
        'deadline',
        'attachment_path',
        'status',
        'priority',
        'admin_notes',
    ];

    protected $casts = [
        'deadline' => 'date',
        'agreed_price' => 'decimal:2',
        'paid_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function messages()
    {
        return $this->hasMany(ServiceOrderMessage::class)->orderBy('created_at', 'asc');
    }

    public function unreadMessagesForAdmin()
    {
        return $this->hasMany(ServiceOrderMessage::class)->where('sender_type', 'client')->where('is_read', false);
    }

    public function unreadMessagesForClient()
    {
        return $this->hasMany(ServiceOrderMessage::class)->where('sender_type', 'admin')->where('is_read', false);
    }

    /**
     * Bengali Status Label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'অপেক্ষমাণ (Pending)',
            'in_progress' => 'কাজ চলমান (In Progress)',
            'review' => 'ক্লায়েন্ট রিভিউ (In Review)',
            'completed' => 'সম্পন্ন (Completed)',
            'cancelled' => 'বাতিল (Cancelled)',
            default => ucfirst($this->status),
        };
    }

    /**
     * Tailwind Badge Classes for status.
     */
    public function getStatusBadgeClassesAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bg-amber-100 text-amber-800 border-amber-300',
            'in_progress' => 'bg-blue-100 text-blue-800 border-blue-300',
            'review' => 'bg-purple-100 text-purple-800 border-purple-300',
            'completed' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            'cancelled' => 'bg-rose-100 text-rose-800 border-rose-300',
            default => 'bg-slate-100 text-slate-800 border-slate-300',
        };
    }

    /**
     * Percentage progress for tracking milestone bar.
     */
    public function getProgressPercentageAttribute(): int
    {
        return match ($this->status) {
            'pending' => 20,
            'in_progress' => 50,
            'review' => 80,
            'completed' => 100,
            'cancelled' => 0,
            default => 20,
        };
    }

    public function getProgressPercentage(): int
    {
        return $this->progress_percentage;
    }

    public function getStatusLabelBangla(): string
    {
        return $this->status_label;
    }

    public function getWhatsAppUrl(): string
    {
        return $this->whats_app_url;
    }

    // Dynamic Attribute Aliases for full compatibility
    public function getClientNameAttribute() { return $this->customer_name; }
    public function getClientPhoneAttribute() { return $this->customer_phone; }
    public function getClientEmailAttribute() { return $this->customer_email; }
    public function getServiceNameAttribute() { return $this->service_title; }
    public function getCompanyNameAttribute() { return $this->business_name; }
    public function getBudgetAttribute() { return $this->budget_range; }
    public function getFinalPriceAttribute() { return $this->agreed_price; }
    public function getDeliveryDeadlineAttribute() { return $this->deadline; }

    /**
     * Clean WhatsApp URL for one-click admin chat.
     */
    public function getWhatsAppUrlAttribute(): string
    {
        $phone = preg_replace('/[^0-9]/', '', (string)$this->customer_phone);
        if (str_starts_with($phone, '0')) {
            $phone = '88' . $phone;
        } elseif (!str_starts_with($phone, '880') && strlen($phone) === 10) {
            $phone = '880' . $phone;
        }

        $text = urlencode("হ্যালো {$this->customer_name}, Morning-IT এজেন্সি থেকে আপনার সার্ভিস অর্ডার ({$this->order_number}: {$this->service_title}) প্রসঙ্গে যোগাযোগ করছি।");
        return "https://wa.me/{$phone}?text={$text}";
    }

    /**
     * Check if the attachment is an image for inline preview.
     */
    public function isAttachmentImage(): bool
    {
        if (empty($this->attachment_path)) {
            return false;
        }
        $ext = strtolower(pathinfo($this->attachment_path, PATHINFO_EXTENSION));
        return in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg']);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class AffiliateLinkClick extends Model
{
    use HasFactory;

    protected $fillable = [
        'affiliate_id',
        'affiliate_code',
        'target_url',
        'ip_address',
        'device_type',
        'user_agent',
        'clicked_at',
        'expires_at',
        'is_converted',
        'converted_at',
        'converted_user_id',
        'converted_enrollment_id',
        'commission_amount',
    ];

    protected $casts = [
        'clicked_at' => 'datetime',
        'expires_at' => 'datetime',
        'converted_at' => 'datetime',
        'is_converted' => 'boolean',
        'commission_amount' => 'decimal:2',
    ];

    public function affiliate()
    {
        return $this->belongsTo(User::class, 'affiliate_id');
    }

    public function convertedUser()
    {
        return $this->belongsTo(User::class, 'converted_user_id');
    }

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class, 'converted_enrollment_id');
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->expires_at && Carbon::now()->gt($this->expires_at);
    }

    public function getTimeRemainingAttribute(): string
    {
        if (!$this->expires_at) {
            return 'অসীম মেয়াদ';
        }

        if ($this->is_expired) {
            return 'মেয়াদ শেষ (Expired)';
        }

        $days = (int) round(Carbon::now()->diffInDays($this->expires_at, false));
        if ($days <= 0) {
            $hours = (int) round(Carbon::now()->diffInHours($this->expires_at, false));
            return $hours > 0 ? "আর {$hours} ঘণ্টা বাকি" : "আজই মেয়াদ শেষ";
        }

        return "আর {$days} দিন বাকি";
    }

    public function getStatusBadgeAttribute(): array
    {
        if ($this->is_converted) {
            return [
                'bg' => 'bg-emerald-50 text-emerald-800 border-emerald-300',
                'label' => 'কোর্স এনরোল সম্পন্ন (Converted)',
                'icon' => '✓',
            ];
        }

        if ($this->converted_user_id) {
            return [
                'bg' => 'bg-blue-50 text-blue-800 border-blue-300',
                'label' => 'রেজিস্ট্রেশন সম্পন্ন (Lead)',
                'icon' => '👤',
            ];
        }

        if ($this->is_expired) {
            return [
                'bg' => 'bg-slate-100 text-slate-500 border-slate-200',
                'label' => 'মেয়াদ শেষ (Expired)',
                'icon' => '⏱️',
            ];
        }

        return [
            'bg' => 'bg-pink-50 text-pink-700 border-pink-200',
            'label' => 'সক্রিয় রেফারেল লিঙ্ক (Active)',
            'icon' => '⚡',
        ];
    }
}

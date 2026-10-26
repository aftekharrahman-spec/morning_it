<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PasswordResetOtp extends Model
{
    protected $table = 'password_reset_otps';

    protected $fillable = [
        'email',
        'otp',
        'token',
        'attempts',
        'ip_address',
        'user_agent',
        'is_verified',
        'expires_at',
        'verified_at',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'attempts' => 'integer',
        'expires_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    /**
     * Check if the OTP is expired (past the 60s window)
     */
    public function isExpired(): bool
    {
        return $this->expires_at ? $this->expires_at->isPast() : true;
    }

    /**
     * Get remaining validity seconds (0 if expired)
     */
    public function getRemainingSecondsAttribute(): int
    {
        if (!$this->expires_at || $this->isExpired()) {
            return 0;
        }
        return max(0, Carbon::now()->diffInSeconds($this->expires_at, false));
    }

    /**
     * Scope for active, unverified, unexpired OTPs
     */
    public function scopeActive($query)
    {
        return $query->where('is_verified', false)
                     ->where('expires_at', '>', Carbon::now());
    }
}

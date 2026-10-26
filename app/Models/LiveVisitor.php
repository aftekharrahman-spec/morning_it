<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LiveVisitor extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'user_id',
        'user_name',
        'user_email',
        'user_role',
        'ip_address',
        'url',
        'page_title',
        'referrer',
        'device',
        'browser',
        'platform',
        'location',
        'hits_count',
        'first_seen_at',
        'last_activity_at',
    ];

    protected $casts = [
        'first_seen_at' => 'datetime',
        'last_activity_at' => 'datetime',
        'hits_count' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if visitor is currently active (within last 5 minutes).
     */
    public function getIsActiveNowAttribute(): bool
    {
        return $this->last_activity_at && $this->last_activity_at->gt(now()->subMinutes(5));
    }

    /**
     * Check if visitor is idle (between 5 and 15 minutes ago).
     */
    public function getIsIdleAttribute(): bool
    {
        return $this->last_activity_at 
            && $this->last_activity_at->lte(now()->subMinutes(5)) 
            && $this->last_activity_at->gt(now()->subMinutes(15));
    }
}

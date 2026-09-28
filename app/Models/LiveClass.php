<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LiveClass extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'title',
        'category',
        'topic_outline',
        'instructor_name',
        'instructor_avatar',
        'meet_link',
        'platform',
        'start_at',
        'end_at',
        'is_live',
        'recording_url',
        'resource_links',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'is_live' => 'boolean',
        'resource_links' => 'array',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    /**
     * Compute current operational status: live, upcoming, starting_soon, past
     */
    public function getComputedStatusAttribute(): string
    {
        if ($this->is_live) {
            return 'live';
        }

        $now = now();
        if ($this->start_at->isPast() && $this->end_at->isFuture()) {
            return 'live';
        }

        if ($this->start_at->isFuture()) {
            // If starts within 30 minutes
            if ($now->diffInMinutes($this->start_at, false) <= 30) {
                return 'starting_soon';
            }
            return 'upcoming';
        }

        return 'past';
    }
}

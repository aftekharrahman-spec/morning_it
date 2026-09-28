<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seminar extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'speaker_name',
        'platform',
        'meet_link',
        'start_at',
        'end_at',
        'topic_outline',
        'thumbnail',
        'recording_url',
        'is_live',
        'registered_count',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'is_live' => 'boolean',
        'registered_count' => 'integer',
    ];

    /**
     * Compute current operational status: live, upcoming, starting_soon, past
     */
    public function getComputedStatusAttribute(): string
    {
        if ($this->is_live) {
            return 'live';
        }

        $now = now();
        if ($this->start_at && $this->end_at && $this->start_at->isPast() && $this->end_at->isFuture()) {
            return 'live';
        }

        if ($this->start_at && $this->start_at->isFuture()) {
            if ($now->diffInMinutes($this->start_at, false) <= 30) {
                return 'starting_soon';
            }
            return 'upcoming';
        }

        return 'past';
    }
}

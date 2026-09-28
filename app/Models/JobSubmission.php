<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'user_id',
        'proof_text',
        'proof_link',
        'proof_data',
        'screenshot_path',
        'submitted_ip',
        'status',
        'admin_feedback',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'proof_data' => 'array',
        'reviewed_at' => 'datetime',
    ];

    public function job()
    {
        return $this->belongsTo(MicroJob::class, 'job_id');
    }

    public function microJob()
    {
        return $this->belongsTo(MicroJob::class, 'job_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function getJobAttribute()
    {
        if ($this->relationLoaded('job')) {
            return $this->getRelation('job');
        }
        if ($this->relationLoaded('microJob')) {
            return $this->getRelation('microJob');
        }
        return $this->getRelationshipFromMethod('job');
    }

    public function getMicroJobAttribute()
    {
        if ($this->relationLoaded('microJob')) {
            return $this->getRelation('microJob');
        }
        if ($this->relationLoaded('job')) {
            return $this->getRelation('job');
        }
        return $this->getRelationshipFromMethod('microJob');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
            default => 'bg-amber-50 text-amber-700 border-amber-200',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'approved' => 'অনুমোদিত (Approved & Paid)',
            'rejected' => 'বাতিল (Needs Revision)',
            default => 'পর্যালোচনাধীন (Under Review)',
        };
    }
}

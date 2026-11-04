<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogReadingSession extends Model
{
    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'id',
        'job_id',
        'user_id',
        'blog_post_id',
        'status',
        'started_at',
        'last_heartbeat_at',
        'paused_at',
        'completed_at',
        'active_seconds',
        'max_scroll_percent',
        'focus_loss_count',
        'content_checksum',
        'invalid_reason',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'last_heartbeat_at' => 'datetime',
        'paused_at' => 'datetime',
        'completed_at' => 'datetime',
        'active_seconds' => 'integer',
        'max_scroll_percent' => 'integer',
        'focus_loss_count' => 'integer',
    ];

    public function job()
    {
        return $this->belongsTo(MicroJob::class, 'job_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function blogPost()
    {
        return $this->belongsTo(BlogPost::class);
    }
}

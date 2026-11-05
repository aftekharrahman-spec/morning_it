<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PushNotificationCampaign extends Model
{
    protected $fillable = [
        'title',
        'body',
        'url',
        'audience',
        'target_user_id',
        'topic',
        'status',
        'sent_count',
        'failed_count',
        'scheduled_at',
        'started_at',
        'completed_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function deliveries()
    {
        return $this->hasMany(PushDelivery::class, 'campaign_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

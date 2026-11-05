<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PushDelivery extends Model
{
    protected $fillable = [
        'campaign_id',
        'subscription_id',
        'user_id',
        'endpoint_hash',
        'status',
        'response_code',
        'error_message',
        'attempted_at',
    ];

    protected function casts(): array
    {
        return ['attempted_at' => 'datetime'];
    }

    public function campaign()
    {
        return $this->belongsTo(PushNotificationCampaign::class, 'campaign_id');
    }

    public function subscription()
    {
        return $this->belongsTo(PushSubscription::class, 'subscription_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

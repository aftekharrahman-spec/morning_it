<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AffiliateCommission extends Model
{
    use HasFactory;

    protected $fillable = [
        'affiliate_id',
        'source_type',
        'source_id',
        'referred_user_id',
        'sale_amount',
        'commission_rate',
        'commission_amount',
        'status',
        'payout_status',
        'notes',
    ];

    protected $casts = [
        'sale_amount' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'commission_amount' => 'decimal:2',
    ];

    public function affiliate()
    {
        return $this->belongsTo(User::class, 'affiliate_id');
    }

    public function referredUser()
    {
        return $this->belongsTo(User::class, 'referred_user_id');
    }

    public function lead()
    {
        return $this->belongsTo(AffiliateLead::class, 'source_id');
    }

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class, 'source_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AffiliateLead extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'client_name',
        'client_phone',
        'client_email',
        'service_type',
        'project_title',
        'project_description',
        'estimated_budget',
        'deal_amount',
        'commission_rate',
        'commission_amount',
        'status',
        'admin_notes',
    ];

    protected $casts = [
        'estimated_budget' => 'decimal:2',
        'deal_amount' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'commission_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function commission()
    {
        return $this->hasOne(AffiliateCommission::class, 'source_id')
            ->where('source_type', 'client_project');
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'pending' => ['bg' => 'bg-amber-50 text-amber-800 border-amber-200', 'label' => 'পর্যালোচনাধীন (Pending)'],
            'in_progress' => ['bg' => 'bg-blue-50 text-blue-800 border-blue-200', 'label' => 'প্রজেক্ট চলমান (In Progress)'],
            'completed_paid' => ['bg' => 'bg-emerald-50 text-emerald-800 border-emerald-200', 'label' => 'সম্পন্ন ও পরিশোধিত (Paid)'],
            'rejected' => ['bg' => 'bg-rose-50 text-rose-800 border-rose-200', 'label' => 'বাতিল (Rejected)'],
            default => ['bg' => 'bg-slate-100 text-slate-700 border-slate-200', 'label' => ucfirst($this->status)],
        };
    }
}

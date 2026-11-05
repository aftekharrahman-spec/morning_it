<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'whatsapp',
        'dob',
        'role',
        'avatar',
        'password',
        'headline',
        'bio',
        'is_active',
        'is_approved',
        'affiliate_code',
        'referred_by',
        'nid_number',
        'nid_pin',
        'nid_dob',
        'nid_front_path',
        'nid_back_path',
        'is_verified',
        'is_nid_verified',
        'verified_at',
        'nid_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_approved' => 'boolean',
            'is_verified' => 'boolean',
            'is_nid_verified' => 'boolean',
            'verified_at' => 'datetime',
            'nid_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'superadmin']);
    }

    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    public function isStaffOrAdmin(): bool
    {
        return in_array($this->role, ['admin', 'manager', 'superadmin']);
    }

    public function isModerator(): bool
    {
        return in_array($this->role, ['admin', 'moderator', 'manager', 'superadmin']);
    }

    public function isInstructor(): bool
    {
        return $this->role === 'instructor';
    }

    public function isApprovedInstructor(): bool
    {
        return $this->role === 'instructor' && (bool) $this->is_approved && (bool) $this->is_active;
    }

    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    public function isClient(): bool
    {
        return $this->role === 'client';
    }

    public function serviceOrders()
    {
        return $this->hasMany(ServiceOrder::class);
    }

    public function hasPermission(string $permissionKey): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $role = $this->role; // 'manager', 'instructor'
        if (!in_array($role, ['manager', 'instructor'])) {
            return false;
        }

        $raw = \App\Models\SiteSetting::get('role_permissions');
        $matrix = $raw ? json_decode($raw, true) : null;

        if (!$matrix || !isset($matrix[$role])) {
            $defaults = \App\Http\Controllers\Admin\AdminRoleController::defaultPermissions();
            return !empty($defaults[$role][$permissionKey]);
        }

        return !empty($matrix[$role][$permissionKey]);
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class, 'user_id');
    }

    public function getOrCreateWallet(): Wallet
    {
        return Wallet::firstOrCreate(
            ['user_id' => $this->id],
            [
                'balance' => 0.00,
                'pending_balance' => 0.00,
                'total_withdrawn' => 0.00,
            ]
        );
    }

    public function submissions()
    {
        return $this->hasMany(JobSubmission::class, 'user_id');
    }

    public function jobSubmissions()
    {
        return $this->hasMany(JobSubmission::class, 'user_id');
    }

    public function blogReadingSessions()
    {
        return $this->hasMany(BlogReadingSession::class);
    }

    public function pushSubscriptions()
    {
        return $this->hasMany(PushSubscription::class);
    }

    public function payoutRequests()
    {
        return $this->hasMany(PayoutRequest::class, 'user_id');
    }

    public function courses()
    {
        return $this->hasMany(Course::class, 'instructor_id');
    }

    /**
     * Get clean numeric WhatsApp number for wa.me URL
     */
    public function getCleanWhatsappAttribute(): string
    {
        $num = $this->whatsapp ?: $this->phone;
        return preg_replace('/[^0-9]/', '', (string)$num);
    }

    /**
     * Get direct WhatsApp chat link
     */
    public function getWhatsappLinkAttribute(): string
    {
        $clean = $this->clean_whatsapp;
        return $clean ? "https://wa.me/{$clean}" : '#';
    }

    /**
     * Get Worker Success Rate Percentage (Approved / Total Reviewed * 100)
     */
    public function getTaskSuccessRateAttribute(): int
    {
        $approved = $this->jobSubmissions()->where('status', 'approved')->count();
        $rejected = $this->jobSubmissions()->where('status', 'rejected')->count();
        $total = $approved + $rejected;

        if ($total === 0) {
            return 100;
        }

        return (int)round(($approved / $total) * 100);
    }

    /**
     * Get Worker Level Badge based on approved tasks
     */
    public function getWorkerLevelBadgeAttribute(): string
    {
        $count = $this->jobSubmissions()->where('status', 'approved')->count();

        if ($count >= 30) {
            return '🏆 Top Rated Worker (লেভেল ৩)';
        } elseif ($count >= 10) {
            return '⭐ Pro Worker (লেভেল ২)';
        } elseif ($count >= 1) {
            return '🌱 Active Worker (লেভেল ১)';
        }

        return '🆕 Starter (নতুন)';
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'user_id');
    }

    /**
     * Check if student account is approved by admin
     */
    public function isApproved(): bool
    {
        if ($this->isAdmin() || $this->isManager() || $this->isInstructor()) {
            return true;
        }

        return (bool) ($this->is_approved || $this->hasApprovedAdmission());
    }

    /**
     * Check if user has an approved course admission or verified student status
     */
    public function hasApprovedAdmission(): bool
    {
        if ($this->isAdmin() || $this->isManager() || $this->isInstructor()) {
            return true;
        }

        if ($this->is_approved) {
            return true;
        }

        return Enrollment::where(function ($q) {
            $q->where('user_id', $this->id);
            if (!empty($this->email)) {
                $q->orWhere('email', $this->email);
            }
            if (!empty($this->phone)) {
                $q->orWhere('phone', $this->phone);
            }
        })->where('status', 'approved')->exists();
    }

    /**
     * Get the latest enrollment record for this user
     */
    public function getLatestEnrollment()
    {
        return Enrollment::where(function ($q) {
            $q->where('user_id', $this->id);
            if (!empty($this->email)) {
                $q->orWhere('email', $this->email);
            }
            if (!empty($this->phone)) {
                $q->orWhere('phone', $this->phone);
            }
        })->with('course')->latest()->first();
    }

    /**
     * Get overall admission status: 'approved', 'pending', 'rejected', or 'none'
     */
    public function getAdmissionStatus(): string
    {
        if ($this->hasApprovedAdmission()) {
            return 'approved';
        }

        $latest = $this->getLatestEnrollment();
        if (!$latest) {
            return 'none';
        }

        return $latest->status; // 'pending' or 'rejected'
    }

    /**
     * Affiliate & Referral System Helpers
     */
    public function getOrCreateAffiliateCode(): string
    {
        if (!empty($this->affiliate_code)) {
            return $this->affiliate_code;
        }

        $prefix = 'MIT' . str_pad((string)$this->id, 4, '0', STR_PAD_LEFT);
        $code = $prefix . strtoupper(\Illuminate\Support\Str::random(3));
        $this->affiliate_code = $code;
        $this->save();

        return $code;
    }

    public function getAffiliateLinkAttribute(): string
    {
        $code = $this->getOrCreateAffiliateCode();
        return url('/?ref=' . $code);
    }

    public function getCourseAffiliateLinkAttribute(): string
    {
        $code = $this->getOrCreateAffiliateCode();
        return route('courses.show', ['slug' => 'all-in-one-freelancing-course', 'ref' => $code]);
    }

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    public function referredStudents()
    {
        return $this->hasMany(User::class, 'referred_by');
    }

    public function affiliateLeads()
    {
        return $this->hasMany(AffiliateLead::class, 'user_id')->latest('id');
    }

    public function affiliateCommissions()
    {
        return $this->hasMany(AffiliateCommission::class, 'affiliate_id')->latest('id');
    }
}

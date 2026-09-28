<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MicroJob extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'reward_amount',
        'currency',
        'total_slots',
        'completed_slots',
        'instructions',
        'step_instructions',
        'warning_rules',
        'proof_required',
        'proof_type',
        'target_url',
        'timer_seconds',
        'estimated_minutes',
        'badge',
        'status',
    ];

    protected $casts = [
        'reward_amount' => 'decimal:2',
        'total_slots' => 'integer',
        'completed_slots' => 'integer',
        'timer_seconds' => 'integer',
        'estimated_minutes' => 'integer',
        'step_instructions' => 'array',
    ];

    public function submissions()
    {
        return $this->hasMany(JobSubmission::class, 'job_id');
    }

    public function jobSubmissions()
    {
        return $this->hasMany(JobSubmission::class, 'job_id');
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'facebook' => 'Facebook (Like, Follow, Share)',
            'youtube' => 'YouTube (Subscribe, Watch, Comment)',
            'review' => 'Google / App Reviews & Ratings',
            'smm' => 'Social Media Action (Instagram, TikTok, X)',
            'seo' => 'SEO, Backlinks & Search Action',
            'blog_read' => 'Article Reading & Learning Timer',
            'app_test' => 'App Download & Testing',
            default => 'Special Micro-Task',
        };
    }

    public function getCategoryIconAttribute(): string
    {
        return match ($this->category) {
            'facebook' => '👍',
            'youtube' => '▶️',
            'review' => '⭐',
            'smm' => '📱',
            'seo' => '🔍',
            'blog_read' => '📖',
            'app_test' => '📲',
            default => '💼',
        };
    }

    public function getRemainingSlotsAttribute(): int
    {
        return max(0, $this->total_slots - $this->completed_slots);
    }

    public function getFormattedRewardAttribute(): string
    {
        $amount = (float)$this->reward_amount;
        return '৳ ' . ($amount == floor($amount) ? number_format($amount, 0) : number_format($amount, 2));
    }

    public function getEstimatedTimeTextAttribute(): string
    {
        $mins = $this->estimated_minutes ?: 2;
        return "⏱️ {$mins} মিনিট";
    }

    public function getRulesListAttribute(): array
    {
        if (empty($this->warning_rules)) {
            return [
                'ভিপিএন (VPN) বা প্রক্সি ব্যবহার করে কাজ করা যাবে না।',
                'ফেক একাউন্ট বা ডুপ্লিকেট স্ক্রিনশট দিলে একাউন্ট সাময়িক স্থগিত হবে।',
                'কাজ করার পর লাইক/সাবস্ক্রিপশন আনফলো বা মুছে ফেলা যাবে না।',
            ];
        }

        return array_filter(array_map('trim', explode("\n", (string)$this->warning_rules)));
    }

    public function isAvailableFor(User $user = null): bool
    {
        if ($this->status !== 'active' || $this->remaining_slots <= 0) {
            return false;
        }

        if ($user) {
            return !$this->submissions()->where('user_id', $user->id)->exists();
        }

        return true;
    }
}

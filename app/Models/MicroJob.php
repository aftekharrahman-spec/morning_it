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
        'blog_post_id',
        'reading_questions',
        'job_type',
        'reward_amount',
        'currency',
        'total_slots',
        'completed_slots',
        'instructions',
        'step_instructions',
        'warning_rules',
        'proof_required',
        'proof_type',
        'deliverable_format',
        'max_file_size_mb',
        'target_url',
        'reference_assets_url',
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
        'max_file_size_mb' => 'integer',
        'step_instructions' => 'array',
        'reading_questions' => 'array',
    ];

    public function submissions()
    {
        return $this->hasMany(JobSubmission::class, 'job_id');
    }

    public function jobSubmissions()
    {
        return $this->hasMany(JobSubmission::class, 'job_id');
    }

    public function blogPost()
    {
        return $this->belongsTo(BlogPost::class);
    }

    public function blogReadingSessions()
    {
        return $this->hasMany(BlogReadingSession::class, 'job_id');
    }

    public function isBlogReading(): bool
    {
        return $this->category === 'blog_read';
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'graphics', 'graphics_design' => 'গ্রাফিক্স ডিজাইন (Logo, Banner, Vector Art)',
            'video_editing', 'motion_graphics' => 'মোশন গ্রাফিক্স ও ভিডিও (Reels, Ads, Animation)',
            'facebook' => 'Facebook (Like, Follow, Share)',
            'youtube' => 'YouTube (Subscribe, Watch, Comment)',
            'instagram' => 'Instagram Account Service',
            'linkedin' => 'LinkedIn Account Service',
            'account_signin' => 'Account Sign-in Service',
            'app_install' => 'App Install Service',
            'review' => 'Google / App Reviews & Ratings',
            'smm' => 'Social Media Action (Instagram, TikTok, X)',
            'seo' => 'SEO, Backlinks & Search Action',
            'blog_read' => 'Article Reading & Learning Timer',
            'content_writing' => 'কনটেন্ট ও আর্টিকেল রাইটিং',
            'web_tech' => 'ওয়েব ও টেকনিক্যাল টাস্ক',
            'app_test' => 'App Download & Testing',
            default => 'Creative / Micro-Task',
        };
    }

    public function getCategoryIconAttribute(): string
    {
        return match ($this->category) {
            'graphics', 'graphics_design' => '🎨',
            'video_editing', 'motion_graphics' => '🎬',
            'facebook' => '👍',
            'youtube' => '▶️',
            'instagram' => '📸',
            'linkedin' => '💼',
            'account_signin' => '🔐',
            'app_install' => '📲',
            'review' => '⭐',
            'smm' => '📱',
            'seo' => '🔍',
            'blog_read' => '📖',
            'content_writing' => '✍️',
            'web_tech' => '💻',
            'app_test' => '📲',
            default => '💼',
        };
    }

    public function isCreative(): bool
    {
        return in_array($this->category, ['graphics', 'graphics_design', 'video_editing', 'motion_graphics', 'web_tech'])
            || in_array($this->job_type, ['graphics_design', 'video_editing', 'web_tech']);
    }

    public function isVideo(): bool
    {
        return in_array($this->category, ['video_editing', 'motion_graphics'])
            || $this->job_type === 'video_editing';
    }

    public function isGraphics(): bool
    {
        return in_array($this->category, ['graphics', 'graphics_design'])
            || $this->job_type === 'graphics_design';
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

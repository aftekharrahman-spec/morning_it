<?php

namespace App\Services;

use App\Models\User;
use App\Models\Enrollment;
use App\Models\AffiliateLead;
use App\Models\AffiliateCommission;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Log;

use App\Models\AffiliateLinkClick;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AffiliateService
{
    /**
     * Record a new affiliate referral link click with 30-day telemetry.
     */
    public static function recordClick(string $refCode, Request $request): ?AffiliateLinkClick
    {
        try {
            $refCode = strtoupper(trim($refCode));
            $referrer = User::where('affiliate_code', $refCode)->first();
            if (!$referrer) {
                return null;
            }

            // Anti-Fraud: Don't track self-clicks if already logged in as that referrer
            if (auth()->check() && (int)auth()->id() === (int)$referrer->id) {
                return null;
            }

            // Store in session
            session([
                'affiliate_ref_code' => $refCode,
                'affiliate_referrer_id' => $referrer->id,
            ]);

            $ip = $request->ip();
            $userAgent = $request->userAgent() ?? '';
            $deviceType = self::detectDeviceType($userAgent);

            // Create tracking click record
            $click = AffiliateLinkClick::create([
                'affiliate_id' => $referrer->id,
                'affiliate_code' => $refCode,
                'target_url' => $request->fullUrl(),
                'ip_address' => $ip,
                'device_type' => $deviceType,
                'user_agent' => substr($userAgent, 0, 255),
                'clicked_at' => now(),
                'expires_at' => now()->addDays(30),
                'is_converted' => false,
            ]);

            session(['affiliate_click_id' => $click->id]);

            return $click;
        } catch (\Exception $e) {
            Log::error("Affiliate Click Record Error: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Detect visitor device category from User-Agent.
     */
    public static function detectDeviceType(string $userAgent): string
    {
        $ua = strtolower($userAgent);
        if (str_contains($ua, 'ipad') || str_contains($ua, 'tablet') || str_contains($ua, 'playbook') || str_contains($ua, 'silk')) {
            return 'Tablet';
        }
        if (str_contains($ua, 'mobile') || str_contains($ua, 'android') || str_contains($ua, 'iphone') || str_contains($ua, 'ipod')) {
            return 'Mobile';
        }
        return 'Desktop';
    }

    /**
     * Process referral commission when a course enrollment is approved or paid.
     * Uses course-level custom commission (% or fixed) or falls back to global setting.
     * Also marks the affiliate link click as converted.
     * Guaranteed atomic with DB::transaction.
     */
    public static function processCourseEnrollmentCommission(Enrollment $enrollment): ?AffiliateCommission
    {
        try {
            // Find enrolled user
            $student = $enrollment->user ?? User::where('email', $enrollment->email)
                ->orWhere('phone', $enrollment->phone)
                ->first();

            $referrer = null;
            if ($student && $student->referred_by) {
                $referrer = User::find($student->referred_by);
            }

            // Fallback: check session or cookie if student has no referred_by
            if (!$referrer) {
                $clickId = session('affiliate_click_id') ?? request()->cookie('mit_affiliate_click_id');
                if ($clickId) {
                    $clickObj = AffiliateLinkClick::find($clickId);
                    if ($clickObj && !$clickObj->is_expired) {
                        $referrer = $clickObj->affiliate;
                        if ($student && !$student->referred_by && $referrer) {
                            $student->referred_by = $referrer->id;
                            $student->save();
                        }
                    }
                }
            }

            if (!$referrer) {
                return null;
            }

            // Anti-Fraud: Disallow self-referral (user cannot earn commission on their own enrollment)
            if ($student && (int)$student->id === (int)$referrer->id) {
                Log::warning("Affiliate fraud blocked: User {$student->id} attempted self-referral on Enrollment {$enrollment->id}");
                return null;
            }

            // Avoid duplicate commission for the same enrollment
            $existing = AffiliateCommission::where('source_type', 'course_admission')
                ->where('source_id', $enrollment->id)
                ->first();

            if ($existing) {
                return $existing;
            }

            // Course dynamic commission calculation
            $course = $enrollment->course;
            $saleAmount = (float) ($enrollment->amount > 0 ? $enrollment->amount : ($course->discount_price ?? $course->price ?? 21000.00));

            if ($course) {
                $calc = $course->calculateAffiliateCommission($saleAmount);
                $commissionAmount = $calc['amount'];
                $rate = $calc['rate'];
                $rateLabel = $calc['label'];
            } else {
                $globalPercent = (float) SiteSetting::get('affiliate_course_commission_percent', '10.00');
                if ($globalPercent <= 0) {
                    $globalPercent = 10.00;
                }
                $commissionAmount = round(($saleAmount * $globalPercent) / 100, 2);
                $rate = $globalPercent;
                $rateLabel = "{$globalPercent}% (Global Default)";
            }

            $courseTitle = $course->title ?? 'All-In-One Freelancing Mastercourse';
            $studentName = $student ? $student->name : $enrollment->name;

            // Execute in an atomic DB transaction
            return DB::transaction(function () use ($referrer, $enrollment, $student, $saleAmount, $rate, $commissionAmount, $rateLabel, $courseTitle, $studentName) {
                // 1. Create commission record
                $commission = AffiliateCommission::create([
                    'affiliate_id' => $referrer->id,
                    'source_type' => 'course_admission',
                    'source_id' => $enrollment->id,
                    'referred_user_id' => $student ? $student->id : null,
                    'sale_amount' => $saleAmount,
                    'commission_rate' => $rate,
                    'commission_amount' => $commissionAmount,
                    'status' => 'approved',
                    'payout_status' => 'credited_to_wallet',
                    'notes' => "কোর্স রেফারেল কমিশন ({$rateLabel}): {$courseTitle} (শিক্ষার্থী: {$studentName})",
                ]);

                // 2. Automatically credit referrer's wallet
                $wallet = $referrer->getOrCreateWallet();
                $wallet->credit(
                    $commissionAmount,
                    "🎉 অ্যাফিলিয়েট কমিশন ({$rateLabel}): {$courseTitle} (ভর্তি হয়েছেন: {$studentName})",
                    'AFF_COURSE_' . $enrollment->id
                );

                // 3. Mark matching AffiliateLinkClick as converted
                $click = null;
                $clickId = session('affiliate_click_id') ?? request()->cookie('mit_affiliate_click_id');
                if ($clickId) {
                    $click = AffiliateLinkClick::find($clickId);
                }
                if (!$click) {
                    $click = AffiliateLinkClick::where('affiliate_id', $referrer->id)
                        ->where(function ($q) use ($student) {
                            if ($student) {
                                $q->where('converted_user_id', $student->id);
                            }
                            $q->orWhereNull('converted_user_id');
                        })
                        ->where('is_converted', false)
                        ->latest('clicked_at')
                        ->first();
                }

                if ($click) {
                    $click->update([
                        'is_converted' => true,
                        'converted_at' => now(),
                        'converted_user_id' => $student ? $student->id : $click->converted_user_id,
                        'converted_enrollment_id' => $enrollment->id,
                        'commission_amount' => $commissionAmount,
                    ]);
                }

                return $commission;
            });
        } catch (\Exception $e) {
            Log::error("Affiliate Course Commission Error: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Process and credit commission for an external client project lead brought in by student.
     * Guaranteed atomic with DB::transaction.
     */
    public static function creditClientLeadCommission(
        AffiliateLead $lead,
        float $dealAmount,
        float $commissionAmount,
        ?string $adminNotes = null
    ): AffiliateCommission {
        $rate = $dealAmount > 0 ? round(($commissionAmount / $dealAmount) * 100, 2) : 10.00;

        return DB::transaction(function () use ($lead, $dealAmount, $commissionAmount, $rate, $adminNotes) {
            // 1. Update Lead Status
            $lead->update([
                'deal_amount' => $dealAmount,
                'commission_rate' => $rate,
                'commission_amount' => $commissionAmount,
                'status' => 'completed_paid',
                'admin_notes' => $adminNotes ?: $lead->admin_notes,
            ]);

            // 2. Create or Update Commission Record
            $commission = AffiliateCommission::updateOrCreate(
                [
                    'source_type' => 'client_project',
                    'source_id' => $lead->id,
                ],
                [
                    'affiliate_id' => $lead->user_id,
                    'sale_amount' => $dealAmount,
                    'commission_rate' => $rate,
                    'commission_amount' => $commissionAmount,
                    'status' => 'approved',
                    'payout_status' => 'credited_to_wallet',
                    'notes' => "ক্লায়েন্ট প্রজেক্ট কমিশন: {$lead->project_title} (ক্লায়েন্ট: {$lead->client_name})",
                ]
            );

            // 3. Credit Student's Morning IT Wallet
            $student = $lead->user;
            $wallet = $student->getOrCreateWallet();
            $wallet->credit(
                $commissionAmount,
                "💼 ক্লায়েন্ট প্রজেক্ট রেফারেল কমিশন: {$lead->project_title} (ক্লায়েন্ট: {$lead->client_name})",
                'AFF_LEAD_' . $lead->id
            );

            return $commission;
        });
    }
}

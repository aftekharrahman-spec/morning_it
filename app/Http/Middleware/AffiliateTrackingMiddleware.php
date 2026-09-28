<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;

use App\Services\AffiliateService;

class AffiliateTrackingMiddleware
{
    /**
     * Handle an incoming request and track referral code if present.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $refCode = $request->query('ref') ?? $request->query('aff') ?? $request->query('partner');

        $clickRecord = null;
        if ($refCode) {
            $refCode = strtoupper(trim($refCode));
            $clickRecord = AffiliateService::recordClick($refCode, $request);
        }

        $response = $next($request);

        if ($clickRecord) {
            // 30-day cookie in minutes: 30 * 24 * 60 = 43200 minutes
            $minutes = 43200;
            $response->cookie('mit_affiliate_ref', $clickRecord->affiliate_code, $minutes, '/', null, false, false);
            $response->cookie('mit_affiliate_click_id', $clickRecord->id, $minutes, '/', null, false, false);
        }

        return $response;
    }
}

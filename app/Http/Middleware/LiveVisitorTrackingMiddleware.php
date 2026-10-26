<?php

namespace App\Http\Middleware;

use App\Services\AuditLoggerService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LiveVisitorTrackingMiddleware
{
    /**
     * Handle incoming web request to record real-time visitor presence.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Track only successful GET HTML requests
        if ($request->isMethod('GET') && $response->getStatusCode() === 200) {
            AuditLoggerService::recordLiveVisit($request);
        }

        return $response;
    }
}

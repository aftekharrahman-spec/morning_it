<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\LiveVisitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminLogController extends Controller
{
    /**
     * Display the Real-Time Activity, Visitor & Security Logs Console.
     */
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'live');
        $search = $request->get('search');
        $status = $request->get('status');
        $device = $request->get('device');
        $dateRange = $request->get('date', 'today');

        // 1. Core Real-Time Analytics Counters
        $fiveMinutesAgo = now()->subMinutes(5);
        $fifteenMinutesAgo = now()->subMinutes(15);

        $liveVisitorsCount = LiveVisitor::where('last_activity_at', '>=', $fiveMinutesAgo)->count();
        $activeStudentsCount = LiveVisitor::where('last_activity_at', '>=', $fifteenMinutesAgo)
            ->whereNotNull('user_id')
            ->distinct('user_id')
            ->count('user_id');

        $todayLoginsCount = AuditLog::where('event_type', 'auth.login')
            ->whereDate('created_at', today())
            ->count();

        $todayFailedLoginsCount = AuditLog::where('event_type', 'auth.failed')
            ->whereDate('created_at', today())
            ->count();

        $todayTotalHits = LiveVisitor::whereDate('last_activity_at', today())->sum('hits_count');

        // 2. Top Visited Pages (Today & Recent)
        $topPages = LiveVisitor::where('last_activity_at', '>=', now()->subHours(24))
            ->select('page_title', 'url', DB::raw('SUM(hits_count) as total_hits'), DB::raw('COUNT(*) as unique_visitors'))
            ->groupBy('page_title', 'url')
            ->orderByDesc('total_hits')
            ->take(6)
            ->get();

        // 3. Device Distribution Breakdown
        $deviceStats = LiveVisitor::whereDate('last_activity_at', today())
            ->select('device', DB::raw('COUNT(*) as count'))
            ->groupBy('device')
            ->pluck('count', 'device')
            ->toArray();

        $totalDevices = array_sum($deviceStats) ?: 1;
        $devicePercentages = [
            'Desktop' => round((($deviceStats['Desktop'] ?? 0) / $totalDevices) * 100),
            'Mobile' => round((($deviceStats['Mobile'] ?? 0) / $totalDevices) * 100),
            'Tablet' => round((($deviceStats['Tablet'] ?? 0) / $totalDevices) * 100),
        ];

        // 4. Tab-Specific Data Queries with Filters
        $liveVisitors = null;
        $authLogs = null;
        $systemLogs = null;

        if ($tab === 'live') {
            $query = LiveVisitor::query();

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('ip_address', 'like', "%{$search}%")
                      ->orWhere('user_name', 'like', "%{$search}%")
                      ->orWhere('user_email', 'like', "%{$search}%")
                      ->orWhere('url', 'like', "%{$search}%")
                      ->orWhere('page_title', 'like', "%{$search}%")
                      ->orWhere('location', 'like', "%{$search}%");
                });
            }

            if ($device) {
                $query->where('device', $device);
            }

            $liveVisitors = $query->orderBy('last_activity_at', 'desc')->paginate(25)->withQueryString();
        } elseif ($tab === 'auth') {
            $query = AuditLog::where('event_type', 'like', 'auth.%');

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('ip_address', 'like', "%{$search}%")
                      ->orWhere('user_name', 'like', "%{$search}%")
                      ->orWhere('user_email', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhere('location', 'like', "%{$search}%");
                });
            }

            if ($status) {
                $query->where('status', $status);
            }

            if ($device) {
                $query->where('device', $device);
            }

            if ($dateRange === 'today') {
                $query->whereDate('created_at', today());
            } elseif ($dateRange === '7days') {
                $query->where('created_at', '>=', now()->subDays(7));
            } elseif ($dateRange === '30days') {
                $query->where('created_at', '>=', now()->subDays(30));
            }

            $authLogs = $query->orderBy('id', 'desc')->paginate(25)->withQueryString();
        } else {
            $query = AuditLog::query();

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('ip_address', 'like', "%{$search}%")
                      ->orWhere('user_name', 'like', "%{$search}%")
                      ->orWhere('user_email', 'like', "%{$search}%")
                      ->orWhere('action', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhere('location', 'like', "%{$search}%");
                });
            }

            if ($status) {
                $query->where('status', $status);
            }

            if ($dateRange === 'today') {
                $query->whereDate('created_at', today());
            } elseif ($dateRange === '7days') {
                $query->where('created_at', '>=', now()->subDays(7));
            } elseif ($dateRange === '30days') {
                $query->where('created_at', '>=', now()->subDays(30));
            }

            $systemLogs = $query->orderBy('id', 'desc')->paginate(25)->withQueryString();
        }

        return view('admin.logs.index', compact(
            'tab',
            'liveVisitorsCount',
            'activeStudentsCount',
            'todayLoginsCount',
            'todayFailedLoginsCount',
            'todayTotalHits',
            'topPages',
            'devicePercentages',
            'liveVisitors',
            'authLogs',
            'systemLogs'
        ));
    }

    /**
     * Export Audit / Security Logs to CSV.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $type = $request->get('type', 'auth');
        $fileName = 'morning_it_logs_' . $type . '_' . date('Y-m-d_H-i') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($type) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM for Excel Bengali support

            if ($type === 'live') {
                fputcsv($handle, ['ID', 'User Name', 'Email', 'Role', 'IP Address', 'Location', 'Current URL', 'Page Title', 'Device', 'Browser', 'OS', 'Hits', 'First Seen', 'Last Active']);

                LiveVisitor::orderBy('last_activity_at', 'desc')->chunk(500, function ($rows) use ($handle) {
                    foreach ($rows as $row) {
                        fputcsv($handle, [
                            $row->id,
                            $row->user_name ?: 'Guest',
                            $row->user_email ?: 'N/A',
                            $row->user_role ?: 'guest',
                            $row->ip_address,
                            $row->location ?: 'N/A',
                            $row->url,
                            $row->page_title,
                            $row->device,
                            $row->browser,
                            $row->platform,
                            $row->hits_count,
                            $row->first_seen_at?->format('Y-m-d H:i:s'),
                            $row->last_activity_at?->format('Y-m-d H:i:s'),
                        ]);
                    }
                });
            } else {
                fputcsv($handle, ['ID', 'Date & Time', 'Action', 'Status', 'User Name', 'Email', 'Role', 'IP Address', 'Location', 'Device', 'Browser', 'OS', 'Description']);

                $query = AuditLog::query();
                if ($type === 'auth') {
                    $query->where('event_type', 'like', 'auth.%');
                }
                $query->orderBy('id', 'desc')->chunk(500, function ($rows) use ($handle) {
                    foreach ($rows as $row) {
                        fputcsv($handle, [
                            $row->id,
                            $row->created_at->format('Y-m-d H:i:s'),
                            $row->action,
                            $row->status,
                            $row->user_name ?: 'Guest',
                            $row->user_email ?: 'N/A',
                            $row->user_role ?: 'guest',
                            $row->ip_address,
                            $row->location ?: 'N/A',
                            $row->device,
                            $row->browser,
                            $row->platform,
                            $row->description,
                        ]);
                    }
                });
            }

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Prune old logs older than 30 days to maintain high performance.
     */
    public function prune(Request $request)
    {
        $days = (int) $request->input('days', 30);
        $threshold = now()->subDays($days);

        $prunedVisitors = LiveVisitor::where('last_activity_at', '<', $threshold)->delete();
        $prunedLogs = AuditLog::where('created_at', '<', $threshold)->delete();

        return redirect()->route('admin.logs.index')
            ->with('success', "সফলভাবে {$days} দিনের পুরাতন {$prunedVisitors} টি ট্রাফিক লগ এবং {$prunedLogs} টি অডিট লগ ক্লিন করা হয়েছে!");
    }
}

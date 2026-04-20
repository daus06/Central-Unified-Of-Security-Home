<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visitor;
use App\Models\AccessLog;
use App\Models\User;

class AdminStatsController extends Controller
{
    /**
     * Get the latest statistics and rendered partials for the dashboard.
     */
    public function refresh()
    {
        // 1. Fetch Dynamic Counts
        $stats = [
            'daily_visitors' => Visitor::whereDate('created_at', today())->count(),
            'pending_authorizations' => Visitor::where('status', 'pending')->count(),
            'access_violations' => 0, // Placeholder for now
            'active_personnel' => User::where('role', 'security')->count(),
        ];

        // 2. Fetch Latest Data for Tables/Logs
        $pendingVisitors = Visitor::where('status', 'pending')->with('host')->latest()->get();
        $accessLogs = AccessLog::with('visitor.host')->latest()->take(15)->get();

        // 3. Return JSON with Stats & Rendered HTML
        return response()->json([
            'stats' => $stats,
            'pending_html' => view('admin.partials.pending_table', compact('pendingVisitors'))->render(),
            'logs_html' => view('admin.partials.audit_logs', compact('accessLogs'))->render(),
            'last_sync' => now()->format('H:i:s'),
        ]);
    }
}

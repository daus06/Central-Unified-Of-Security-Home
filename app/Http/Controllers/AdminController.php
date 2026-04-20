<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\VisitorApproved;
use App\Mail\VisitorDenied;

use App\Models\Visitor;
use App\Models\AccessLog;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $pendingVisitors = Visitor::where('status', 'pending')->with('host')->latest()->get();
        // Fetch latest global access logs
        $accessLogs = AccessLog::with('visitor.host')->latest()->take(15)->get();

        // Calculate dynamic stats for initial load
        $stats = [
            'daily_visitors' => Visitor::whereDate('created_at', today())->count(),
            'pending_authorizations' => $pendingVisitors->count(),
            'access_violations' => 0, // Placeholder
            'active_personnel' => User::where('role', 'security')->count(),
        ];
        
        return view('admin.dashboard', compact('pendingVisitors', 'accessLogs', 'stats'));
    }

    /**
     * Approve a visitor request.
     */
    public function approve(Visitor $visitor)
    {
        $visitor->update(['status' => 'active']);

            // Generate Check-In QR (1h for immediate, 24h for pre-reg)
            if ($visitor->scheduled_at) {
                // For pre-reg, ensure at least 24h from now if it's for today, 
                // otherwise 24h from the start of the scheduled day.
                $expiresAt = ($visitor->scheduled_at->isToday() || $visitor->scheduled_at->isPast())
                    ? now()->addDay()
                    : $visitor->scheduled_at->copy()->addDay();
            } else {
                $expiresAt = now()->addHour();
            }
            
            $visitor->qrCodes()->create([
                'user_id' => $visitor->host_id,
                'token' => 'IN-' . \Illuminate\Support\Str::random(10),
                'expires_at' => $expiresAt,
                'type' => 'check-in',
                'status' => 'active',
            ]);

        // Generate Check-Out QR (No expiry)
        $visitor->qrCodes()->create([
            'user_id' => $visitor->host_id,
            'token' => 'OUT-' . \Illuminate\Support\Str::random(10),
            'expires_at' => now()->addYears(10), // Effectively no limit
            'type' => 'check-out',
            'status' => 'active',
        ]);
        
        // Notify Resident
        if ($visitor->host && $visitor->host->email) {
            try {
                Mail::to($visitor->host->email)->send(new VisitorApproved($visitor));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('Mailtrap limit reached: ' . $e->getMessage());
            }
        }
        
        return back()->with('success', "Visitor {$visitor->name} has been approved and QR code generated.");
    }

    /**
     * Deny a visitor request.
     */
    public function deny(Visitor $visitor)
    {
        $visitor->update(['status' => 'denied']);

        // Notify Resident
        if ($visitor->host && $visitor->host->email) {
            try {
                Mail::to($visitor->host->email)->send(new VisitorDenied($visitor));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('Mailtrap limit reached: ' . $e->getMessage());
            }
        }

        return back()->with('success', "Visitor {$visitor->name} has been denied.");
    }

    /**
     * Display all visitors (full queue).
     */
    public function visitors()
    {
        $visitors = Visitor::with('host')->latest()->paginate(15);
        return view('admin.visitors.index', compact('visitors'));
    }

    /**
     * Export all access logs as a CSV file.
     */
    public function exportLogs()
    {
        $fileName = 'security_audit_logs_' . date('Y_m_d_His') . '.csv';
        $logs = AccessLog::with(['visitor', 'visitor.host'])->orderBy('verified_at', 'desc')->get();

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = ['Log ID', 'Time', 'Event Type', 'Visitor Name', 'Visitor IC', 'Host/Resident', 'Status'];

        $callback = function() use($logs, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($logs as $log) {
                $row['Log ID']  = $log->id;
                $row['Time']    = $log->verified_at?->format('Y-m-d H:i:s') ?? 'N/A';
                $row['Event Type']  = strtoupper($log->type);
                $row['Visitor Name']  = $log->visitor?->name ?? 'N/A';
                $row['Visitor IC']  = $log->visitor?->ic_number ?? 'N/A';
                $row['Host/Resident']  = $log->visitor?->host?->name ?? 'Unknown';
                $row['Status']  = $log->status;

                fputcsv($file, array($row['Log ID'], $row['Time'], $row['Event Type'], $row['Visitor Name'], $row['Visitor IC'], $row['Host/Resident'], $row['Status']));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

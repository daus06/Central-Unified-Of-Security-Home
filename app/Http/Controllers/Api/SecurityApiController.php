<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AccessLog;
use App\Models\QrCode;
use App\Models\Visitor;
use Illuminate\Http\Request;

class SecurityApiController extends Controller
{
    /**
     * Security dashboard stats.
     */
    public function dashboard(Request $request)
    {
        $todayCount  = AccessLog::whereDate('verified_at', today())->count();
        $onSiteCount = Visitor::where('status', 'on-site')->count();

        return response()->json([
            'today_total' => $todayCount,
            'on_site_now' => $onSiteCount,
        ]);
    }

    /**
     * Verify a QR token (check-in / check-out).
     */
    public function verify(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
        ]);

        $token  = strtoupper(trim($request->input('token')));
        $qrCode = QrCode::where('token', $token)->first();

        if (!$qrCode) {
            return response()->json([
                'status'  => 'denied',
                'message' => 'Invalid Token. Access Denied.',
            ], 404);
        }

        if ($qrCode->status === 'used') {
            return response()->json([
                'status'  => 'denied',
                'message' => 'Token already used. Access Denied.',
            ], 422);
        }

        // Pre-registered not yet active
        if (
            $qrCode->visitor->scheduled_at &&
            $qrCode->visitor->scheduled_at->isFuture() &&
            !$qrCode->visitor->scheduled_at->isToday()
        ) {
            return response()->json([
                'status'  => 'denied',
                'message' => 'Token not yet active. Access begins on ' . $qrCode->visitor->scheduled_at->format('d M'),
            ], 422);
        }

        // Check expiry
        if ($qrCode->expires_at <= now()) {
            $qrCode->update(['status' => 'expired']);
            return response()->json([
                'status'  => 'denied',
                'message' => 'Token has expired. Access Denied.',
            ], 422);
        }

        $visitor = $qrCode->visitor;

        // Check-In
        if ($qrCode->type === 'check-in') {
            if ($visitor->status !== 'active') {
                return response()->json([
                    'status'  => 'denied',
                    'message' => 'Visitor not in active state for Check-In.',
                ], 422);
            }

            $visitor->update(['status' => 'on-site']);
            $visitor->accessLogs()->create([
                'type'        => 'check-in',
                'verified_at' => now(),
            ]);
            $qrCode->update(['status' => 'used']);

            $unitInfo = $visitor->host->unit ? " to Unit {$visitor->host->unit}" : '';

            return response()->json([
                'status'   => 'allowed',
                'type'     => 'check-in',
                'message'  => "Welcome, {$visitor->name}{$unitInfo}! Checked IN.",
                'visitor'  => [
                    'name'    => $visitor->name,
                    'unit'    => $visitor->host->unit ?? 'N/A',
                    'vehicle' => $visitor->vehicle_plate ?? 'On Foot',
                ],
            ]);
        }

        // Check-Out
        if ($qrCode->type === 'check-out') {
            if ($visitor->status !== 'on-site') {
                return response()->json([
                    'status'  => 'denied',
                    'message' => 'Visitor must Check-In before Checking-Out.',
                ], 422);
            }

            $visitor->update(['status' => 'completed']);
            $visitor->accessLogs()->create([
                'type'        => 'check-out',
                'verified_at' => now(),
            ]);
            $qrCode->update(['status' => 'used']);

            $unitInfo = $visitor->host->unit ? " from Unit {$visitor->host->unit}" : '';

            return response()->json([
                'status'   => 'allowed',
                'type'     => 'check-out',
                'message'  => "Goodbye, {$visitor->name}{$unitInfo}! Checked OUT.",
                'visitor'  => [
                    'name'    => $visitor->name,
                    'unit'    => $visitor->host->unit ?? 'N/A',
                    'vehicle' => $visitor->vehicle_plate ?? 'On Foot',
                ],
            ]);
        }

        return response()->json([
            'status'  => 'denied',
            'message' => 'Security Alert: Unknown token type detected.',
        ], 422);
    }
}

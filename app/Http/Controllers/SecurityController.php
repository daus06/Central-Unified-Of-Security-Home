<?php

namespace App\Http\Controllers;

use App\Models\QrCode;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\VisitorEntered;
use App\Mail\VisitorExited;

class SecurityController extends Controller
{
    public function index()
    {
        return view('security.dashboard');
    }

    public function verify(Request $request)
    {
        $token = $request->input('token');
        
        // Find the QR code by token
        $qrCode = QrCode::where('token', $token)->first();

        if (!$qrCode) {
            return back()->with('error', 'Invalid Token. Access Denied.');
        }

        // Check if already used
        if ($qrCode->status === 'used') {
            return back()->with('error', 'Token already used. Access Denied.');
        }

        // Check if QR is active yet (for pre-reg)
        if ($qrCode->visitor->scheduled_at && $qrCode->visitor->scheduled_at->isFuture() && !$qrCode->visitor->scheduled_at->isToday()) {
            return back()->with('error', 'Token is not yet active. Access begins on ' . $qrCode->visitor->scheduled_at->format('d M'));
        }

        // Check if expired
        if ($qrCode->expires_at <= now()) {
            $qrCode->update(['status' => 'expired']);
            return back()->with('error', 'Token has expired. Access Denied.');
        }

        $visitor = $qrCode->visitor;

        // Check Type Logic
        if ($qrCode->type === 'check-in') {
            if ($visitor->status !== 'active') {
                return back()->with('error', 'Visitor not in active state for Check-In.');
            }

            $visitor->update(['status' => 'on-site']);
            $visitor->accessLogs()->create([
                'type' => 'check-in',
                'verified_at' => now(),
            ]);
            $qrCode->update(['status' => 'used']);

            // Notify Resident
            if ($visitor->host && $visitor->host->email) {
                Mail::to($visitor->host->email)->send(new VisitorEntered($visitor));
            }

            $unitInfo = $visitor->host->unit ? " to Unit {$visitor->host->unit}" : "";
            return back()->with('success', "Welcome, {$visitor->name}{$unitInfo}! Checked IN.");
        }

        if ($qrCode->type === 'check-out') {
            if ($visitor->status !== 'on-site') {
                return back()->with('error', 'Visitor must Check-In before Checking-Out.');
            }

            $visitor->update(['status' => 'completed']);
            $visitor->accessLogs()->create([
                'type' => 'check-out',
                'verified_at' => now(),
            ]);
            $qrCode->update(['status' => 'used']);

            // Notify Resident
            if ($visitor->host && $visitor->host->email) {
                Mail::to($visitor->host->email)->send(new VisitorExited($visitor));
            }

            $unitInfo = $visitor->host->unit ? " from Unit {$visitor->host->unit}" : "";
            return back()->with('success', "Goodbye, {$visitor->name}{$unitInfo}! Checked OUT.");
        }

        return back()->with('error', 'Security Alert: Unknown token type detected.');
    }
}

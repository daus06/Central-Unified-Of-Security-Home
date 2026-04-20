<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use Illuminate\Http\Request;

class ResidentController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Use with() for eager loading relationships
        $visitors = $user->visitors()->with('qrCodes')->latest()->get();

        // Check for expired QRs (System maintenance on load)
        foreach ($visitors as $v) {
            foreach ($v->qrCodes()->where('type', 'check-in')->where('status', 'active')->get() as $qr) {
                if ($qr->expires_at <= now()) {
                    $qr->update(['status' => 'expired']);
                }
            }
        }

        // Fetch recent access logs for the user's visitors
        $history = AccessLog::whereIn('visitor_id', $user->visitors()->pluck('id'))
            ->with('visitor')
            ->latest()
            ->take(10)
            ->get();

        return view('resident.dashboard', compact('visitors', 'history'));
    }
}

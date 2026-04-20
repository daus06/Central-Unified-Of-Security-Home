<?php

namespace App\Http\Controllers;

use App\Models\QrCode;
use Illuminate\Http\Request;

use Illuminate\Support\Str;

class QrCodeController extends Controller
{
    /**
     * Display the active QR code for the user.
     */
    public function show()
    {
        $user = auth()->user();
        
        // Find all visitors for the user
        $visitors = $user->visitors()->with('qrCodes')->latest()->get();

        // If no visitors, show empty state
        if ($visitors->isEmpty()) {
            return view('resident.qrcode', ['visitors' => collect()]);
        }

        // Logic to check for expired QRs within the collection
        foreach ($visitors as $v) {
            foreach ($v->qrCodes as $qr) {
                if ($qr->type === 'check-in' && $qr->status === 'active' && $qr->expires_at <= now()) {
                    $qr->update(['status' => 'expired']);
                }
            }
        }

        return view('resident.qrcode', compact('visitors'));
    }

    public function publicView($token)
    {
        $visitor = \App\Models\Visitor::where('token', $token)->with('qrCodes')->firstOrFail();
        $passUrl = route('visitor.pass', $token);

        // Expire check-in QRs if needed
        foreach ($visitor->qrCodes as $qr) {
            if ($qr->type === 'check-in' && $qr->status === 'active' && $qr->expires_at <= now()) {
                $qr->update(['status' => 'expired']);
            }
        }

        return view('visitor.pass', compact('visitor', 'passUrl'));
    }

    /**
     * Generate a new time-limited QR code for the user.
     */
    public function generate(Request $request)
    {
        $user = auth()->user();

        // Expire any existing active QR codes for this user
        $user->qrCodes()->where('status', 'active')->update(['status' => 'expired']);

        // Generate a new 5-hour QR code
        $qrCode = $user->qrCodes()->create([
            'token' => Str::random(40),
            'expires_at' => now()->addMinutes(1),
            'status' => 'active',
        ]);

        return redirect()->route('resident.qrcode.show')->with('success', 'New temporary QR pass generated successfully.');
    }
}

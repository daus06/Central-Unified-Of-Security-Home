<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AccessLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ResidentApiController extends Controller
{
    /**
     * Dashboard – active visitors + access history.
     */
    public function dashboard(Request $request)
    {
        $user = $request->user();

        $visitors = $user->visitors()->with('qrCodes')->latest()->get();

        // Expire stale check-in QRs
        foreach ($visitors as $v) {
            foreach ($v->qrCodes()->where('type', 'check-in')->where('status', 'active')->get() as $qr) {
                if ($qr->expires_at <= now()) {
                    $qr->update(['status' => 'expired']);
                }
            }
        }

        // Refresh after expiry update
        $visitors = $user->visitors()->with('qrCodes')->latest()->get();

        $history = AccessLog::whereIn('visitor_id', $user->visitors()->pluck('id'))
            ->with('visitor')
            ->latest()
            ->take(10)
            ->get();

        return response()->json([
            'user' => [
                'name' => $user->name,
                'unit' => $user->unit ?? 'N/A',
            ],
            'visitors' => $visitors->map(fn($v) => $this->formatVisitor($v)),
            'history'  => $history->map(fn($log) => [
                'id'          => $log->id,
                'visitor'     => $log->visitor->name,
                'vehicle'     => $log->visitor->vehicle_plate ?? 'On Foot',
                'type'        => $log->type,
                'verified_at' => $log->verified_at->format('M d, H:i:s'),
                'diff'        => $log->verified_at->diffForHumans(),
            ]),
        ]);
    }

    /**
     * QR Passes – all visitors with their QR codes.
     */
    public function qrPasses(Request $request)
    {
        $user     = $request->user();
        $visitors = $user->visitors()->with('qrCodes')->latest()->get();

        return response()->json([
            'visitors' => $visitors->map(fn($v) => $this->formatVisitor($v)),
        ]);
    }

    /**
     * Register a new visitor.
     */
    public function registerVisitor(Request $request)
    {
        $type = $request->input('registration_type', 'now');

        $rules = [
            'name'        => 'required|string|max:255',
            'ic_number'   => 'required|string|max:50',
            'phone'       => 'required|string|max:20',
            'vehicle_plate' => 'nullable|string|max:20',
            'purpose'     => 'nullable|string|max:255',
            'registration_type' => 'required|in:now,pre',
        ];

        if ($type === 'pre') {
            $rules['scheduled_at'] = 'required|date|after_or_equal:tomorrow';
        }

        $validated = $request->validate($rules);

        $visitor = $request->user()->visitors()->create($validated);

        return response()->json([
            'message' => 'Visitor registered successfully. Awaiting admin approval.',
            'visitor' => $this->formatVisitor($visitor->load('qrCodes')),
        ], 201);
    }

    /**
     * Format a visitor with QR code data for the API response.
     */
    private function formatVisitor($visitor): array
    {
        $checkInQr  = $visitor->qrCodes->where('type', 'check-in')->first();
        $checkOutQr = $visitor->qrCodes->where('type', 'check-out')->first();

        return [
            'id'           => $visitor->id,
            'name'         => $visitor->name,
            'ic_number'    => $visitor->ic_number,
            'vehicle_plate'=> $visitor->vehicle_plate,
            'status'       => $visitor->status,
            'scheduled_at' => $visitor->scheduled_at?->toIso8601String(),
            'created_at'   => $visitor->created_at->format('d M Y'),
            'check_in_qr'  => $checkInQr ? [
                'token'      => $checkInQr->token,
                'status'     => $checkInQr->status,
                'expires_at' => $checkInQr->expires_at?->toIso8601String(),
                'is_valid'   => $checkInQr->status === 'active' && $checkInQr->expires_at > now(),
            ] : null,
            'check_out_qr' => $checkOutQr ? [
                'token'    => $checkOutQr->token,
                'status'   => $checkOutQr->status,
                'is_valid' => $checkOutQr->status === 'active',
            ] : null,
        ];
    }
}

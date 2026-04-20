<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Str;

class VisitorController extends Controller
{
    /**
     * Show the form for creating a new visitor.
     */
    /**
     * Show the form for creating a new visitor.
     */
    public function create(Request $request)
    {
        $type = $request->query('type', 'now');
        return view('resident.visitors.create', compact('type'));
    }

    /**
     * Store a newly created visitor in storage.
     */
    public function store(Request $request)
    {
        $type = $request->input('registration_type', 'now');

        $rules = [
            'name' => 'required|string|max:255',
            'ic_number' => 'required|string|max:50',
            'phone' => 'required|string|max:20',
            'vehicle_plate' => 'nullable|string|max:20',
            'purpose' => 'nullable|string|max:255',
        ];

        if ($type === 'pre') {
            $rules['scheduled_at'] = 'required|date|after_or_equal:tomorrow';
        } else {
            $rules['scheduled_at'] = 'nullable';
        }

        $validated = $request->validate($rules);

        $user = auth()->user();

        // Create Visitor record
        $visitor = $user->visitors()->create($validated);

        return redirect()->route('resident.qrcode.show')->with('success', 'Visitor registered. Waiting for Admin approval.');
    }
}

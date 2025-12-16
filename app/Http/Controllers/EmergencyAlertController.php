<?php

namespace App\Http\Controllers;

use App\Models\EmergencyAlert;
use Illuminate\Http\Request;

class EmergencyAlertController extends Controller
{
    public function index()
    {
        $alerts = EmergencyAlert::orderBy('created_at', 'desc')->get();
        return response()->json($alerts);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'severity' => 'required|in:low,medium,high',
            'area' => 'nullable|string|max:255',
            'status' => 'nullable|in:active,resolved',
        ]);

        $alert = EmergencyAlert::create($validated);

        return response()->json(['success' => true, 'alert' => $alert]);
    }

    public function show(EmergencyAlert $emergencyAlert)
    {
        return response()->json(['alert' => $emergencyAlert]);
    }


    public function update(Request $request, EmergencyAlert $emergencyAlert)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'severity' => 'sometimes|required|in:low,medium,high',
            'area' => 'nullable|string|max:255',
            'status' => 'sometimes|required|in:active,resolved',
        ]);

        $emergencyAlert->update($validated);

        return response()->json(['success' => true, 'alert' => $emergencyAlert]);
    }

    public function destroy(EmergencyAlert $emergencyAlert)
    {
        $emergencyAlert->delete();
        return response()->json(['success' => true, 'message' => 'Alert deleted.']);
    }
}

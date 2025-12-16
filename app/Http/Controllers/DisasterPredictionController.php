<?php

namespace App\Http\Controllers;

use App\Models\DisasterPrediction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DisasterPredictionController extends Controller
{
    public function index(Request $request)
    {
        return DisasterPrediction::with('user')->latest()->get();
    }



    public function store(Request $request)
    {
        $validated = $request->validate([
            'disaster_type' => 'required|string|max:255',
            'description' => 'nullable|string',
            'severity' => 'nullable|in:low,medium,high,critical',
            'affected_areas' => 'nullable|string',
            'probability' => 'nullable|numeric|min:0|max:100',
            'predicted_date' => 'nullable|date',
            'valid_until' => 'nullable|date',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'location_name' => 'nullable|string',
            'risk_level' => 'nullable|integer|min:1|max:10',
            'predicted_recovery_days' => 'nullable|integer|min:0',
            'predicted_at' => 'nullable|date',
        ]);

        $validated['user_id'] = Auth::id();
        $prediction = DisasterPrediction::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Prediction created successfully',
                'data' => $prediction
            ], 201); 
        }

        return redirect()->route('disaster-predictions.index')
            ->with('success', 'Prediction created successfully.');
    }

    public function show(Request $request, DisasterPrediction $disaster_prediction)
    {
        if ($request->expectsJson()) {
            return $disaster_prediction->load('user');
        }

        return view('disaster-predictions.show', [
            'prediction' => $disaster_prediction
        ]);
    }



    public function update(Request $request, DisasterPrediction $disaster_prediction)
    {
        $validated = $request->validate([
            'disaster_type' => 'required|string|max:255',
            'description' => 'nullable|string',
            'severity' => 'nullable|in:low,medium,high,critical',
            'affected_areas' => 'nullable|string',
            'probability' => 'nullable|numeric|min:0|max:100',
            'predicted_date' => 'nullable|date',
            'valid_until' => 'nullable|date',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'location_name' => 'nullable|string',
            'risk_level' => 'nullable|integer|min:1|max:10',
            'predicted_recovery_days' => 'nullable|integer|min:0',
            'predicted_at' => 'nullable|date',
        ]);

        $disaster_prediction->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Prediction updated successfully',
                'data' => $disaster_prediction
            ]);
        }

        return redirect()->route('disaster-predictions.index')
            ->with('success', 'Prediction updated successfully.');
    }

    public function destroy(Request $request, DisasterPrediction $disaster_prediction)
    {
        $disaster_prediction->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Prediction deleted successfully']);
        }

        return redirect()->route('disaster-predictions.index')
            ->with('success', 'Prediction deleted successfully.');
    }
}

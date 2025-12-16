<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\App;

class FacilityController extends Controller
{
    public function index(Request $request)
    {
        $facilities = Facility::latest()->paginate(15);

        return response()->json($facilities);
    }



    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'address' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'status' => 'required|in:operational,limited,offline,emergency',
            'staff_count' => 'required|integer|min:0',
            'resources' => 'nullable|string',
            'contact_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $validated['last_checked'] = now();
        $facility = Facility::create($validated);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Facility created successfully.', 'data' => $facility], 201);
        }

        return redirect()->route('facilities.index')
            ->with('success', 'Facility created successfully.');
    }

    public function show(Request $request, Facility $facility)
    {
        if ($request->expectsJson()) {
            try {
                Log::info('FacilityController.show returning facility', ['facility_id' => $facility->id, 'attributes' => $facility->toArray()]);
                Log::debug('FacilityController.show JSON', ['json' => $facility->toJson()]);
            } catch (\Throwable $e) {
                Log::warning('Failed to toArray facility in show: ' . $e->getMessage());
            }
            return response()->json($facility);
        }

        return view('facilities.show', compact('facility'));
    }



    public function update(Request $request, Facility $facility)
    {
        Log::info('FacilityController.update called', ['facility_id' => $facility->id, 'payload' => $request->all()]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'address' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'status' => 'required|in:operational,limited,offline,emergency',
            'staff_count' => 'required|integer|min:0',
            'resources' => 'nullable|string',
            'contact_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $validated['last_checked'] = now();

        try {
            Log::info('Attempting to update facility', ['facility_id' => $facility->id, 'validated' => $validated]);
            $facility->update($validated);

            $facility->refresh();
            Log::debug('FacilityController.update: refreshed facility', ['facility_id' => $facility->id, 'attributes' => $facility->getAttributes(), 'json' => $facility->toJson()]);
        } catch (\Throwable $e) {
            Log::error('Facility update failed: ' . $e->getMessage(), [
                'facility_id' => $facility->id,
                'request' => $request->all(),
                'exception' => $e->getMessage()
            ]);

            if ($request->expectsJson()) {
                $payload = ['message' => 'Failed to update facility.'];
                if (config('app.debug') || App::environment('local')) {
                    $payload['error'] = $e->getMessage();
                }
                return response()->json($payload, 500);
            }

            throw $e;
        }

        return response()->json(['message' => 'Facility updated successfully.', 'data' => $facility]);
    }

    public function destroy(Request $request, Facility $facility)
    {
        $facility->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Facility deleted successfully.']);
        }

        return redirect()->route('facilities.index')
            ->with('success', 'Facility deleted successfully.');
    }
}

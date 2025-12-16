<?php

namespace App\Http\Controllers;

use App\Models\DisasterUpdate;
use Illuminate\Http\Request;

class UpdateController extends Controller
{
    public function index(Request $request)
    {
        $updates = DisasterUpdate::orderBy('issued_at', 'desc')->paginate(20);

        if ($request->expectsJson()) {
            return response()->json([
                'data' => $updates->items(),
                'current_page' => $updates->currentPage(),
                'last_page' => $updates->lastPage(),
                'total' => $updates->total(),
            ]);
        }

        $pagination = [
            'current_page' => $updates->currentPage(),
            'last_page' => $updates->lastPage(),
            'total' => $updates->total(),
        ];

        return view('updates.index', ['updates' => $updates, 'pagination' => $pagination]);
    }



    public function store(Request $request)
    {
        $validated = $request->validate([
            'disaster_type' => 'required|in:typhoon,earthquake,flood,landslide',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'severity' => 'required|in:low,moderate,high,critical',
            'source' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'issued_at' => 'required|date',
        ]);

        $validated['source'] = $validated['source'] ?? 'Manual Admin Entry';

        $update = DisasterUpdate::create($validated);

        return response()->json(['data' => $update], 201);
    }

    public function show(Request $request, $id)
    {
        $update = DisasterUpdate::findOrFail($id);

        if ($request->expectsJson()) {
            return response()->json(['data' => $update]);
        }

        return view('updates.show', compact('update'));
    }



    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'disaster_type' => 'required|in:typhoon,earthquake,flood,landslide',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'severity' => 'required|in:low,moderate,high,critical',
            'source' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'issued_at' => 'required|date',
        ]);

        $update = DisasterUpdate::findOrFail($id);
        $update->update($validated);

        return response()->json(['data' => $update]);
    }

    public function destroy(Request $request, $id)
    {
        $update = DisasterUpdate::findOrFail($id);
        $update->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Disaster update deleted successfully.'], 200);
        }

        return redirect()->route('updates.index')->with('success', 'Disaster update deleted successfully.');
    }
}

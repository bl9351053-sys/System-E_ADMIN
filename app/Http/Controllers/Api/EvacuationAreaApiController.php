<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EvacuationArea;
use Illuminate\Http\Request;

class EvacuationAreaApiController extends Controller
{
    // Public list
    public function index()
    {
        $areas = EvacuationArea::withCount('families')->get();
        
        // Calculate scores for each area and convert to array
        $areasArray = $areas->map(function ($area) {
            $area->calculateCapacityScore();
            $area->calculateRiskScore();
            $area->calculateDistanceScore();
            $area->calculateFinalScore();
            
            $areaArray = $area->toArray();
            $areaArray['distance_score'] = $area->distance_score;
            $areaArray['capacity_score'] = $area->capacity_score;
            $areaArray['risk_score'] = $area->risk_score;
            $areaArray['final_score'] = $area->final_score;
            return $areaArray;
        });
        
        return response()->json($areasArray);
    }

    // Public single
    public function show($id)
    {
        $area = EvacuationArea::with('families.evacuees')->findOrFail($id);
        
        // Calculate scores
        $area->calculateCapacityScore();
        $area->calculateRiskScore();
        $area->calculateDistanceScore();
        $area->calculateFinalScore();
        
        // Ensure all attributes are included in response
        $areaArray = $area->toArray();
        $areaArray['distance_score'] = $area->distance_score;
        $areaArray['capacity_score'] = $area->capacity_score;
        $areaArray['risk_score'] = $area->risk_score;
        $areaArray['final_score'] = $area->final_score;
        
        return response()->json($areaArray);
    }

    // Protected CRUD (optional)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'capacity' => 'required|integer|min:0',
            'current_occupancy' => 'required|integer|min:0',
            'status' => 'required|in:available,full,closed,maintenance',
            'facilities' => 'nullable|string',
            'contact_person' => 'nullable|string',
            'contact_number' => 'nullable|string',

        ]);

        $area = EvacuationArea::create($validated);
        return response()->json(['message'=>'Created', 'data'=>$area], 201);
    }

    public function update(Request $request, $id)
    {
        $area = EvacuationArea::findOrFail($id);
        $area->update($request->all());
        return response()->json(['message'=>'Updated', 'data'=>$area]);
    }

    public function destroy($id)
    {
        $area = EvacuationArea::findOrFail($id);
        $area->delete();
        return response()->json(['message'=>'Deleted']);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Family;
use App\Models\EvacuationArea;
use App\Models\Evacuee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FamilyController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 15);
        $families = Family::with('evacuationArea')->latest()->paginate($perPage)->appends(['per_page' => $perPage]);

        return response()->json($families);
    }



    public function store(Request $request)
    {
        $validated = $request->validate([
            'family_head_name' => 'required|string|max:255',
            'contact_number' => 'nullable|string|max:255',
            'address' => 'required|string',
            'total_members' => 'required|integer|min:1',
            'evacuation_area_id' => 'nullable|exists:evacuation_areas,id',
            'status' => 'required|in:evacuated,returned,pending',
            'special_needs' => 'nullable|string',
        ]);

        if ($validated['status'] === 'evacuated') {
            $validated['evacuated_at'] = now();
        }

        $family = null;
        DB::transaction(function () use ($validated, $request, &$family) {
            $family = Family::create($validated);

            if ($request->has('members')) {
                foreach ($request->members as $member) {
                    Evacuee::create([
                        'family_id' => $family->id,
                        'name' => $member['name'],
                        'age' => $member['age'] ?? null,
                        'gender' => $member['gender'] ?? null,
                    ]);
                }
            }

            if (!empty($family->evacuation_area_id) && $family->status === 'evacuated') {
                EvacuationArea::where('id', $family->evacuation_area_id)
                    ->increment('current_occupancy', $family->total_members ?? 0);
            }
        });


        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Family record created successfully.',
                'data' => $family
            ], 201);
        }

        return redirect()->route('families.index')
            ->with('success', 'Family record created successfully.');
    }

    public function show(Request $request, Family $family)
    {
        $family->load('evacuees', 'evacuationArea');

        return response()->json($family);
    }



    public function update(Request $request, Family $family)
{
    $validated = $request->validate([
        'family_head_name' => 'required|string|max:255',
        'contact_number' => 'nullable|string|max:255',
        'address' => 'required|string',
        'total_members' => 'required|integer|min:1',
        'evacuation_area_id' => 'nullable|exists:evacuation_areas,id',
        'status' => 'required|in:evacuated,returned,pending',
        'special_needs' => 'nullable|string',
    ]);

    if ($request->expectsJson() === false) {
        $validated = array_merge($validated, $request->validate([
            'members.*.name' => 'required|string|max:255',
            'members.*.age' => 'nullable|integer|min:0',
            'members.*.gender' => 'nullable|string|in:male,female',
            'deleted_ids' => 'nullable|string',
        ]));
    }

    if ($validated['status'] === 'evacuated' && $family->status !== 'evacuated') {
        $validated['evacuated_at'] = now();
    }

    $oldStatus = $family->status;
    $oldAreaId = $family->evacuation_area_id;
    $oldTotal = $family->total_members;

    DB::transaction(function () use ($validated, $family, $request, $oldStatus, $oldAreaId, $oldTotal) {
        $family->update($validated);

        $newStatus = $family->status;
        $newAreaId = $family->evacuation_area_id;
        $newTotal = $family->total_members;

        if ($oldStatus === 'evacuated' && ($newStatus !== 'evacuated' || $oldAreaId != $newAreaId || $oldTotal != $newTotal)) {
            if (!empty($oldAreaId) && $oldTotal > 0) {
                EvacuationArea::where('id', $oldAreaId)
                    ->decrement('current_occupancy', $oldTotal);
            }
        }

        if ($newStatus === 'evacuated' && ($oldStatus !== 'evacuated' || $oldAreaId != $newAreaId || $oldTotal != $newTotal)) {
            if (!empty($newAreaId) && $newTotal > 0) {
                EvacuationArea::where('id', $newAreaId)
                    ->increment('current_occupancy', $newTotal);
            }
        }

        $deletedIds = explode(',', $request->input('deleted_ids', ''));
        if(!empty($deletedIds)) {
            Evacuee::whereIn('id', $deletedIds)->delete();
        }

        $members = $request->input('members', []);
        foreach($members as $memberData){
        if(isset($memberData['id'])){
            $evacuee = Evacuee::find($memberData['id']);
            if($evacuee){
                $evacuee->update([
                    'name' => $memberData['name'],
                    'age' => $memberData['age'] ?? null,
                    'gender' => $memberData['gender'] ?? null,
                ]);
            }
        } else {
            if(!empty($memberData['name'])){
                $family->evacuees()->create([
                    'name' => $memberData['name'],
                    'age' => $memberData['age'] ?? null,
                    'gender' => $memberData['gender'] ?? null,
                ]);
            }
        }
        }
    });

    

    if ($request->expectsJson()) {
        $family->load('evacuees', 'evacuationArea');
        return response()->json([
            'message' => 'Family record updated successfully.',
            'data' => $family
        ]);
    }

    return redirect()->route('families.show', $family->id)
        ->with('success', 'Family record updated successfully.');

}

    public function destroy(Request $request, Family $family)
    {
        if ($family->status === 'evacuated' && !empty($family->evacuation_area_id) && $family->total_members > 0) {
            EvacuationArea::where('id', $family->evacuation_area_id)
                ->decrement('current_occupancy', $family->total_members);
        }

        $family->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Family record deleted successfully.']);
        }

        return redirect()->route('families.index')
            ->with('success', 'Family record deleted successfully.');
    }
}

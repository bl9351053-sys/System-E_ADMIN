<?php

namespace App\Http\Controllers;

use App\Models\Evacuee;
use App\Models\Family;
use Illuminate\Http\Request;

class EvacueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $familyId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'nullable|integer|min:0',
            'gender' => 'nullable|string'
        ]);

        $evacuee = Evacuee::create([
            'family_id' => $familyId,
            'name' => $request->name,
            'age' => $request->age,
            'gender' => $request->gender,
         
        ]);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Family member added successfully!', 'data' => $evacuee], 201);
        }

        return redirect()->route('families.show', $familyId)
                         ->with('success', 'Family member added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $evacuee = Evacuee::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'nullable|integer|min:0',
            'gender' => 'nullable|string',
            'medical_conditions' => 'nullable|string',
            'special_needs' => 'nullable|string',
        ]);
        $evacuee->update([
            'name' => $request->name,
            'age' => $request->age,
            'gender' => $request->gender,
            'medical_conditions' => $request->medical_conditions,
            'special_needs' => $request->special_needs,
        ]); 
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Family member updated successfully!', 'data' => $evacuee]);
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $evacuee = Evacuee::findOrFail($id);
        $familyId = $evacuee->family_id;
        $evacuee->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Family member deleted successfully!']);
        }

        return redirect()->route('families.show', $familyId)
                         ->with('success', 'Family member deleted successfully!');
    }

    
}

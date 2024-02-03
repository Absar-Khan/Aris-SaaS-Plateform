<?php

namespace Modules\Vaccine\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Setting\Models\Unit;
use Modules\Vaccine\Models\Vaccine;

class VaccineController extends Controller
{
    public function index()
    {
        $vaccines = Vaccine::latest()->get();
        $units = Unit::latest()->get();
        return view('vaccine::index', compact('units', 'vaccines'));
    }


    public function store(Request $request)

    {
        try {
            $validatedData = $request->validate([
                'unit_id' => 'required|numeric',
                'name' => 'required|string|max:255',
                'description' => 'nullable|string|max:1000',
            ]);

            Vaccine::create([
                'unit_id' => $validatedData['unit_id'],
                'name' => $validatedData['name'],
                'description' => $validatedData['description'],
            ]);

            return back()->with(['message' => 'Vaccine created successfully'], 201);
        } catch (\Exception $e) {
            return back(['error' => 'Failed to create vaccine.'], 500);
        }
    }


    public function show($id)
    {
        return view('vaccine::show');
    }


    public function update(Request $request, $id)

    {
        try {
            $validatedData = $request->validate([
                'unit_id' => 'required|numeric',
                'name' => 'required|string|max:255',
                'description' => 'nullable|string|max:1000',
            ]);

            $vaccine = Vaccine::findOrFail($id);

            $vaccine->update([
                'unit_id' => $validatedData['unit_id'],
                'name' => $validatedData['name'],
                'description' => $validatedData['description'],
            ]);

            return back()->with(['message' => 'Vaccine updated successfully'], 200);
        } catch (\Exception $e) {
            return back()->with(['error' => 'Failed to update vaccine.'], 500);
        }
    }



    public function destroy($id)

    {
        try {
            $vaccineDelete = Vaccine::findOrFail($id);

            $vaccineDelete->delete();

            return back()->with(['message' => 'Vaccine record deleted successfully'], 201);
        } catch (\Exception $e) {
            return back(['error' => 'Failed to delete Vaccine record.'], 500);
        }
    }
}

<?php

namespace Modules\Vaccine\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\LiveStock\Models\LiveStockModel;
use Modules\Setting\Models\Unit;
use Modules\Vaccine\Models\AssignVaccine;
use Modules\Vaccine\Models\Vaccine;
use Modules\Vaccine\Models\VaccineRouting;

class VaccineController extends Controller
{
    public function index()
    {
        $vaccines = Vaccine::with('assignVaccines')->latest()->get();
        $units = Unit::latest()->get();
        $livestocks = LiveStockModel::latest()->get();
        $routings = VaccineRouting::latest()->get();
        return view('vaccine::index', compact('units', 'vaccines', 'livestocks', 'routings'));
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
                'owner_id' => session('current_restaurant_id'),
                'unit_id' => $validatedData['unit_id'],
                'name' => $validatedData['name'],
                'description' => $validatedData['description'],
            ]);

            return back()->with(['message' => 'Vaccine created successfully'], 201);
        } catch (\Exception $e) {
            return back()->with(['error' => 'Failed to create vaccine.'], 500);
        }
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
            return back()->with(['error' => 'Failed to delete Vaccine record.'], 500);
        }
    }

    public function details($id)
    {
        try {
            $assignVaccines = AssignVaccine::where('vaccine_id', $id)->get();
            $vaccine = Vaccine::FindOrFail($id);
            $units = Unit::latest()->get();
            $livestocks = LiveStockModel::latest()->get();
            $routings = VaccineRouting::latest()->get();
            return view('vaccine::details', compact('assignVaccines', 'vaccine', 'units', 'livestocks', 'routings'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return abort(404);
        }
    }
}

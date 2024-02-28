<?php

namespace Modules\Vaccine\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Setting\Models\Unit;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Modules\Vaccine\Models\Vaccine;
use Modules\Vaccine\Models\AssignVaccine;
use Modules\Vaccine\Models\VaccineRouting;
use Modules\LiveStock\Models\LiveStockModel;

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

            $notify = [
                'message' => 'Vaccine created successfully',
                'alert-type' => 'success',
            ];
            return back()->with($notify, 201);
        } catch (\Exception $e) {
            Log::error('Error: ' . $e->getMessage());
            $notify = [
                'message' => 'Failed to create vaccine.',
                'alert-type' => 'error',
            ];
            return back()->with($notify, 500);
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

            $notify = [
                'message' => 'Vaccine Assign updated successfully',
                'alert-type' => 'success',
            ];
            return back()->with($notify, 201);
        } catch (\Exception $e) {
            Log::error('Error: ' . $e->getMessage());
            $notify = [
                'message' => 'Failed to create update vaccine.',
                'alert-type' => 'error',
            ];
            return back()->with($notify, 500);
        }
    }


    public function destroy($id)
    {
        try {
            $vaccineDelete = Vaccine::findOrFail($id);

            $vaccineDelete->delete();

            $notify = [
                'message' => 'Vaccine deleted successfully',
                'alert-type' => 'success',
            ];
            return back()->with($notify, 201);
        } catch (\Exception $e) {
            Log::error('Error: ' . $e->getMessage());
            $notify = [
                'message' => 'Failed to delete vaccine.',
                'alert-type' => 'error',
            ];
            return back()->with($notify, 500);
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

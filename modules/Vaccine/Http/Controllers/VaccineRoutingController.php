<?php

namespace Modules\Vaccine\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Vaccine\Models\VaccineRouting;

class VaccineRoutingController extends Controller
{

    public function index()

    {
        $vaccineRoutings = VaccineRouting::latest()->get();
        return view('vaccine::routing.index', compact('vaccineRoutings'));
    }


    public function store(Request $request)

    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string|max:1000',
            ]);

            VaccineRouting::create([
                'owner_id' => session('current_restaurant_id'),
                'name' => $validatedData['name'],
                'description' => $validatedData['description'],
            ]);

            return back()->with(['message' => 'Vaccine Routing created successfully'], 201);
        } catch (\Exception $e) {
            return back()->with(['error' => 'Failed to create vaccine Routing.'], 500);
        }
    }


    public function update(Request $request, $id)

    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string|max:1000',
            ]);

            $vaccine = VaccineRouting::findOrFail($id);

            $vaccine->update([
                'name' => $validatedData['name'],
                'description' => $validatedData['description'],
            ]);

            return back()->with(['message' => 'Vaccine Routing updated successfully'], 200);
        } catch (\Exception $e) {
            return back()->with(['error' => 'Failed to update vaccine Routing.'], 500);
        }
    }


    public function destroy($id)

    {
        try {
            $vaccineRoutingDelete = VaccineRouting::findOrFail($id);

            $vaccineRoutingDelete->delete();

            return back()->with(['message' => 'Vaccine Routing record deleted successfully'], 201);
        } catch (\Exception $e) {
            return back()->with(['error' => 'Failed to delete Vaccine Routing record.'], 500);
        }
    }
}

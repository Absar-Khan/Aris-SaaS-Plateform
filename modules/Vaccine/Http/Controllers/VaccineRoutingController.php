<?php

namespace Modules\Vaccine\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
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

            $notify = [
                'message' => 'Vaccine Routing created successfully',
                'alert-type' => 'success',
            ];
            return back()->with($notify, 201);
        } catch (\Exception $e) {
            Log::error('Error: ' . $e->getMessage());
            $notify = [
                'message' => 'Failed to create vaccine Routing.',
                'alert-type' => 'error',
            ];
            return back()->with($notify, 500);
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

            $notify = [
                'message' => 'Vaccine Routing updated successfully',
                'alert-type' => 'success',
            ];
            return back()->with($notify, 201);
        } catch (\Exception $e) {
            Log::error('Error: ' . $e->getMessage());
            $notify = [
                'message' => 'Failed to update vaccine Routing.',
                'alert-type' => 'error',
            ];
            return back()->with($notify, 500);
        }
    }


    public function destroy($id)

    {
        try {
            $vaccineRoutingDelete = VaccineRouting::findOrFail($id);

            $vaccineRoutingDelete->delete();

            $notify = [
                'message' => 'Vaccine Routing deleted successfully',
                'alert-type' => 'success',
            ];
            return back()->with($notify, 201);
        } catch (\Exception $e) {
            Log::error('Error: ' . $e->getMessage());
            $notify = [
                'message' => 'Failed to delete vaccine Routing.',
                'alert-type' => 'error',
            ];
            return back()->with($notify, 500);
        }
    }
}

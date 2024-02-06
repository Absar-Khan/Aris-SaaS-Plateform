<?php

namespace Modules\Vaccine\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Vaccine\Models\AssignVaccine;

class AssignVaccineController extends Controller
{

    public function store(Request $request, $id)

    {
        try {
            $validatedData = $request->validate([
                'livestock_variant_id' => 'required|integer',
                'vaccine_routing_id' => 'required|integer',
                'vaccination_days' => 'required|integer',
                'description' => 'nullable|string|max:1000',
            ]);

            $vaccine_id = $id;
            $livestock_variant_id = $validatedData['livestock_variant_id'];

            $existingRecord = AssignVaccine::where('vaccine_id', $vaccine_id)
                ->where('variant_id', $livestock_variant_id)
                ->first();

            if ($existingRecord) {
                return back()->with(['message' => 'Duplicate record.'], 400);
            }

            $AssignVaccine = new AssignVaccine([
                'vaccine_id' => $vaccine_id,
                'variant_id' => $livestock_variant_id,
                'vaccine_routing_id' => $validatedData['vaccine_routing_id'],
                'vaccination_days' => $validatedData['vaccination_days'],
                'description' => $validatedData['description'],
            ]);

            $AssignVaccine->save();

            return back()->with(['message' => 'Vaccine Assign created successfully'], 201);
        } catch (\Exception $e) {
            return back()->with(['error' => 'Failed to create vaccine Assign.'], 500);
        }
    }
}

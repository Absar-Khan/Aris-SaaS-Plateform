<?php

namespace Modules\Vaccine\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Vaccine\Models\AssignVaccine;
use Illuminate\Support\Facades\Log;

class AssignVaccineController extends Controller
{

    public function store(Request $request, $id)

    {
        try {
            $validatedData = $request->validate([
                'livestock_variant_id' => 'required|integer',
                'vaccine_routing_id' => 'required|array',
                'vaccine_routing_id.*' => 'required|integer',
                'vaccination_days' => 'required|array',
                'vaccination_days.*' => 'required|integer',
                'description' => 'nullable|array',
                'description.*' => 'nullable|string|max:1000',
            ]);

            $vaccine_id = $id;
            $livestock_variant_id = $validatedData['livestock_variant_id'];

            $existingRecord = AssignVaccine::where('vaccine_id', $vaccine_id)
                ->where('variant_id', $livestock_variant_id)
                ->first();

            if ($existingRecord) {
                return back()->with(['message' => 'Duplicate record.'], 400);
            }

            $vaccineDoses = array_map(function ($routing, $days, $description) {
                return [
                    'vaccine_routing_id' => $routing,
                    'vaccination_days' => $days,
                    'description' => $description,
                ];
            }, $validatedData['vaccine_routing_id'], $validatedData['vaccination_days'], $validatedData['description']);


            $vaccine_routing_id = [];
            $vaccination_days = [];
            $description = [];
            foreach($vaccineDoses as $vd){
                $vaccine_routing_id[] = $vd['vaccine_routing_id'] ;
                $vaccination_days[] = $vd['vaccination_days'] ;
                $description[] = $vd['description'] ;
            }

            AssignVaccine::create([
                'owner_id' => session('current_restaurant_id'),
                'vaccine_id' => $vaccine_id,
                'variant_id' => $livestock_variant_id,
                'vaccine_routing_id' => json_encode($vaccine_routing_id),
                'vaccination_days' => json_encode($vaccination_days),
                'description' => json_encode($description),
            ]);

            $notify = [
                'message' => 'Vaccine Assign created successfully',
                'alert-type' => 'success',
            ];
            return back()->with($notify, 201);
        } catch (\Exception $e) {
            Log::error('Error: ' . $e->getMessage());
            $notify = [
                'message' => 'Failed to create vaccine Assign.',
                'alert-type' => 'error',
            ];
            return back()->with($notify, 500);
        }
    }

    public function update(Request $request, $assign_id)

    {
        try {
            $validatedData = $request->validate([
                'livestock_variant_id' => 'required|integer',
                'vaccine_routing_id' => 'required|array',
                'vaccine_routing_id.*' => 'required|integer',
                'vaccination_days' => 'required|array',
                'vaccination_days.*' => 'required|integer',
                'description' => 'nullable|array',
                'description.*' => 'nullable|string|max:1000',
            ]);

            $vaccineDoses = array_map(function ($routing, $days, $description) {
                return [
                    'vaccine_routing_id' => $routing,
                    'vaccination_days' => $days,
                    'description' => $description,
                ];
            }, $validatedData['vaccine_routing_id'], $validatedData['vaccination_days'], $validatedData['description']);


            $vaccine_routing_id = [];
            $vaccination_days = [];
            $description = [];
            foreach($vaccineDoses as $vd){
                $vaccine_routing_id[] = $vd['vaccine_routing_id'] ;
                $vaccination_days[] = $vd['vaccination_days'] ;
                $description[] = $vd['description'] ;
            }

            $assignVaccine = AssignVaccine::findOrFail($assign_id);
            $assignVaccine->vaccine_routing_id = json_encode($vaccine_routing_id);
            $assignVaccine->vaccination_days = json_encode($vaccination_days);
            $assignVaccine->description = json_encode($description);

            $assignVaccine->update();

            $notify = [
                'message' => 'Vaccine Assign updated successfully',
                'alert-type' => 'success',
            ];
            return back()->with($notify, 201);
        } catch (\Exception $e) {
            Log::error('Error: ' . $e->getMessage());
            $notify = [
                'message' => 'Failed to update vaccine Assign.',
                'alert-type' => 'error',
            ];
            return back()->with($notify, 500);
        }
    }

    public function destroy($id)

    {
        try {
            $vaccineAssignDelete = AssignVaccine::findOrFail($id);

            $vaccineAssignDelete->delete();

            $notify = [
                'message' => 'Vaccine Assign deleted successfully',
                'alert-type' => 'success',
            ];
            return back()->with($notify, 201);
        } catch (\Exception $e) {
            Log::error('Error: ' . $e->getMessage());
            $notify = [
                'message' => 'Failed to delete vaccine Assign.',
                'alert-type' => 'error',
            ];
            return back()->with($notify, 500);
        }
    }
}

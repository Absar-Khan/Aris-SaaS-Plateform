<?php

namespace Modules\Vaccine\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Modules\Vaccine\Models\Vaccine;
use Modules\Vaccine\Models\VaccineWasted;

class VaccineWastedController extends Controller
{

    public function store(Request $request, $id)
    {
        try {
            $quantity = $request->quantity;

            $validatedData = $request->validate([
                'quantity' => 'required|numeric',
                'description' => 'nullable|string|max:1000',
            ]);

            $vaccine = Vaccine::findOrFail($id);

            $vaccineWasted = VaccineWasted::create([
                'vaccine_id' => $id,
                'quantity' => $quantity,
                'description' => $validatedData['description'],
            ]);

            if ($vaccineWasted->wasRecentlyCreated) {
                $vaccine->increment('wasted_quantity', $quantity);
                $vaccine->decrement('instock_quantity', $quantity);
                $vaccine->update();
            }

            return back()->with(['message' => 'Vaccine Wasted created/updated successfully'], 201);
        } catch (\Exception $e) {
            return back()->with(['message' => 'Failed to create/update vaccine Wasted.'], 500);
        }
    }

    public function details($id)
    {
        try {
            $wastedVaccines = VaccineWasted::where('vaccine_id', $id)->get();
            $vaccine = Vaccine::FindOrFail($id);
            return view('vaccine::wasted_details', compact('wastedVaccines', 'vaccine'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return abort(404);
        }
    }

    public function destroy($id)
    {
        try {
            $vaccineWastedDelete = VaccineWasted::findOrFail($id);

            $Quantity = $vaccineWastedDelete->quantity;
            $vaccineId = $vaccineWastedDelete->vaccine_id;
            $vaccine = Vaccine::findOrFail($vaccineId);

            $vaccineWastedDelete->delete();

            if ($vaccineWastedDelete) {
                $vaccine->decrement('wasted_quantity', $Quantity);
                $vaccine->increment('instock_quantity', $Quantity);
            }

            return back()->with(['message' => 'Vaccine Wasted record deleted successfully']);
        } catch (\Exception $e) {
            return back()->with(['error' => 'Failed to delete Vaccine Wasted record.'])->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $updateWasted = VaccineWasted::findOrFail($id);

            $VaccineId = $updateWasted->vaccine_id;

            $wastedQuantity = $request->quantity;
            $prev_wastedQuantity = $updateWasted->quantity;
            $wastedDescription = $request->description;

            $differenceQuantity = abs($prev_wastedQuantity - $wastedQuantity);

            $vaccine = Vaccine::findOrFail($VaccineId);

            $updateWasted->quantity = $wastedQuantity;
            $updateWasted->description = $wastedDescription;
            $updateWasted->save();

            // Update Vaccine quantities
            if ($prev_wastedQuantity < $wastedQuantity) {
                $vaccine->increment('wasted_quantity', $differenceQuantity);
                $vaccine->decrement('instock_quantity', $differenceQuantity);
            } elseif ($prev_wastedQuantity > $wastedQuantity) {
                $vaccine->decrement('wasted_quantity', $differenceQuantity);
                $vaccine->increment('instock_quantity', $differenceQuantity);
            } else {
                Log::info('Wasted quantity remains unchanged for Death ID: ' . $id);
            }

            return back()->with('message', 'Wasted Quantity Updated Successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}

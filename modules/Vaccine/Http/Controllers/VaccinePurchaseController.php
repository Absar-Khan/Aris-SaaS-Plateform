<?php

namespace Modules\Vaccine\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Supplier\Models\Supplier;
use Modules\Vaccine\Models\Vaccine;
use Modules\Vaccine\Models\VaccinePurchase;

class VaccinePurchaseController extends Controller
{

    public function index()

    {
        $vaccinePurchases = VaccinePurchase::with('supplier')->latest()->get();
        return view('vaccine::purchase.index', compact('vaccinePurchases'));
    }


    public function create()

    {
        $vaccines = Vaccine::latest()->get();
        $suppliers = Supplier::latest()->get();
        return view('vaccine::purchase.create', compact('vaccines', 'suppliers'));
    }


    public function store(Request $request)

    {
        try {
            $validatedData = $request->validate([
                'vaccine_id' => 'required|numeric',
                'unit_price' => 'required|numeric',
                'quantity' => 'required|numeric',
                'discount' => 'required|numeric',
                'total' => 'required|numeric',
            ]);

            $vaccine = Vaccine::findOrFail($validatedData['vaccine_id']);
            $validatedData['owner_id'] = session('current_restaurant_id');
            $vaccinePurchase = VaccinePurchase::create($validatedData);
            $vaccinePurchase->load('vaccine');


            if ($vaccinePurchase->wasRecentlyCreated) {
                $vaccine->assigned_quantity = $validatedData['quantity'];
                $vaccine->instock_quantity = $validatedData['quantity'];
                $vaccine->update();
            }

            return response()->json(['success' => true, 'message' => 'Vaccine purchase saved successfully', 'data' => $vaccinePurchase], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error saving Vaccine purchase', 'error' => $e->getMessage()], 500);
        }
    }

    public function supplierStore(Request $request)

    {
        $request->validate([
            'supplier_id' => 'required|numeric',
            'purchased_date' => 'required|date',
            'note' => 'required|string',
        ]);

        try {
            $lastRecord = VaccinePurchase::latest()->first();
            $updateRecord = $lastRecord::find($lastRecord->id);
            $updateRecord->supplier_id = $request->supplier_id;
            $updateRecord->purchased_date = $request->purchased_date;
            $updateRecord->note = $request->note;

            $updateRecord->update();

            return response()->json(['success' => true, 'message' => 'Record Saved Successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error saving record: ' . $e->getMessage()]);
        }
    }


    public function show($id)

    {
        return view('vaccine::show');
    }

    public function getDetails($id)

    {
        try {
            $vaccinePurchase = VaccinePurchase::with(['vaccine'])->findOrFail($id);
            $data = [
                'id' => $vaccinePurchase->id,
                'vaccine_name' => $vaccinePurchase->vaccine->name ?? '',
                'unit_price' => $vaccinePurchase->unit_price ?? '',
                'quantity' => $vaccinePurchase->quantity ?? '',
                'discount' => $vaccinePurchase->discount ?? '',
                'total' => $vaccinePurchase->total ?? '',
                'purchased_date' => $vaccinePurchase->purchased_date ?? '',
                'note' => $vaccinePurchase->note ?? '',
            ];

            return response()->json(['success' => true, 'data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }


    public function edit($id)

    {
        $editVaccinePurchases = VaccinePurchase::findOrFail($id);
        $vaccines = Vaccine::latest()->get();
        $suppliers = Supplier::latest()->get();
        return view('vaccine::purchase.edit', compact('vaccines', 'suppliers', 'editVaccinePurchases'));
    }


    public function update(Request $request, $id)

    {
        try {
            $validatedData = $request->validate([
                'vaccine_id' => 'required|numeric',
                'unit_price' => 'required|numeric',
                'quantity' => 'required|numeric',
                'discount' => 'required|numeric',
                'total' => 'required|numeric',
            ]);

            $vaccinePurchase = VaccinePurchase::updateOrCreate(
                ['id' => $id],
                $validatedData
            );

            $vaccinePurchase->load(['vaccine']);

            return response()->json(['success' => true, 'message' => 'Vaccine purchase saved successfully', 'data' => $vaccinePurchase], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error saving vaccine purchase', 'error' => $e->getMessage()], 500);
        }
    }

    public function supplierUpdate(Request $request, $id)

    {
        try {
            $purchaseRecord = VaccinePurchase::find($id);

            if (!$purchaseRecord) {
                return response()->json(['success' => false, 'message' => 'No records found to update']);
            }

            $rules = [
                'supplier_id' => 'required|integer',
                'purchased_date' => 'required|date',
                'note' => 'nullable|string',
            ];

            $request->validate($rules);

            $purchaseRecord->update([
                'supplier_id' => $request->supplier_id,
                'purchased_date' => $request->purchased_date,
                'note' => $request->note,
            ]);

            return response()->json(['success' => true, 'message' => 'Record Updated Successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error updating record: ' . $e->getMessage()]);
        }
    }


    public function destroyPurchase($id)

    {
        try {
            $livestock = VaccinePurchase::findOrFail($id);

            $livestock->delete();

            return response()->json(['success' => true, 'message' => 'Vaccine purchase record deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to delete Vaccine purchase record']);
        }
    }

    public function destroy($id)

    {
        try {
            $livestock = VaccinePurchase::findOrFail($id);

            $livestock->delete();

            return back()->with(['success' => true, 'message' => 'Vaccine purchase record deleted successfully']);
        } catch (\Exception $e) {
            return back()->with(['success' => false, 'message' => 'Failed to delete Vaccine purchase record']);
        }
    }
}

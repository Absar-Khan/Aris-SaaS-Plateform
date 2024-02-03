<?php

namespace Modules\Vaccine\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Supplier\Models\Supplier;
use Modules\Vaccine\Models\Vaccine;
use Modules\Vaccine\Models\VaccinePurchase;
use Modules\Vaccine\Models\VaccineRouting;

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

            $vaccinePurchase = VaccinePurchase::create($validatedData);
            $vaccinePurchase->load('vaccine');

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


    public function edit($id)

    {
        dd('ok');
        return view('vaccine::edit');
    }


    public function update(Request $request, $id)

    {
        //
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

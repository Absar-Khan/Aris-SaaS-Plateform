<?php

namespace Modules\LivestockPurchase\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\LiveStock\Models\LiveStockModel;
use Modules\LivestockPurchase\Models\LivestockPurchase;
use Modules\Supplier\Models\Supplier;

class LivestockPurchaseController extends Controller
{

    public function index()

    {
        $livestock_purchases = LivestockPurchase::latest()->get();
        return view('livestock-purchase::index', compact('livestock_purchases'));
    }


    public function create()

    {
        $livestocks = LiveStockModel::latest()->get();
        $suppliers = Supplier::latest()->get();
        return view('livestock-purchase::create', compact('livestocks', 'suppliers'));
    }


    public function store(Request $request)

    {
        try {
            $validatedData = $request->validate([
                'livestock_id' => 'required|numeric',
                'livestock_variant_id' => 'required|numeric',
                'unit_price' => 'required|numeric',
                'quantity' => 'required|numeric',
                'discount' => 'required|numeric',
                'total' => 'required|numeric',
            ]);

            $livestockPurchase = LivestockPurchase::create($validatedData);
            $livestockPurchase->load(['livestock', 'variant']);

            return response()->json(['success' => true, 'message' => 'Livestock purchase saved successfully', 'data' => $livestockPurchase], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error saving livestock purchase', 'error' => $e->getMessage()], 500);
        }
    }


    public function getLivestockVariants($livestockId)

    {
        $livestock = LiveStockModel::find($livestockId);

        if (!$livestock) {
            return response()->json(['error' => 'Livestock not found'], 404);
        }

        $variants = $livestock->variants;

        return response()->json($variants);
    }

    public function getPreviousBillNumber()

    {
        $latestRecord = LivestockPurchase::latest()->first();

        if ($latestRecord) {
            $numericPart = preg_replace('/[^0-9]/', '', $latestRecord->bill_no);
            $nextNumericPart = $numericPart + 1;

            $nextBillNumber = preg_replace('/\d+/', $nextNumericPart, $latestRecord->bill_no);
        } else {
            $nextBillNumber = 'BILL1';
        }

        return response()->json(['nextBillNumber' => $nextBillNumber, 'previousBillNumber' => $latestRecord ? $latestRecord->bill_no : null]);
    }

    public function finalStore(Request $request)

    {
        // Validate the form data
        // $request->validate([
        //     'purchase_date' => 'required|date',
        //     'subTotal' => 'required|numeric',
        //     'bill_no' => 'required|numeric',
        //     'note' => 'required|string',
        // ]);

        try {
            $lastRecord = LivestockPurchase::latest()->first();
            $updateRecord = LivestockPurchase::find($lastRecord->id);
            $updateRecord->supplier_id = $request->supplier_id;
            $updateRecord->purchased_date = $request->purchased_date;
            $updateRecord->bill_no = $request->bill_no;
            $updateRecord->note = $request->note;

            $updateRecord->update();

            return response()->json(['success' => true, 'message' => 'Record Saved Successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error saving record: ' . $e->getMessage()]);
        }
    }

    public function deleteLivestock($id)

    {
        try {
            // Find the Livestock record by ID
            $livestock = LivestockPurchase::findOrFail($id);

            // Delete the Livestock record
            $livestock->delete();

            return response()->json(['success' => true, 'message' => 'Livestock purchase record deleted successfully']);
        } catch (\Exception $e) {
            // Handle any exceptions (e.g., record not found)
            return response()->json(['success' => false, 'message' => 'Failed to delete Livestock purchase record']);
        }
    }


    public function show($id)

    {
        return view('livestock-purchase::show');
    }


    public function edit($id)

    {
        $livestocks = LiveStockModel::latest()->get();
        $suppliers = Supplier::latest()->get();
        $editLivestockPurchase = LivestockPurchase::find($id);
        return view('livestock-purchase::edit', compact('editLivestockPurchase', 'livestocks', 'suppliers'));
    }


    public function update(Request $request, $id)

    {
        try {
            $validatedData = $request->validate([
                'livestock_id' => 'required|numeric',
                'livestock_variant_id' => 'required|numeric',
                'unit_price' => 'required|numeric',
                'quantity' => 'required|numeric',
                'discount' => 'required|numeric',
                'total' => 'required|numeric',
            ]);

            $livestockPurchase = LivestockPurchase::updateOrCreate(
                ['id' => $id],
                $validatedData
            );

            $livestockPurchase->load(['livestock', 'variant']);

            return response()->json(['success' => true, 'message' => 'Livestock purchase saved successfully', 'data' => $livestockPurchase], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error saving livestock purchase', 'error' => $e->getMessage()], 500);
        }
    }



    public function destroy($id)

    {
        LivestockPurchase::find($id)->delete();
        return back()->with('message', 'Data Deleted Successfully!');
    }

    public function getDetails($id)

    {
        try {
            $livestockPurchase = LivestockPurchase::with(['livestock', 'variant'])->findOrFail($id);
            $data = [
                'id' => $livestockPurchase->id,
                'livestock_name' => $livestockPurchase->livestock->name ?? '',
                'livestock_variant_title' => $livestockPurchase->variant->title ?? '',
                'unit_price' => $livestockPurchase->unit_price ?? '',
                'quantity' => $livestockPurchase->quantity ?? '',
                'discount' => $livestockPurchase->discount ?? '',
                'total' => $livestockPurchase->total ?? '',
                'purchased_date' => $livestockPurchase->purchased_date ?? '',
                'bill_no' => $livestockPurchase->bill_no ?? '',
                'note' => $livestockPurchase->note ?? '',
            ];

            return response()->json(['success' => true, 'data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    // public function finalUpdate(Request $request, $id)

    // {
    //     dd($id);
    // }

    public function finalUpdate(Request $request, $id)

    {
        try {
            $purchaseRecord = LivestockPurchase::find($id);

            // Check if a record is found
            if ($purchaseRecord) {
                // Update the found record
                $purchaseRecord->update([
                    'supplier_id' => $request->supplier_id,
                    'purchased_date' => $request->purchased_date,
                    'note' => $request->note,
                ]);

                return response()->json(['success' => true, 'message' => 'Record Updated Successfully']);
            } else {
                return response()->json(['success' => false, 'message' => 'No records found to update']);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error updating record: ' . $e->getMessage()]);
        }
    }
}

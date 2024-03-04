<?php

namespace Modules\LivestockPurchase\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Supplier\Models\Supplier;
use Modules\LiveStock\Models\LiveStockModel;
use Modules\Setting\Models\LiveStockSetting;
use Modules\LivestockPurchase\Models\LivestockPurchase;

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

            $livestockPurchase = LivestockPurchase::create([
                'owner_id' => session('current_restaurant_id'),
                'livestock_id' => $validatedData['livestock_id'],
                'livestock_variant_id' => $validatedData['livestock_variant_id'],
                'unit_price' => $validatedData['unit_price'],
                'quantity' => $validatedData['quantity'],
                'discount' => $validatedData['discount'],
                'total' => $validatedData['total'],
            ]);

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
        $latestRecord = LivestockPurchase::whereNotNull('bill_no')->latest()->first();

        if ($latestRecord) {
            $numericPart = preg_replace('/[^0-9]/', '', $latestRecord->bill_no);
            $nextNumericPart = $numericPart + 1;
            $nextBillNumber = preg_replace('/\d+/', $nextNumericPart, $latestRecord->bill_no, 1);
        } else {
            $nextBillNumber = 1;
        }

        return response()->json(['nextBillNumber' => $nextBillNumber, 'previousBillNumber' => $latestRecord ? $latestRecord->bill_no : null]);
    }


    public function finalStore(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|numeric',
            'purchased_date' => 'required|date',
            'bill_no' => 'required|string',
            'note' => 'nullable|string',
        ]);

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
            $livestock = LivestockPurchase::findOrFail($id);

            $livestock->delete();

            return response()->json(['success' => true, 'message' => 'Livestock purchase record deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to delete Livestock purchase record']);
        }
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
        try {
            $livestockPurchase = LivestockPurchase::find($id);

            if (!$livestockPurchase) {
                return back()->with('message', 'Livestock Purchase not found')->with('alert-type', 'error');
            }

            $livestockPurchase->delete();

            $notify = [
                'message' => 'Data deleted successfully!',
                'alert-type' => 'success',
            ];

            return back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error deleting Livestock Purchase: ' . $e->getMessage(),
                'alert-type' => 'error',
            ];

            return back()->with($notify);
        }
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

    public function finalUpdate(Request $request, $id)
    {

        $request->validate([
            'supplier_id' => 'required|numeric',
            'purchased_date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        try {
            $purchaseRecord = LivestockPurchase::find($id);

            if (!$purchaseRecord) {
                return response()->json(['success' => false, 'message' => 'No records found to update']);
            }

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

    public function invoice($id)

    {
        $purchaseInvoice = LivestockPurchase::find($id);
        $setting = LiveStockSetting::first();
        return view('livestock-purchase::invoice', compact('purchaseInvoice','setting'));
    }
}

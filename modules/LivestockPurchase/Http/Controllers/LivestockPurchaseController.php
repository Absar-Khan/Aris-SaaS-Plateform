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
        return view('livestock-purchase::index');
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
            // Extract the numeric part of the last bill number
            $numericPart = preg_replace('/[^0-9]/', '', $latestRecord->bill_no);

            // Increment the numeric part
            $nextNumericPart = $numericPart + 1;

            // Create the next bill number by combining the non-numeric part and the incremented numeric part
            $nextBillNumber = preg_replace('/\d+/', $nextNumericPart, $latestRecord->bill_no);
        } else {
            // Default value if no record is found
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

            return response()->json(['success' => true, 'message' => 'Record saved successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error saving record: ' . $e->getMessage()]);
        }
    }


    public function show($id)

    {
        return view('livestock-purchase::show');
    }


    public function edit($id)

    {
        return view('livestock-purchase::edit');
    }


    public function update(Request $request, $id)

    {
        //
    }


    public function destroy($id)

    {
        //
    }
}

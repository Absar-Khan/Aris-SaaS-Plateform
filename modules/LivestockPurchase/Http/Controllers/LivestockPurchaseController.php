<?php

namespace Modules\LivestockPurchase\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\LiveStock\Models\LiveStockModel;
use Modules\LivestockPurchase\Models\LivestockPurchase;

class LivestockPurchaseController extends Controller
{

    public function index()

    {
        return view('livestock-purchase::index');
    }


    public function create()

    {
        $livestocks = LiveStockModel::latest()->get();
        return view('livestock-purchase::create', compact('livestocks'));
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

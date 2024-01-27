<?php

namespace Modules\Sale\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Sale\Models\Sale;
use Modules\Shed\Models\Shed;
use Modules\Client\Models\Client;
use Illuminate\Routing\Controller;
use Modules\Shed\Models\ShedAssign;
use Modules\LiveStock\Models\LiveStockModel;
use Modules\LivestockVariant\Models\LivestockVariant;
use Modules\LivestockPurchase\Models\LivestockPurchase;

class LivestockSaleController extends Controller
{

    public function index()

    {
        $livestock_purchases = LivestockPurchase::latest()->get();
        return view('sale::index', compact('livestock_purchases'));
    }


    public function create()

    {
        $sheds = Shed::all();
        $assign_sheds = ShedAssign::all();
        $livestocks = LiveStockModel::all();
        $variants = LivestockVariant::all();
        $clients = Client::all();
        return view('sale::create', compact(
            'sheds',
            'assign_sheds',
            'livestocks',
            'variants',
            'clients'
        ));
    }

    public function getInstockQuantity(Request $request)

    {
        $batchId = $request->input('batch_id');

        $instockQuantity = ShedAssign::where('id', $batchId)
            ->value('instock_quantity');
        return response()->json(['instock_quantity' => $instockQuantity]);
    }



    public function store(Request $request)

    {
        try {
            $validatedData = $request->validate([
                'batch_id' => 'required|numeric',
                'unit_price' => 'required|numeric',
                'sale_quantity' => 'required|numeric',
                'discount' => 'required|numeric',
                'total' => 'required|numeric',
            ]);

            $livestockSale = Sale::create([
                'assign_shed_id' => $validatedData['batch_id'],
                'unit_price' => $validatedData['unit_price'],
                'quantity' => $validatedData['sale_quantity'],
                'discount' => $validatedData['discount'],
                'total' => $validatedData['total'],
            ]);

            $ShedAssign = ShedAssign::findOrFail($livestockSale->assign_shed_id);
            $ShedAssign->increment('sale_quantity', $livestockSale->quantity);
            $ShedAssign->decrement('instock_quantity', $livestockSale->quantity);

            $ShedAssign->load(['livestock', 'variant']);

            return response()->json(['success' => true, 'message' => 'Livestock purchase saved successfully', 'data' => $ShedAssign], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error saving livestock purchase', 'error' => $e->getMessage()], 500);
        }
    }


    public function show($id)

    {
        return view('sale::show');
    }


    public function edit($id)

    {
        return view('sale::edit');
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

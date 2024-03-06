<?php

namespace Modules\Sale\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Sale\Models\Sale;
use Modules\Shed\Models\Shed;
use Modules\Client\Models\Client;
use Illuminate\Routing\Controller;
use Modules\Shed\Models\ShedAssign;
use Modules\LiveStock\Models\LiveStockModel;
use Modules\Setting\Models\LiveStockSetting;
use Modules\LivestockVariant\Models\LivestockVariant;
use Modules\LivestockPurchase\Models\LivestockPurchase;

class LivestockSaleController extends Controller
{

    public function index()
    {
        $livestock_sales = Sale::latest()->get();
        return view('sale::index', compact('livestock_sales'));
    }


    public function create()
    {
        $sheds = Shed::all();
        $assign_sheds = ShedAssign::all();
        $livestocks = LiveStockModel::all();
        $variants = LivestockVariant::all();
        $clients = Client::all();
        return view(
            'sale::create',
            compact(
                'sheds',
                'assign_sheds',
                'livestocks',
                'variants',
                'clients'
            )
        );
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
                'owner_id' => session('current_restaurant_id'),
                'assign_shed_id' => $validatedData['batch_id'],
                'unit_price' => $validatedData['unit_price'],
                'quantity' => $validatedData['sale_quantity'],
                'discount' => $validatedData['discount'],
                'total' => $validatedData['total'],
            ]);

            $latestLivestockSale = $livestockSale->latest()->first();

            $ShedAssign = ShedAssign::findOrFail($latestLivestockSale->assign_shed_id);
            $ShedAssign->increment('sale_quantity', $latestLivestockSale->quantity);
            $ShedAssign->decrement('instock_quantity', $latestLivestockSale->quantity);

            $data = $latestLivestockSale->load(['shed_assign', 'shed_assign.livestock', 'shed_assign.variant']);

            return response()->json(['success' => true, 'message' => 'Livestock purchase saved successfully', 'data' => $data], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error saving livestock purchase', 'error' => $e->getMessage()], 500);
        }
    }

    public function deleteSale($id)
    {
        try {
            $livestockSale = Sale::findOrFail($id);

            $quantity = $livestockSale->quantity;
            $shedAssignId = $livestockSale->assign_shed_id;

            $livestockSale->delete();

            $ShedAssign = ShedAssign::findOrFail($shedAssignId);
            $ShedAssign->decrement('sale_quantity', $quantity);
            $ShedAssign->increment('instock_quantity', $quantity);

            return response()->json(['success' => true, 'message' => 'Livestock Sale record deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to delete Livestock Sale record']);
        }
    }

    public function finalStore(Request $request)
    {
        try {
            $request->validate([
                'client_id' => 'required|numeric',
                'sale_date' => 'required|date',
                'note' => 'required|string',
            ]);
            $lastRecord = Sale::latest()->first();
            $updateRecord = $lastRecord::find($lastRecord->id);
            $updateRecord->client_id = $request->client_id;
            $updateRecord->sale_date = $request->sale_date;
            $updateRecord->note = $request->note;

            $updateRecord->update();

            return response()->json(['success' => true, 'message' => 'Record Saved Successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error saving record: ' . $e->getMessage()]);
        }
    }


    public function show($id)
    {
        return view('sale::show');
    }


    public function edit($id)
    {
        $sheds = Shed::all();
        $assign_sheds = ShedAssign::all();
        $livestocks = LiveStockModel::all();
        $variants = LivestockVariant::all();
        $clients = Client::all();
        $editSale = Sale::findOrFail($id);
        return view(
            'sale::edit',
            compact(
                'sheds',
                'assign_sheds',
                'livestocks',
                'variants',
                'clients',
                'editSale'
            )
        );
    }

    public function getDetails($id)
    {
        try {
            $livestockSale = Sale::with(['shed_assign'])->findOrFail($id);
            $data = [
                'id' => $livestockSale->id,
                'livestock_name' => $livestockSale->shed_assign->livestock->name ?? '',
                'livestock_variant_title' => $livestockSale->shed_assign->variant->title ?? '',
                'unit_price' => $livestockSale->unit_price ?? '',
                'quantity' => $livestockSale->quantity ?? '',
                'discount' => $livestockSale->discount ?? '',
                'total' => $livestockSale->total ?? '',
                'sale_date' => $livestockSale->sale_date ?? '',
                'note' => $livestockSale->note ?? '',
            ];


            return response()->json(['success' => true, 'data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }


    public function update(Request $request, $id)
    {
        try {
            $validatedData = $request->validate([
                'batch_id' => 'required|numeric',
                'unit_price' => 'required|numeric',
                'sale_quantity' => 'required|numeric',
                'discount' => 'required|numeric',
                'total' => 'required|numeric',
            ]);

            $livestockSale = Sale::findOrFail($id);

            $shedAssignId = $validatedData['batch_id'];
            $ShedAssign = ShedAssign::findOrFail($shedAssignId);

            $quantity = $validatedData['sale_quantity'];

            $livestockSale->unit_price = $validatedData['unit_price'];
            $livestockSale->quantity = $quantity;
            $livestockSale->discount = $validatedData['discount'];
            $livestockSale->total = $validatedData['total'];
            $livestockSale->update();

            $ShedAssign->decrement('sale_quantity', $quantity);
            $ShedAssign->increment('instock_quantity', $quantity);

            $livestockSale->load(['shed_assign', 'shed_assign.livestock', 'shed_assign.variant']);

            return response()->json(['success' => true, 'message' => 'Livestock Sale saved successfully', 'data' => $livestockSale], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error saving Sale purchase', 'error' => $e->getMessage()], 500);
        }
    }


    public function destroy($id)
    {
        $livestockSale = Sale::findOrFail($id);

        $quantity = $livestockSale->quantity;
        $shedAssignId = $livestockSale->assign_shed_id;

        $livestockSale->delete();

        $ShedAssign = ShedAssign::findOrFail($shedAssignId);
        $ShedAssign->decrement('sale_quantity', $quantity);
        $ShedAssign->increment('instock_quantity', $quantity);

        return back()->with('message', 'Data Deleted Successfully!');
    }

    public function invoice($id)

    {
        $saleInvoice = Sale::find($id);
        $setting = LiveStockSetting::first();
        return view('sale::invoice', compact('saleInvoice','setting'));
    }
}

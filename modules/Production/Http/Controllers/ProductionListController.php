<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Client\Models\Client;
use Modules\Production\Models\AssignProduct;
use Modules\Production\Models\Product;
use Modules\Production\Models\ProductionCategory;
use Modules\Production\Models\ProductSalePurchase;
use Modules\Setting\Models\Unit;
use Modules\Shed\Models\Shed;
use Modules\Shed\Models\ShedAssign;

class ProductionListController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        return view ('production::index');
    }
    public function AllList()
    {
        $product=Product::all();
        return view('production::productionlist.all_productionlist',compact('product'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        $category=ProductionCategory::all();
        $unit=Unit::all();
        return view('production::productionlist.add_product',compact('category','unit'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $product=new Product;
        $product->productioncategory_id=$request->productioncategory_id;;
        $product->unit_id=$request->unit_id;
        $product->name=$request->name;
        $product->selling_price=$request->selling_price;
        $product->description=$request->description;
        $product->save();
        return redirect()->route('productionlist.alllist');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('production::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        $category=ProductionCategory::all();
        $unit=Unit::all();
        $product=Product::find($id);
        return view('production::productionlist.edit',compact('product','category','unit'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $product=Product::find($id);
        $product->productioncategory_id=$request->productioncategory_id;;
        $product->unit_id=$request->unit_id;
        $product->name=$request->name;
        $product->selling_price=$request->selling_price;
        $product->description=$request->description;
        $product->save();
        return redirect()->route('productionlist.alllist');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        Product::find($id)
            ->delete();
        return redirect()->back();
    }
    public function AssignProduct($id)
    {
        $assign=ShedAssign::all();
        $shed=Shed::all();
        $product=Product::find($id);
        return view('production::productionlist.assign_product',compact('product','shed','assign'));
    }
    public function ProductDetail($id)
    {
       $product=Product::find($id);
       return view('production::productionlist.details',compact('product'));
    }

    public function fetchBatchTitles(Request $request)
{
    $shedId = $request->input('shed_id');

    $batches = ShedAssign::where('shed_id', $shedId)->pluck('batch_title', 'id');

    return response()->json(['batches' => $batches]);
}
public function AddAssignProduct(Request $request)
{
    $assign=new AssignProduct;
    $assign->Product_id=$request->product_id;
    $assign->shedassign_id=$request->shedassign_id;
    $assign->description=$request->description;
    $assign->save();
    return redirect()->route('productionlist.alllist');
}
public function ProductSale()
{
    $client=Client::all();
    $product=Product::all();
    return view('production::productionlist.create_product_sale',compact('product','client'));
}
public function PurchaseProductSale(Request $request)

{
    // $purchase=new ProductSalePurchase;
    // $purchase->product_id=$request->product_id;
    // $purchase->unit_price=$request->unit_price;
    // $purchase->quantity=$request->quantity;
    // $purchase->discount=$request->discount;
    // $purchase->total=$request->total;
    // $purchase->save();

    {
        try {
            $validatedData = $request->validate([
                'product_id' => 'required|numeric',
                'unit_price' => 'required|numeric',
                'quantity' => 'required|numeric',
                'discount' => 'required|numeric',
                'total' => 'required|numeric',
            ]);

            $ProductSalePurchase = ProductSalePurchase::create($validatedData);
            $ProductSalePurchase->load('product');
            return response()->json(['success' => true, 'message' => 'Product purchase saved successfully', 'data' => $ProductSalePurchase], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error saving Product Sale purchase', 'error' => $e->getMessage()], 500);
        }
    }

}

public function FinalProductSale(Request $request)
{
    try {
        $lastRecord = ProductSalePurchase::latest()->first();
        $updateRecord = ProductSalePurchase::find($lastRecord->id);
        $updateRecord->client_id = $request->client_id;
        $updateRecord->purchase_date = $request->purchase_date;
        $updateRecord->note = $request->note;

        $updateRecord->update();

        return response()->json(['success' => true, 'message' => 'Record Saved Successfully']);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Error saving record: ' . $e->getMessage()]);
    }
}
public function DeleteProductSale($id)

{
    try {
        $product = ProductSalePurchase::findOrFail($id);

        $product->delete();

        return response()->json(['success' => true, 'message' => 'productsale purchase record deleted successfully']);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Failed to delete productsale purchase record']);
    }
}
}

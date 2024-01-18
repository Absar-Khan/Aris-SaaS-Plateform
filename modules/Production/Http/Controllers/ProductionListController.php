<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Client\Models\Client;
use Modules\Production\Models\AssignProduct;
use Modules\Production\Models\Product;
use Modules\Production\Models\ProductionCategory;
use Modules\Production\Models\ProductionStock;
use Modules\Production\Models\ProductSalePurchase;
use Modules\Setting\Models\Unit;
use Modules\Shed\Models\Shed;
use Modules\Shed\Models\ShedAssign;
use PhpParser\Node\Expr\Assign;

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
        // $assign=AssignProduct::with('product','shedassign.shed')->get();
        $product=Product::all();
        $stock=ProductionStock::all();
        return view('production::productionlist.all_productionlist',compact('product','stock'));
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

//Assign Product List Functions
public function AssignProductList()
{

    $purchase=ProductSalePurchase::with('client')->get();
    return view('production::assignproductlist.show',compact('purchase'));
}
public function ViewProductList($id)
{
    $purchase=ProductSalePurchase::find($id);
    return view('production::assignproductlist.viewdetail',compact('purchase'));
}
public function DeleteProductList($id)
{

    $purchase=ProductSalePurchase::find($id);
    $purchase->delete();
    return back()->with('message', 'Data Deleted Successfully!');
}
public function Invoice($id)
{
    $purchase=ProductSalePurchase::find($id);
    return view('production::assignproductlist.invoice',compact('purchase'));
}
public function EditProductList($id)
{
    $product=Product::latest()->get();
    $client=Client::latest()->get();
    $purchase=ProductSalePurchase::find($id);
    return view('production::assignproductlist.edit',compact('purchase','client','product'));
}
public function getDetails($id)
{
    try {
        $purchase = ProductSalePurchase::with('product')->findOrFail($id);
        $data = [
            'id' => $purchase->id,
            'name' => $purchase->product->name ?? '',
            'unit_price' => $purchase->unit_price ?? '',
            'quantity' => $purchase->quantity ?? '',
            'discount' => $purchase->discount ?? '',
            'total' => $purchase->total ?? '',
        ];

        return response()->json(['success' => true, 'data' => $data]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()]);
    }
}

public function UpdateDetails(Request $request,$id)
{
    try {
        $validatedData = $request->validate([
            'product_id' => 'required|numeric',
            'unit_price' => 'required|numeric',
            'quantity' => 'required|numeric',
            'discount' => 'required|numeric',
            'total' => 'required|numeric',
        ]);

        $Purchase = ProductSalePurchase::updateOrCreate(
            ['id' => $id],
            $validatedData
        );

        $Purchase->load('product');

        return response()->json(['success' => true, 'message' => 'Livestock purchase saved successfully', 'data' => $Purchase], 200);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Error saving livestock purchase', 'error' => $e->getMessage()], 500);
    }

}
public function finalUpdate(Request $request,$id)
{
    try {
        $purchaseRecord = ProductSalePurchase::find($id);

        if (!$purchaseRecord) {
            return response()->json(['success' => false, 'message' => 'No records found to update']);
        }
        $purchaseRecord->update([
            'client_id' => $request->client_id,
            'purchase_date' => $request->purchase_date,
            'note' => $request->note,
        ]);

        return response()->json(['success' => true, 'message' => 'Record Updated Successfully']);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Error updating record: ' . $e->getMessage()]);
    }
}
Public function CreateStock()
{
    return view('production::assignproductlist.create_stock');
}

public function AddStock(Request $request)
{
    $request->validate([
        'production_quantity'=>'required|numeric',
        'date'=>'required|date',
        'description'=>'required|string'
    ]);
   $stock=new ProductionStock;
   $stock->assignproduct_id=$request->assignproduct_id;
   $stock->production_quantity=$request->production_quantity;
   $stock->date=$request->date;
   $stock->description=$request->description;
   $stock->save();
   $notification=array(
             'message'=>'Stock Record Added Successfuly ',
             'alert-type'=>'success'
   );
   return back()->with($notification);
}

public function StockDetail($id)
{

  $stock=ProductionStock::find($id);
 return view('production::assignproductlist.stock_detail',compact('stock'));
}
public function DeleteStockDetail($id)
{
    $stock=ProductionStock::find($id);
    // $stock->update(['production_quantity'=>'']);
    $stock->delete();
    $notification=array(
                'message'=>'Stock detail deleted successfuly..!',
                'alert-type'=>'danger'
    );
    return back()->with($notification);
}
}

<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Client\Models\Client;
use Modules\Production\Models\AssignProduct;
use Modules\Production\Models\Product;
use Modules\Production\Models\ProductionCategory;
use Modules\Production\Models\ProductionStock;
use Modules\Production\Models\ProductionWaste;
use Modules\Production\Models\ProductSalePurchase;
use Modules\Setting\Models\Unit;
use Modules\Shed\Models\Shed;
use Modules\Shed\Models\ShedAssign;

class ProductionListController extends Controller
{

    public function index()
    {
        return view('production::index');
    }
    public function AllList()
    {
        $product = Product::all();
        $assign = AssignProduct::all();
        foreach ($assign as $item) {
            $item->instock = ProductionStock::where('product_id', $item->product_id)->sum('production_quantity');
            $item->totalwaste = ProductionWaste::where('product_id', $item->product_id)->sum('wasted_quantity');
            $item->total = $item->instock - $item->totalwaste;
            $item->quantity = $item->total;
        }
        return view('production::productionlist.all_productionlist', compact('product', 'assign'));
    }

    public function create()
    {
        $categories = ProductionCategory::latest()->get();
        $units = Unit::latest()->get();

        return view('production::productionlist.add_product', compact('categories', 'units'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'productioncategory_id' => 'required|exists:production_categories,id',
                'unit_id' => 'required|exists:units,id',
                'name' => 'required|string',
                'selling_price' => 'required|numeric',
                'description' => 'nullable|string',
            ]);

            $product = new Product;
            $product->owner_id = session('current_restaurant_id');
            $product->productioncategory_id = $request->productioncategory_id;
            $product->unit_id = $request->unit_id;
            $product->name = $request->name;
            $product->selling_price = $request->selling_price;
            $product->description = $request->description;
            $product->save();

            $notify = [
                'message' => 'Product added successfully!',
                'alert-type' => 'success'
            ];
            return redirect()->route('productionlist.alllist')->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error adding product: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->route('productionlist.alllist')->with($notify);
        }
    }

    public function show($id)
    {
        return view('production::show');
    }

    public function edit($id)
    {
        $category = ProductionCategory::all();
        $unit = Unit::all();
        $product = Product::find($id);
        return view('production::productionlist.edit', compact('category', 'unit', 'product'));
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'productioncategory_id' => 'required|exists:production_categories,id',
                'unit_id' => 'required|exists:units,id',
                'name' => 'required|string',
                'selling_price' => 'required|numeric',
                'description' => 'nullable|string',
            ]);

            $product = Product::find($id);
            if (!$product) {
                // Handle case where the product is not found
                $notify = [
                    'message' => 'Product not found!',
                    'alert-type' => 'error'
                ];
                return redirect()->route('productionlist.alllist')->with($notify);
            }

            $product->productioncategory_id = $request->productioncategory_id;
            $product->unit_id = $request->unit_id;
            $product->name = $request->name;
            $product->selling_price = $request->selling_price;
            $product->description = $request->description;
            $product->save();

            $notify = [
                'message' => 'Product updated successfully!',
                'alert-type' => 'success'
            ];
            return redirect()->route('productionlist.alllist')->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error updating product: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->route('productionlist.alllist')->with($notify);
        }
    }

    public function destroy($id)
    {
        try {
            $product = Product::find($id);

            if (!$product) {
                // Handle case where the product is not found
                $notify = [
                    'message' => 'Product not found!',
                    'alert-type' => 'error'
                ];
                return redirect()->back()->with($notify);
            }

            $product->delete();

            $notify = [
                'message' => 'Product deleted successfully!',
                'alert-type' => 'success'
            ];
            return redirect()->back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error deleting product: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notify);
        }
    }

    public function AssignProduct($id)
    {
        $assign = ShedAssign::all();
        $shed = Shed::all();
        $product = Product::find($id);
        return view('production::productionlist.assign_product', compact('product', 'shed', 'assign'));
    }
    public function ProductDetail($id)
    {
        $product = Product::find($id);
        return view('production::productionlist.details', compact('product'));
    }

    public function fetchBatchTitles(Request $request)
    {
        $shedId = $request->input('shed_id');

        $batches = ShedAssign::where('shed_id', $shedId)->pluck('batch_title', 'id');

        return response()->json(['batches' => $batches]);
    }
    public function AddAssignProduct(Request $request)
    {
        try {
            $assign = new AssignProduct;
            $assign->owner_id = session('current_restaurant_id');
            $assign->Product_id = $request->product_id;
            $assign->shedassign_id = $request->shedassign_id;
            $assign->description = $request->description;
            $assign->save();

            $notify = [
                'message' => 'Product assigned successfully!',
                'alert-type' => 'success'
            ];
            return redirect()->route('productionlist.alllist')->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error assigning product: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->route('productionlist.alllist')->with($notify);
        }
    }

    public function ProductSale()
    {

        $client = Client::all();
        $product = Product::all();
        return view('production::productionlist.create_product_sale', compact('product', 'client'));
    }
    public function PurchaseProductSale(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'product_id' => 'required|numeric',
                'unit_price' => 'required|numeric',
                'quantity' => 'required|numeric',
                'discount' => 'required|numeric',
                'total' => 'required|numeric',
            ]);

            $validatedData['owner_id'] = session('current_restaurant_id');
            $ProductSalePurchase = ProductSalePurchase::create($validatedData);
            $ProductSalePurchase->load('product');
            return response()->json(['success' => true, 'message' => 'Product purchase saved successfully', 'data' => $ProductSalePurchase], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error saving Product Sale purchase', 'error' => $e->getMessage()], 500);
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

        $purchase = ProductSalePurchase::with('client')->get();
        return view('production::assignproductlist.show', compact('purchase'));
    }
    public function ViewProductList($id)
    {
        $purchase = ProductSalePurchase::find($id);
        return view('production::assignproductlist.viewdetail', compact('purchase'));
    }
    public function DeleteProductList($id)
    {
        $purchase = ProductSalePurchase::find($id);
        $purchase->delete();
        return back()->with('message', 'Data Deleted Successfully!');
    }
    public function Invoice($id)
    {
        $purchase = ProductSalePurchase::find($id);
        return view('production::assignproductlist.invoice', compact('purchase'));
    }
    public function EditProductList($id)
    {
        $product = Product::latest()->get();
        $client = Client::latest()->get();
        $purchase = ProductSalePurchase::find($id);
        return view('production::assignproductlist.edit', compact('purchase', 'client', 'product'));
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

    public function UpdateDetails(Request $request, $id)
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
    public function finalUpdate(Request $request, $id)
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
    public function CreateStock()
    {
        return view('production::assignproductlist.create_stock');
    }

    public function AddStock(Request $request)
    {
        try {
            $request->validate([
                'production_quantity' => 'required|numeric',
                'date' => 'required|date',
                'description' => 'required|string'
            ]);

            $stock = new ProductionStock;
            $stock->owner_id = session('current_restaurant_id');
            $stock->assignproduct_id = $request->assignproduct_id;
            $stock->product_id = $request->product_id;
            $stock->production_quantity = $request->production_quantity;
            $stock->date = $request->date;
            $stock->description = $request->description;
            $stock->save();

            $notify = [
                'message' => 'Stock production added successfully!',
                'alert-type' => 'success'
            ];
            return back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error adding stock production: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return back()->with($notify);
        }
    }

    public function StockDetail($id)
    {

        $assign = AssignProduct::find($id);
        $stock = ProductionStock::where('product_id', $assign->product_id)->get();
        return view('production::assignproductlist.stock_detail', compact('assign', 'stock'));
    }

    public function EditStockDetail($stock_id, $assign_id)
    {
        $stock = ProductionStock::find($stock_id);
        return view('production::assignproductlist.edit_stock_detail', compact('stock', 'assign_id'));
    }
    public function DeleteStockDetail($id)
    {
        try {
            $stock = ProductionStock::find($id);

            if (!$stock) {
                $notify = [
                    'message' => 'Stock production not found!',
                    'alert-type' => 'error'
                ];
                return redirect()->back()->with($notify);
            }

            $stock->delete();

            $notify = [
                'message' => 'Stock production deleted successfully!',
                'alert-type' => 'success'
            ];
            return redirect()->back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error deleting stock production: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notify);
        }
    }

    public function UpdateStock(Request $request, $stock_id, $assign_id)
    {
        try {
            $stock = ProductionStock::find($stock_id);

            if (!$stock) {
                $notify = [
                    'message' => 'Stock production not found!',
                    'alert-type' => 'error'
                ];
                return redirect()->back()->with($notify);
            }

            $stock->production_quantity = $request->production_quantity;
            $stock->date = $request->date;
            $stock->description = $request->description;
            $stock->save();

            $notify = [
                'message' => 'Stock production updated successfully!',
                'alert-type' => 'success'
            ];
            return redirect()->route('productionlist.stockdetail', ['id' => $assign_id])->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error updating stock production: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notify);
        }
    }

    public function AddWaste(Request $request)
    {
        try {
            $request->validate([
                'wasted_quantity' => 'required|integer',
                'wasted_date' => 'required|date',
                'note' => 'required|string'
            ]);

            $waste = new ProductionWaste;
            $waste->owner_id = session('current_restaurant_id');
            $waste->assignproduct_id = $request->assignproduct_id;
            $waste->product_id = $request->product_id;
            $waste->wasted_quantity = $request->wasted_quantity;
            $waste->wasted_date = $request->wasted_date;
            $waste->note = $request->note;
            $waste->save();

            $notify = [
                'message' => 'Production waste added successfully!',
                'alert-type' => 'success'
            ];
            return back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error adding production waste: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return back()->with($notify);
        }
    }

    public function WasteDetail($id)
    {
        $assign = AssignProduct::find($id);
        $waste = ProductionWaste::where('product_id', $assign->product_id)->get();
        return view('production::assignproductlist.waste_detail', compact('assign', 'waste'));
    }
    public function EditDetail($waste_id, $assign_id)
    {
        $waste = productionWaste::find($waste_id);
        $instock = ProductionStock::where('product_id', $waste->product_id)->sum('production_quantity');
        $totalwaste = ProductionWaste::where('product_id', $waste->product_id)->sum('wasted_quantity');
        $total = $instock - $totalwaste;
        $waste->quantity = $total;
        return view('production::assignproductlist.edit_waste_detail', compact('waste', 'assign_id'));
    }
    public function UpdateDetail(Request $request, $waste_id, $assign_id)
    {
        try {
            $waste = ProductionWaste::find($waste_id);
            $waste->wasted_quantity = $request->wasted_quantity;
            $waste->wasted_date = $request->wasted_date;
            $waste->note = $request->note;
            $waste->save();

            $notify = [
                'message' => 'Production waste updated successfully!',
                'alert-type' => 'success'
            ];
            return redirect()->route('productionlist.wastedetail', ['id' => $assign_id])->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error updating production waste: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return back()->with($notify);
        }
    }


    public function DeleteWasteDetail($id)
    {
        try {
            $waste = ProductionWaste::find($id);
            if (!$waste) {
                $notify = [
                    'message' => 'Production waste not found!',
                    'alert-type' => 'error'
                ];
                return back()->with($notify);
            }

            $waste->delete();

            $notify = [
                'message' => 'Production waste deleted successfully!',
                'alert-type' => 'success'
            ];
            return back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error deleting production waste: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return back()->with($notify);
        }
    }

}

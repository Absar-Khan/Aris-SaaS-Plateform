<?php

namespace Modules\FoodHistory\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\FoodHistory\Models\FoodList;
use Modules\FoodHistory\Models\FoodWaste;
use Modules\FoodHistory\Models\AssignBatch;
use Modules\FoodHistory\Models\FoodPurchase;
use Modules\Setting\Models\LiveStockSetting;
use Modules\FoodHistory\Models\FoodDistribute;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class FoodStockController extends Controller
{
    public function index()
    {
        $food = FoodPurchase::select('foodlist_id')
            ->selectRaw('COUNT(foodlist_id) as food_count')
            ->selectRaw('SUM(quantity) as total_assigned_quantity')
            ->groupBy('foodlist_id')
            ->with(['distributes', 'foodwastes'])
            ->get();
        return view('food-history::foodstocklist.index', compact('food'));
    }

    public function create()
    {
        $food = FoodList::all();
        $supplier = Supplier::all();
        return view('food-history::foodstocklist.create', compact('food', 'supplier'));
    }

    public function edit($id)
    {
        $supplier = Supplier::all();
        $foodlist = FoodList::all();
        $food = FoodPurchase::find($id);
        return view('food-history::foodstocklist.edit', compact('food', 'supplier', 'foodlist'));
    }

    public function destroy($id)
    {
        try {
            $food = FoodPurchase::findOrFail($id);
            $food->delete();

            $notify = [
                'message' => 'Record Deleted Successfully!',
                'alert-type' => 'danger'
            ];

            return back()->with($notify);
        } catch (ModelNotFoundException $e) {
            $notify = [
                'message' => 'Record not found',
                'alert-type' => 'error'
            ];

            return back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error deleting record: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return back()->with($notify);
        }
    }

    public function DistributeFood($id)
    {
        $dataBatches = AssignBatch::where('foodlist_id', $id)->get();
        return view('food-history::foodstocklist.distribute', compact('dataBatches'));
    }
    public function AddDistributeFood(Request $request)
    {
        dd($request->all());
        try {
            $request->validate([
                'distribute_date' => 'required|date',
                'batch_id.*' => 'required|exists:assign_batches,id',
                'foodlist_id' => 'required|exists:food_lists,id',
                'demand.*' => 'required|numeric|min:0',
                'distribute.*' => 'required|numeric|min:0',
                'note.*' => 'required|string',
            ]);

            $distribute_date = $request->distribute_date;
            $foodlist_id = $request->foodlist_id;

            $batch_ids = $request->batch_id;
            $demands = $request->demand;
            $distributes = $request->distribute;
            $notes = $request->note;

            foreach ($batch_ids as $index => $batch_id) {
                $demand = $demands[$index];
                $distribute = $distributes[$index];
                $note = $notes[$index];

                // Save distribution details in FoodDistribute
                $foodDistribute = new FoodDistribute();
                $foodDistribute->owner_id = session('current_restaurant_id');
                $foodDistribute->assignbatch_id = $batch_id;
                $foodDistribute->foodlist_id = $foodlist_id;
                $foodDistribute->distribute_date = $distribute_date;
                $foodDistribute->distribute_quantity = $distribute;
                $foodDistribute->note = $note;
                $foodDistribute->save();

                // Update AssignBatch with remaining quantity
                $assignBatch = AssignBatch::find($batch_id);
                $remainingQuantity = $demand - $distribute;
                $assignBatch->instock_quantity = $remainingQuantity;
                $assignBatch->save();
            }

            $notify = [
                'message' => 'Food Distributed Successfully!',
                'alert-type' => 'success'
            ];

            return redirect()->route('stock.index')->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error distributing food: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return redirect()->route('stock.index')->with($notify);
        }
        // try {
        //     $request->validate([
        //         'assignbatch_id' => 'required|array',
        //         'foodlist_id' => 'required|array',
        //         'distribute.*' => 'required|numeric|min:0',
        //         'note.*' => 'required|string',
        //         'distribute_date' => 'required|date',
        //     ]);

        //     $assignbatch_ids = $request->assignbatch_id;
        //     $foodlist_ids = $request->foodlist_id;
        //     $distributeValues = $request->distribute;
        //     $noteValues = $request->note;
        //     $date = $request->distribute_date;

        //     foreach ($assignbatch_ids as $index => $assignbatch_id) {
        //         $assignbatch = AssignBatch::find($assignbatch_id);

        //         // Validate that the remaining quantity is not negative
        //         if ($distributeValues[$index] > $assignbatch->demand) {
        //             throw new \Exception('Distribute quantity cannot be greater than demand.');
        //         }

        //         $demandQuantity = $assignbatch->demand;
        //         $remainingQuantity = $demandQuantity - $distributeValues[$index];

        //         // Update instock_quantity before saving FoodDistribute
        //         $assignbatch->instock_quantity = $remainingQuantity;
        //         $assignbatch->save();

        //         $distribute = new FoodDistribute;
        //         $distribute->owner_id = session('current_restaurant_id');
        //         $distribute->assignbatch_id = $assignbatch_id;
        //         $distribute->foodlist_id = $foodlist_ids[$index];
        //         $distribute->distribute_quantity = $distributeValues[$index];
        //         $distribute->distribute_date = $date;
        //         $distribute->note = $noteValues[$index];
        //         $distribute->save();
        //     }

        //     $notify = [
        //         'message' => 'Food Distributed Successfully!',
        //         'alert-type' => 'success'
        //     ];

        //     return redirect()->route('stock.index')->with($notify);
        // } catch (\Exception $e) {
        //     $notify = [
        //         'message' => 'Error distributing food: ' . $e->getMessage(),
        //         'alert-type' => 'error'
        //     ];

        //     return redirect()->route('stock.index')->with($notify);
        // }
    }



    public function FoodDistributeReport($id)
    {
        $distribute = FoodDistribute::where('foodlist_id', $id)->get();
        return view('food-history::foodstocklist.distribute_report', compact('distribute'));
    }

    public function EditDistributeReport($id)
    {

        $FindId = FoodDistribute::findOrFail($id);
        $distribute = FoodDistribute::where('foodlist_id', $FindId->foodlist_id)->get();
        return view('food-history::foodstocklist.edit_distribute_report', compact('distribute'));
    }


    public function createFoodwasted($foodlist_id)
    {
        $foodPurchase = FoodPurchase::where('foodlist_id', $foodlist_id)->get();

        $totalQuantityPurchased = FoodPurchase::where('foodlist_id', $foodlist_id)
            ->sum('quantity');

        $distributedQuantity = DB::table('food_distributes')
            ->where('foodlist_id', $foodlist_id)
            ->sum('distribute_quantity');

        // Calculate wasted quantity
        $wastedQuantity = DB::table('food_wastes')
            ->where('foodlist_id', $foodlist_id)
            ->sum('wasted_quantity');

        // Calculate available quantity
        $availableQuantity = $totalQuantityPurchased - $distributedQuantity - $wastedQuantity;

        return view('food-history::foodstocklist.create_wasted_food', compact('totalQuantityPurchased', 'distributedQuantity', 'wastedQuantity', 'availableQuantity', 'foodPurchase'));
    }



    public function FoodwastedReport($foodlist_id)
    {
        $foodwaste = Foodwaste::where('foodlist_id', $foodlist_id)->get();
        return view('food-history::foodstocklist.wasted_report', compact('foodwaste'));
    }

    public function EditFoodwastedReport($foodwaste_id, $purchase_id)
    {
        $waste = FoodWaste::find($foodwaste_id);
        return view('food-history::foodstocklist.edit_wasted_report', compact('waste', 'purchase_id'));
    }

    public function UpdateFoodwastedReport(Request $request, $foodwaste_id, $purchase_id)
    {
        try {
            $request->validate([
                'wasted_quantity' => 'required|integer',
                'note' => 'required|string'
            ]);

            $waste = FoodWaste::find($foodwaste_id);
            if (!$waste) {
                $notify = [
                    'message' => 'Food Waste Report not found',
                    'alert-type' => 'error'
                ];
                return redirect()->back()->with($notify);
            }

            $waste->foodpurchase_id = $request->foodpurchase_id;
            $waste->foodlist_id = $request->foodlist_id;
            $waste->wasted_quantity = $request->wasted_quantity;
            $waste->note = $request->note;
            $waste->save();

            $notify = [
                'message' => 'Food Wasted Report Updated Successfully!',
                'alert-type' => 'success'
            ];
            return redirect()->route('stock.wastedreport', ['id' => $purchase_id])->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error updating food wasted report: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notify);
        }
    }

    public function DeleteFoodwastedReport($id)
    {
        try {
            $waste = FoodWaste::find($id);
            if (!$waste) {
                $notify = [
                    'message' => 'Food Waste Report not found',
                    'alert-type' => 'error'
                ];
                return redirect()->back()->with($notify);
            }

            $waste->delete();

            $notify = [
                'message' => 'Food Wasted Report Deleted Successfully!',
                'alert-type' => 'success'
            ];
            return back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error deleting food wasted report: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notify);
        }
    }

    public function DeleteDistributeReport($foodlist_id)
    {
        try {
            // Get the distribute records based on foodlist_id
            $deleteDistribute = FoodDistribute::where('foodlist_id', $foodlist_id)->get();

            // Check if any records are found
            if ($deleteDistribute->isEmpty()) {
                $notify = [
                    'message' => 'Food Distribute Report not found',
                    'alert-type' => 'error'
                ];
                return redirect()->back()->with($notify);
            }

            // Loop through each deleted distribute record
            foreach ($deleteDistribute as $distribute) {
                // Retrieve the related assign_batch record
                $assignBatch = $distribute->assignbatch;

                // Add distribute_quantity back to instock_quantity
                $assignBatch->instock_quantity += $distribute->distribute_quantity;

                // Save the updated assign_batch record
                $assignBatch->save();
            }

            // Delete all found distribute records
            $deleteDistribute->each->delete();

            $notify = [
                'message' => 'Food Wasted Report Deleted Successfully!',
                'alert-type' => 'success'
            ];
            return back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error deleting food wasted report: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notify);
        }
    }

    public function AddFoodwasted(Request $request)
    {
        try {
            $request->validate([
                'wasted_quantity' => 'required|integer',
                'note' => 'required|string'
            ]);

            $wasted = new FoodWaste;
            $wasted->owner_id = session('current_restaurant_id');
            $wasted->foodpurchase_id = $request->foodpurchase_id;
            $wasted->foodlist_id = $request->foodlist_id;
            $wasted->wasted_quantity = $request->wasted_quantity;
            $wasted->note = $request->note;
            $wasted->save();

            $notify = [
                'message' => 'Food Wasted Quantity Added Successfully!',
                'alert-type' => 'success'
            ];
            return redirect()->route('stock.index')->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error adding food wasted quantity: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->route('stock.index')->with($notify);
        }
    }

    public function PurchaseList()
    {
        $food = FoodPurchase::all();
        return view('food-history::foodstocklist.food_purchase_list', compact('food'));
    }

    public function Invoice($id)
    {
        $foodPurchaseInvoice = FoodPurchase::find($id);
        $setting = LiveStockSetting::first();
        return view('food-history::foodstocklist.invoice', compact('foodPurchaseInvoice', 'setting'));
    }
    public function FoodPurchase(Request $request)
    { {
            try {
                $validatedData = $request->validate([
                    'foodlist_id' => 'required|numeric',
                    'unit_price' => 'required|numeric',
                    'quantity' => 'required|numeric',
                    'discount' => 'required|numeric',
                    'total' => 'required|numeric',
                ]);
                $validatedData['owner_id'] = session('current_restaurant_id');
                $foodPurchase = FoodPurchase::create($validatedData);
                $foodPurchase->load('foodlist');
                return response()->json(['success' => true, 'message' => 'Food purchase saved successfully', 'data' => $foodPurchase], 200);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => 'Error saving Food purchase', 'error' => $e->getMessage()], 500);
            }
        }
    }
    public function DeleteFoodPurchase($id)
    {
        try {
            $product = FoodPurchase::findOrFail($id);

            $product->delete();

            return response()->json(['success' => true, 'message' => 'Food purchase record deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to delete Food purchase record']);
        }
    }
    public function FinalFoodPurchase(Request $request)
    {
        try {
            $lastRecord = FoodPurchase::latest()->first();
            $updateRecord = FoodPurchase::find($lastRecord->id);
            $updateRecord->supplier_id = $request->supplier_id;
            $updateRecord->purchase_date = $request->purchase_date;
            $updateRecord->note = $request->note;

            $updateRecord->update();

            return response()->json(['success' => true, 'message' => 'Record Saved Successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error saving record: ' . $e->getMessage()]);
        }

    }

    public function getDetails($id)
    {
        try {
            $purchase = FoodPurchase::with('foodlist')->findOrFail($id);
            $data = [
                'id' => $purchase->id,
                'name' => $purchase->foodlist->name ?? '',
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
                'foodlist_id' => 'required|numeric',
                'unit_price' => 'required|numeric',
                'quantity' => 'required|numeric',
                'discount' => 'required|numeric',
                'total' => 'required|numeric',
            ]);

            $Purchase = FoodPurchase::updateOrCreate(
                ['id' => $id],
                $validatedData
            );

            $Purchase->load('foodlist');

            return response()->json(['success' => true, 'message' => 'Food purchase saved successfully', 'data' => $Purchase], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error saving Food purchase', 'error' => $e->getMessage()], 500);
        }

    }

    public function finalUpdate(Request $request, $id)
    {
        try {
            $purchaseRecord = FoodPurchase::find($id);

            if (!$purchaseRecord) {
                return response()->json(['success' => false, 'message' => 'No records found to update']);
            }
            $purchaseRecord->update([
                'supplier_id' => $request->supplier_id,
                'purchase_date' => $request->purchase_date,
                'note' => $request->note,
            ]);

            return response()->json(['success' => true, 'message' => 'Record Updated Successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error updating record: ' . $e->getMessage()]);
        }
    }
}

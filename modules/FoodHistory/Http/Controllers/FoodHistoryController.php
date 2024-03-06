<?php

namespace Modules\FoodHistory\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Shed\Models\Shed;
use Modules\Setting\Models\Unit;
use Illuminate\Routing\Controller;
use Modules\Shed\Models\ShedAssign;
use Modules\FoodHistory\Models\FoodList;
use Modules\FoodHistory\Models\AssignBatch;
use Modules\FoodHistory\Models\FoodDistribute;
use Modules\FoodHistory\Models\FoodPurchase;
use Modules\FoodHistory\Models\FoodWaste;

class FoodHistoryController extends Controller
{

    public function index()
    {
        $list = FoodList::all();
        foreach ($list as $item) {
            $item->assignBatchesCount = $item->assignbatch()->count();
        }
        $unit = Unit::all();
        return view('food-history::index', compact('unit', 'list'));
    }


    public function create()
    {
        return view('food-history::foodlist.create');
    }


    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'unit_id' => 'required|exists:units,id',
                'name' => 'required|string',
                'description' => 'nullable|string',
            ]);

            $food = new FoodList;
            $food->owner_id = session('current_restaurant_id');
            $food->unit_id = $validatedData['unit_id'];
            $food->name = $validatedData['name'];
            $food->description = $validatedData['description'];
            $food->save();

            $notify = [
                'message' => 'Food Added Successfully!',
                'alert-type' => 'success'
            ];
            return back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error adding food: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return back()->with($notify);
        }
    }


    public function show($id)
    {
        return view('food-history::show');
    }


    public function edit($id)
    {

        $unit = Unit::all();
        $food = FoodList::find($id);
        return view('food-history::foodlist.edit', compact('food', 'unit'));
    }

    public function update(Request $request, $id)
    {
        try {
            $validatedData = $request->validate([
                'unit_id' => 'required|exists:units,id',
                'name' => 'required|string',
                'description' => 'nullable|string',
            ]);

            $food = FoodList::find($id);
            if (!$food) {
                return redirect()->route('food.index')->with(['error' => 'Food not found']);
            }

            $food->unit_id = $validatedData['unit_id'];
            $food->name = $validatedData['name'];
            $food->description = $validatedData['description'];
            $food->save();

            $notify = [
                'message' => 'Food Updated Successfully!',
                'alert-type' => 'success'
            ];
            return redirect()->route('food.index')->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error updating food: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->route('food.index')->with($notify);
        }
    }


    public function destroy($id)
    {
        $food = FoodList::find($id);
        $food->delete();
        $notify = array(
            'message' => 'Food Deleted Successfully.!',
            'alert-type' => 'danger'
        );
        return back()->with($notify);
    }

    public function CreateBatch($id)
    {
        $shed = Shed::all();
        $food = Foodlist::find($id);
        return view('food-history::foodlist.create_assignbatch', compact('food', 'shed'));
    }

    public function fetchBatchTitles(Request $request)
    {
        $shedId = $request->input('shed_id');

        $batches = ShedAssign::where('shed_id', $shedId)->pluck('batch_title', 'id');

        return response()->json(['batches' => $batches]);
    }
    public function AddBatch(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'foodlist_id' => 'required|exists:food_lists,id',
                'shedassign_id' => 'required|exists:assign_sheds,id',
                'demand' => 'required|integer',
                'description' => 'required|string'
            ]);

            $batch = new AssignBatch;
            $batch->owner_id = session('current_restaurant_id');
            $batch->foodlist_id = $validatedData['foodlist_id'];
            $batch->shedassign_id = $validatedData['shedassign_id'];
            $batch->demand = $validatedData['demand'];
            $batch->instock_quantity = $validatedData['demand'];
            $batch->description = $validatedData['description'];
            $batch->save();

            $notify = [
                'message' => 'Batch Assigned Successfully!',
                'alert-type' => 'success'
            ];
            return redirect()->route('food.index')->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error assigning batch: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->route('food.index')->with($notify);
        }
    }


    public function FoodDetail($id)
    {
        $food = FoodList::find($id);
        $batch = AssignBatch::where('foodlist_id', $id)->get();
        $foodpurchase = FoodPurchase::where('foodlist_id', $id)->get();

        foreach ($foodpurchase as $item) {
            $item->distributed = FoodDistribute::where('foodlist_id', $id)->sum('distribute_quantity');
            $item->wasted = FoodWaste::where('foodlist_id', $id)->sum('wasted_quantity');
            $item->instock = $item->total - $item->distributed - $item->wasted;
        }

        return view('food-history::foodlist.fooddetail', compact('food', 'batch', 'foodpurchase'));
    }
    public function EditBatch($id)
    {
        $shed = Shed::all();
        $assign = ShedAssign::all();
        $batch = AssignBatch::find($id);
        return view('food-history::foodlist.edit_assignbatch', compact('batch', 'assign', 'shed'));
    }
    public function finalfetchBatchTitles(Request $request)
    {
        $shedId = $request->input('shed_id');

        $batches = ShedAssign::where('shed_id', $shedId)->pluck('batch_title', 'id');

        return response()->json(['batches' => $batches]);
    }

    public function UpdateBatch(Request $request, $id)
    {
        try {
            $request->validate([
                'shedassign_id' => 'required|exists:assign_sheds,id',
                'demand' => 'required|integer',
                'description' => 'required|string'
            ]);

            $batch = AssignBatch::find($id);
            if (!$batch) {
                $notify = [
                    'message' => 'Batch not found',
                    'alert-type' => 'error'
                ];
                return redirect()->route('food.index')->with($notify);
            }

            $batch->shedassign_id = $request->shedassign_id;
            $batch->demand = $request->demand;
            $batch->description = $request->description;
            $batch->save();

            $notify = [
                'message' => 'Batch Updated Successfully!',
                'alert-type' => 'success'
            ];
            return redirect()->route('food.detail', ['id' => $batch->foodlist_id])->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error updating batch: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->route('food.index')->with($notify);
        }
    }

    public function DeleteBatch($id)
    {
        $batch = AssignBatch::find($id);

        if ($batch) {
            $batch->delete();
            $notify = [
                'message' => 'Batch Assign Deleted Successfully!',
                'alert-type' => 'danger'
            ];
        } else {
            $notify = [
                'message' => 'Batch not found',
                'alert-type' => 'error'
            ];
        }

        return back()->with($notify);
    }
}

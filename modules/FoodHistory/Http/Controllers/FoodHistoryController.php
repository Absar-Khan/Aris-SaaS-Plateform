<?php

namespace Modules\FoodHistory\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Food\Models\FoodList as ModelsFoodList;
use Modules\FoodHistory\Models\Assignbatch;
use Modules\FoodHistory\Models\AssignBatch as ModelsAssignBatch;
use Modules\FoodHistory\Models\FoodDistribute;
use Modules\FoodHistory\Models\FoodList;
use Modules\FoodHistory\Models\FoodPurchase;
use Modules\FoodHistory\Models\FoodWaste;
use Modules\Setting\Models\Unit;
use Modules\Shed\Models\Shed;
use Modules\Shed\Models\ShedAssign;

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
        $request->validate([
            'name' => 'required|string'
        ]);
        $food = new FoodList;
        $food->unit_id = $request->unit_id;
        $food->name = $request->name;
        $food->description = $request->description;
        $food->save();
        $notify = array(
            'message' => 'Food Added Successfully.!',
            'alert-type' => 'success'
        );
        return back()->with($notify);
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

        $food = FoodList::find($id);
        $food->unit_id = $request->unit_id;
        $food->name = $request->name;
        $food->description = $request->description;
        $food->save();
        $notify = array(
            'message' => 'Food Updated Successfully.!',
            'alert-type' => 'success'
        );
        return redirect()->route('food.index')->with($notify);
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

        $request->validate([
            'demand' => 'required|integer',
            'description' => 'required|string'
        ]);
        $batch = new AssignBatch;
        $batch->foodlist_id = $request->foodlist_id;
        $batch->shedassign_id = $request->shedassign_id;
        $batch->demand = $request->demand;
        $batch->description = $request->description;
        $batch->save();
        $notify = array(
            'message' => 'Batch Assign Successfully..!',
            'alert-type' => 'success'
        );
        return redirect()->route('food.index')->with($notify);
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
        $batch = AssignBatch::find($id);
        $batch->shedassign_id = $request->shedassign_id;
        $batch->demand = $request->demand;
        $batch->description = $request->description;
        $batch->save();
        $notify = array(
            'message' => 'Batch Assign Updated Successfully..!',
            'alert-type' => 'success'
        );
        return redirect()->route('food.detail', ['id' => $batch->foodlist_id])->with($notify);
    }

    public function DeleteBatch($id)
    {
        $batch = AssignBatch::find($id);
        $batch->delete();
        $notify = array(
            'message' => 'Batch Assign Deleted Successfully..!',
            'alert-type' => 'danger'
        );
        return back()->with($notify);
    }
}

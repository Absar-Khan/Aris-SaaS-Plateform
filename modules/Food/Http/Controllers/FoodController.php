<?php

namespace Modules\Food\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Shed\Models\Shed;
use Modules\Setting\Models\Unit;
use Modules\Food\Models\FoodList;
use Illuminate\Routing\Controller;
use Modules\Food\Models\AssignBatch;
use Modules\Food\Models\FoodPurchase;
use Modules\Food\Models\FoodSalePurchase;
use Modules\Shed\Models\ShedAssign;

class FoodController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        return view('food::index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        $foods=FoodList::all();
        $purchase=Unit::all();
        $sheds=Shed::all();
        return view('food::foodlist.create',compact('foods','purchase','sheds'));
    }
    public function view($id)
    {
        $foods=FoodList::find($id);
        $batch=AssignBatch::where('foodlist_id',$foods->id)->get();
        $shed=Shed::all();
        return view('food::foodlist.fooddetail',compact('foods','batch','shed'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $data=new FoodList();
        $data->name=$request->name;
        $data->packet=$request->packet;
        $data->description=$request->description;
        $data->save();
        return redirect()->back();
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('food::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('food::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $food=FoodList::find($id);
        $food->name=$request->name;
        $food->packet=$request->packet;
        $food->description=$request->description;
        $food->save();
        return redirect()->back()->with('success','Data updated!');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        FoodList::destroy($id);
        return redirect()->back();
    }
    public function assignbatch(Request $request){
        // dd($request->shed);
        $batch=FoodList::where('id',$request->id)->first();
        $value=$batch->batch+1;
        $batch->batch=$value;
        $batch->save();
        $data=new AssignBatch();
        $data->foodlist_id=$request->id;
        $data->demand=$request->demand;
        $data->shed_id=$request->shed;
        $data->batch=$request->batch;
        $data->description=$request->description;
        $data->save();
        return redirect()->back()->with('success','Batch Assigned Successfully!');
    }
//     public function getBatches($shedId)
// {
//     $batches = ShedAssign::where('shed_id', $shedId)->pluck('title', 'id');
//     return response()->json($batches);
// }
    public function detailupdate(Request $request,$id){

        $data=AssignBatch::find($id);
        $data->demand=$request->demand;
        // $data->shed_id=$request->shed;
        $data->batch=$request->batch;
        $data->description=$request->description;
        $data->save();
        return redirect()->back()->with('success','Batch Updated Successfully!');
    }
    public function detaildelete($id){
        AssignBatch::destroy($id);
        return redirect()->back()->with('success','Batch Deleted!');
    }
    public function AddFood(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'foodlist_id' => 'required|numeric',
                'unit_price' => 'required|numeric',
                'quantity' => 'required|numeric',
                'discount' => 'required|numeric',
                'total' => 'required|numeric',
            ]);

            $foodPurchase = FoodSalePurchase::create($validatedData);
            $foodPurchase->load('foodlist');
            return response()->json(['success' => true, 'message' => 'Food purchase saved successfully', 'data' => $foodPurchase], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error saving Food purchase', 'error' => $e->getMessage()], 500);
        }
    }
    public function DeleteFood($id){
        try {
            $foodpurchase = FoodSalePurchase::findOrFail($id);

            $foodpurchase->delete();

            return response()->json(['success' => true, 'message' => 'Food purchase record deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to delete Food purchase record']);
        }
    }
    public function FinalFoodPurchase(Request $request){
        try {
            $lastRecord = FoodSalePurchase::latest()->first();
            $updateRecord = FoodSalePurchase::find($lastRecord->id);
            $updateRecord->supplier_id = $request->supplier_id;
            $updateRecord->purchase_date = $request->purchase_date;
            $updateRecord->note = $request->note;

            $updateRecord->update();

            return response()->json(['success' => true, 'message' => 'Record Saved Successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error saving record: ' . $e->getMessage()]);
        }
    }
    public function fetchBatchTitles(Request $request)
    {
        // dd($request->all());
        $shedId = $request->input('shed_id');

        $batches = ShedAssign::where('shed_id', $shedId)->pluck('batch_title', 'id');

        return response()->json(['batches' => $batches]);
    }
}

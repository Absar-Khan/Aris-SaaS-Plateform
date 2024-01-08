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
    public function getBatches($shedId)
{
    $batches = ShedAssign::where('shed_id', $shedId)->pluck('title', 'id');
    return response()->json($batches);
}
    public function detailupdate(Request $request,$id){

        $data=AssignBatch::find($id);
        $data->demand=$request->demand;
        $data->shed=$request->shed;
        $data->batch=$request->batch;
        $data->description=$request->description;
        $data->save();
        return redirect()->back()->with('success','Batch Updated Successfully!');
    }
    public function detaildelete($id){
        AssignBatch::destroy($id);
        return redirect()->back()->with('success','Batch Deleted!');
    }
}

<?php

namespace Modules\Sale\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
<<<<<<< HEAD:modules/Sale/Http/Controllers/Main.php
=======
use Modules\Food\Models\AssignBatch;
use Modules\Food\Models\FoodDistribute;
use Modules\Food\Models\FoodSalePurchase;
>>>>>>> 47a2c1e4976880b891837c87ca84dcf36bf4b19f:modules/Food/Http/Controllers/FoodStockController.php

class Main extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
<<<<<<< HEAD:modules/Sale/Http/Controllers/Main.php
        return view('sale::index');
=======
        return view('food::index');
    }
    public function view($id)
    {
        $food=FoodSalePurchase::find($id);
        $distribute=FoodDistribute::where('foodlist_id',$id)->sum('distribute');
        $fooddistribute=FoodDistribute::where('assign_batch_id',$id)->get();
        return view('food::stock.distributedreport',compact('food','distribute','fooddistribute'));
>>>>>>> 47a2c1e4976880b891837c87ca84dcf36bf4b19f:modules/Food/Http/Controllers/FoodStockController.php
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
<<<<<<< HEAD:modules/Sale/Http/Controllers/Main.php
        return view('sale::create');
=======
        $foodlists=FoodSalePurchase::all();
        $assignbatch=AssignBatch::all();
        return view('food::Stock.create',compact('foodlists','assignbatch'));
>>>>>>> 47a2c1e4976880b891837c87ca84dcf36bf4b19f:modules/Food/Http/Controllers/FoodStockController.php
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function fooddistribute(Request $request)
    {
            $distribute=new FoodDistribute();
            $distribute->assignshed_id=$request->shed_assign;
            $distribute->foodlist_id=$request->food_id;
            $distribute->assign_batch_id=$request->assign_batch;
            $distribute->distribute=$request->distribute;
            $distribute->note=$request->note;
            $distribute->save();
            return redirect()->back();
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('sale::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('sale::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $data=FoodDistribute::find($id);
        $data->distribute=$request->distribute;
        $data->note=$request->note;
        $data->save();
        return redirect()->back()->with('success','Data successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        FoodDistribute::destroy($id);
        return redirect()->back()->with('success','Data Deleted Successfully!');
    }
}

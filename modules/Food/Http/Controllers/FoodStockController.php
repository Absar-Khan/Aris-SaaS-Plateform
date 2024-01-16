<?php

namespace Modules\Food\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Food\Models\FoodList;
use Illuminate\Routing\Controller;
use Modules\Food\Models\AssignBatch;
use Modules\Food\Models\FoodDistribute;
use Modules\Food\Models\FoodSalePurchase;

class FoodStockController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        return view('food::index');
    }
    public function view()
    {
        return view('food::stock.distributedreport');
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        $foodlists=FoodSalePurchase::all();
        $assignbatch=AssignBatch::all();
        return view('food::Stock.create',compact('foodlists','assignbatch'));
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
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        //
    }
}

<?php

namespace Modules\FoodHistory\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\FoodHistory\Models\FoodList;
use Modules\Setting\Models\Unit;

class FoodHistoryController extends Controller
{

    public function index()
    {
        $unit=Unit::all();
        return view('food-history::index',compact('unit'));
    }


    public function create()
    {
        return view('food-history::foodlist.create');
    }


    public function store(Request $request)
    {
          $request->validate([
                'name'=>'required|string'
          ]);
          $food=new FoodList;
          $food->unit_id=$request->unit_id;
          $food->name=$request->name;
          $food->description=$request->description;
          $food->save();
          $notify=array(
                  'message'=>'Food Added Successfully.!',
                  'alert-type'=>'success'
          );
          return back()->with($notify);
    }


    public function show($id)
    {
        return view('food-history::show');
    }


    public function edit($id)
    {
        return view('food-history::edit');
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}

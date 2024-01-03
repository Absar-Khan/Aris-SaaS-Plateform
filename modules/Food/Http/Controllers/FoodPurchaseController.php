<?php

namespace Modules\Food\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Food\Models\FoodList;
use Illuminate\Routing\Controller;
use Modules\Food\Models\FoodPurchase;
use Modules\Food\Models\FoodSupplier;
use Modules\Supplier\Models\Supplier;

class FoodPurchaseController extends Controller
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
        $suppliers=FoodSupplier::all();
        return view('food::purchase.create',compact('suppliers'));
    }
    public function view()
    {
        $foodlists=FoodList::all();
        $food=FoodPurchase::all();
        $suppliers=Supplier::all();
        return view('food::purchase.newpurchase',compact('foodlists','food','suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $data=new FoodPurchase();
        $data->foodlist_id=$request->foodlist_id;
        $data->unit_price=$request->unit_price;
        $data->quantity=$request->quantity;
        $data->discount=$request->discount;
        $data->total=$request->total;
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
        $food=FoodPurchase::all();
        $foodlists=FoodList::all();
        $suppliers=Supplier::all();
        $foodsupplier=FoodSupplier::find($id);
        return view('food::purchase.edit',compact('suppliers','foodlists','food','foodsupplier'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $data=FoodPurchase::find($id);
        // $data->foodlist_id=$request->foodlist_id;
        $data->unit_price=$request->unit_price;
        $data->quantity=$request->quantity;
        $data->discount=$request->discount;
        $data->total=$request->total;
        $data->save();
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        FoodPurchase::destroy($id);
        return redirect()->back()->with('danger','Data deleted Successfully!');
    }
    public function createsupplier(Request $request){
        $data=new FoodSupplier();
        $data->supplier_id=$request->supplier_id;
        $data->date=$request->date;
        $data->sub_total=$request->sub_total;
        $data->paid_by=$request->paid_by;
        $data->ref_no=$request->ref_no;
        $data->description=$request->description;
        $data->note=$request->note;
        $data->save();
        return redirect()->back()->with('success','Payment added Successfully!');
    }
    public function supplierdelete($id){
        FoodSupplier::destroy($id);
        return redirect()->back();
    }
    public function updatesupplier(Request $request,$id){
        $data=FoodSupplier::find($id);
        $data->date=$request->date;
        $data->sub_total=$request->sub_total;
        $data->paid_by=$request->paid_by;
        $data->ref_no=$request->ref_no;
        $data->description=$request->description;
        $data->note=$request->note;
        $data->save();
        return redirect(route('purchase.create'))->with('success','Payment updated Successfully!');
    }

}

<?php

namespace Modules\Payment\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Food\Models\FoodSalePurchase;
use Modules\LivestockPurchase\Models\LivestockPurchase;
use Modules\Supplier\Models\Supplier;
use Modules\Supplier\Models\SupplierPayment;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index($id)
    {
         $sup=Supplier::find($id);
        $totalamount=SupplierPayment::sum('amount');
        $dueamount=SupplierPayment::sum('due_amount');
        $supplierinfo=SupplierPayment::all();
        $count=SupplierPayment::where('supplier_id',$id)->count('amount');
        return view('payment::supplier.create',compact('sup','totalamount','dueamount','supplierinfo','count'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('payment::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('payment::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('payment::edit');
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
    public function invoice($id){
        // dd($id);
        $data=LivestockPurchase::where('supplier_id',$id)->get();
        // dd($data);
        return view('payment::supplier.supplierinvoice',compact('data'));
    }
}

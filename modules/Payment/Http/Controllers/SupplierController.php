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

    public function index($id)
    {
         $sup=Supplier::find($id);
        $totalamount=SupplierPayment::sum('amount');
        $dueamount=SupplierPayment::sum('due_amount');
        $supplierinfo=SupplierPayment::all();
        $count=SupplierPayment::where('supplier_id',$id)->count('amount');
        return view('payment::supplier.create',compact('sup','totalamount','dueamount','supplierinfo','count'));
    }

    public function create()
    {
        return view('payment::create');
    }

    public function store(Request $request)
    {
        //
    }


    public function show($id)
    {
        return view('payment::show');
    }


    public function edit($id)
    {
        return view('payment::edit');
    }


    public function update(Request $request, $id)
    {
        //
    }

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

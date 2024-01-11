<?php

namespace Modules\Payment\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Client\Models\Client;
use Illuminate\Routing\Controller;
use Modules\Client\Models\ClientPayment;
use Modules\Supplier\Models\Supplier;
use Modules\Supplier\Models\SupplierPayment;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $supplier=Supplier::all();
        $totalamount=SupplierPayment::sum('amount');
        $dueamount=SupplierPayment::sum('due_amount');
        return view('payment::index',compact('supplier','totalamount','dueamount'));
    }

    public function clientview()
    {
        $clients=Client::all();
        $totalamount=ClientPayment::sum('recieve_amount');
        $dueamount=ClientPayment::sum('recieve_amount');
        return view('payment::client.create',compact('clients','totalamount','dueamount'));
    }

    public function create($id){
        // dd($id);
        $sup=Client::find($id);
        $totalamount=ClientPayment::where('client_id',$id)->sum('recieve_amount');
        $dueamount=ClientPayment::where('client_id',$id)->sum('recieve_amount');
        $supplierinfo=ClientPayment::where('client_id',$id)->first();
        $count=ClientPayment::where('client_id',$id)->count('client_id');
        return view('payment::client.viewreport',compact('sup','totalamount','supplierinfo','count','dueamount'));
    }
    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function supplierpage($id)
    {
        $sup=Supplier::find($id);
        $supplierinfo=SupplierPayment::all();
        $dueamount=SupplierPayment::where('supplier_id',$id)->sum('due_amount');
        $payamount=SupplierPayment::where('supplier_id',$id)->sum('amount');
        $count=SupplierPayment::where('supplier_id',$id)->count('amount');
        // dd($dueamount);
        return view('payment::supplier.create',compact('sup','supplierinfo','dueamount','payamount','count'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
       $data=new ClientPayment();
       $data->client_id=$request->id;
       $data->recieve_amount=$request->recieve_amount;
       $data->paid_by=$request->payment_type;
       $data->reference=$request->ref_no;
       $data->date=$request->date;
       $data->description=$request->description;
       $data->save();
       return redirect()->back()->with('success','Payment added Successfully!');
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
}

<?php

namespace Modules\Staff\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Client\Models\ClientPayment;
use Modules\Staff\Models\Staff;
use Modules\Staff\Models\StaffPayment;

class StaffPaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        return view('staff::index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        $staff=Staff::all();
        return view('staff::staffpayment.create_staff_payment',compact('staff'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $payment=new StaffPayment;
        $payment->staff_id=$request->staff_id;
        $payment->recieve_amount=$request->recieve_amount;
        $payment->paid_by=$request->paid_by;
        $payment->checque_no=$request->checque_no;
        $payment->reference=$request->reference;
        $payment->date=$request->date;
        $payment->description=$request->description;
        $payment->sale_type=$request->sale_type;
        $payment->save();
        return redirect()->route('staff.show', $request->staff_id);
        
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('staff::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        $staff=Staff::all();
        $pay=StaffPayment::find($id);
        return view('staff::staffpayment.edit_staff_payment',compact('pay','staff'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $pay=new StaffPayment;
        $pay->staff_id=$request->staff_id;
        $pay->recieve_amount=$request->recieve_amount;
        $pay->paid_by=$request->paid_by;
        $pay->checque_no=$request->checque_no;
        $pay->reference=$request->reference;
        $pay->date=$request->date;
        $pay->description=$request->description;
        $pay->sale_type=$request->sale_type;
        $pay->save();
        return redirect()->route('staff.show', $request->staff_id);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        $pay=StaffPayment::find($id);
        $pay->delete();
        return redirect()->back();
    }
}

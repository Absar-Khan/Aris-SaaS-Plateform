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

    public function index()
    {
        return view('staff::index');
    }

    public function create()
    {
        $staff = Staff::all();
        return view('staff::staffpayment.create_staff_payment', compact('staff'));
    }

    public function store(Request $request)
    {
        $payment = new StaffPayment;
        $payment->owner_id = session('current_restaurant_id');
        $payment->staff_id = $request->staff_id;
        $payment->recieve_amount = $request->recieve_amount;
        $payment->paid_by = $request->paid_by;
        $payment->checque_no = $request->checque_no;
        $payment->reference = $request->reference;
        $payment->date = $request->date;
        $payment->description = $request->description;
        $payment->sale_type = $request->sale_type;
        $payment->save();
        return redirect()->route('staff.show', $request->staff_id)->with('message', 'Data stored successfully!');
    }

    public function show($id)
    {
        return view('staff::show');
    }


    public function edit($id)
    {
        $staff = Staff::all();
        $pay = StaffPayment::find($id);
        return view('staff::staffpayment.edit_staff_payment', compact('pay', 'staff'));
    }

    public function update(Request $request, $id)
    {
        $pay = new StaffPayment;
        $pay->staff_id = $request->staff_id;
        $pay->recieve_amount = $request->recieve_amount;
        $pay->paid_by = $request->paid_by;
        $pay->checque_no = $request->checque_no;
        $pay->reference = $request->reference;
        $pay->date = $request->date;
        $pay->description = $request->description;
        $pay->sale_type = $request->sale_type;
        $pay->save();
        return redirect()->route('staff.show', $request->staff_id)->with('message', 'Data updated successfully!');
    }


    public function destroy($id)
    {
        $pay = StaffPayment::find($id);
        $pay->delete();
        return redirect()->back()->with('message', 'Data deleted successfully!');
    }
}

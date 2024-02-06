<?php

namespace Modules\Payment\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Staff\Models\Staff;
use Illuminate\Routing\Controller;
use Modules\Staff\Models\StaffPayment;

class StaffController extends Controller
{

    public function index()
    {
        $staff=StaffPayment::all();
        $total=StaffPayment::sum('recieve_amount');
        return view('payment::staff.create',compact('staff','total'));
    }

    public function create($id)
    {
        $staff=Staff::find($id);
        $total=StaffPayment::where('staff_id',$id)->sum('recieve_amount');
        $count=StaffPayment::where('staff_id',$id)->count();
        $staffinfo=StaffPayment::where('staff_id',$id)->get();
        return view('payment::staff.viewpayment',compact('staff','total','count','staffinfo'));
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
}

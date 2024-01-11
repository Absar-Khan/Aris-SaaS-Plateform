<?php

namespace Modules\Payment\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Staff\Models\Staff;
use Illuminate\Routing\Controller;
use Modules\Staff\Models\StaffPayment;

class StaffController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $staff=StaffPayment::all();
        $total=StaffPayment::sum('recieve_amount');
        return view('payment::staff.create',compact('staff','total'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create($id)
    {
        $staff=Staff::find($id);
        $total=StaffPayment::where('staff_id',$id)->sum('recieve_amount');
        $count=StaffPayment::where('staff_id',$id)->count();
        $staffinfo=StaffPayment::where('staff_id',$id)->get();
        return view('payment::staff.viewpayment',compact('staff','total','count','staffinfo'));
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
}

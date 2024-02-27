<?php

namespace Modules\Staff\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Staff\Models\Staff;
use Modules\Staff\Models\StaffPayment;

class StaffController extends Controller
{

    public function index()
    {
        $stf = Staff::all();
        return view('staff::index', compact('stf'));
    }


    public function create()
    {
        return view('staff::staff.create_staff');
    }


    public function store(Request $request)
    {
        $stf = new Staff;
        $stf->owner_id = session('current_restaurant_id');
        $stf->name = $request->name;
        $stf->email = $request->email;
        $stf->phone = $request->phone;
        $stf->address = $request->address;
        $stf->receivable_amount = $request->receivable_amount;
        $stf->description = $request->description;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagename = time() . '.' . $image->getClientOriginalExtension();
            $image->move('StaffPhotos', $imagename);
            $stf->image = $imagename;
            $stf->save();
        }
        return redirect()->route('staff.index')->with('message', 'Data stored successfully!');
    }


    public function show($id)
    {
        $payment = StaffPayment::all();
        $staff = Staff::find($id);
        return view('staff::staff.show_staff_payment', compact('staff', 'payment'));
    }

    public function edit($id)
    {
        $staff = Staff::find($id);
        return view('staff::staff.edit_staff', compact('staff'));
    }

    public function update(Request $request, $id)
    {
        $staff = Staff::find($id);
        $staff->name = $request->name;
        $staff->email = $request->email;
        $staff->phone = $request->phone;
        $staff->address = $request->address;
        $staff->description = $request->description;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagename = time() . '.' . $image->getClientOriginalExtension();
            $image->move('StaffPhotos', $imagename);
            $staff->image = $imagename;
            $staff->save();
        }
        return redirect()->route('staff.index')->with('message', 'Data updated successfully!');
    }

    public function destroy($id)
    {
        $staff = Staff::find($id);
        $staff->delete();
        return back()->with('message', 'Data deleted successfully!');
    }
    public function report()
    {

        $payment = StaffPayment::all();
        $todayDate = StaffPayment::whereDate('created_at', Carbon::now())->get();

        $currentYear = Carbon::now()->year;
        $yearlyData = StaffPayment::with('staff')
            ->whereYear('created_at', $currentYear)
            ->get();
        $monthlyTotals = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthlyData = $yearlyData->filter(function ($item) use ($month) {
                return Carbon::parse($item->created_at)->month == $month;
            });
            $receivableAmount = $monthlyData->sum('staff.receivable_amount');
            $receivedAmount = $monthlyData->sum('recieve_amount');
            $monthlyTotals[$month] = [
                'receivable' => $receivableAmount,
                'received' => $receivedAmount,
            ];
        }

        return view('staff::staff.staff_report', compact('payment', 'todayDate', 'monthlyTotals'));
    }

    public function search(Request $request)
    {
        $year = $request->input('year');
        $month = $request->input('month');
        $staff = StaffPayment::with('staff')->whereYear('created_at', '=', $year)
            ->whereMonth('created_at', '=', $month)
            ->get();
        return response()->json($staff);
    }
    public function DateToDate(Request $request)
    {
        $startdate = $request->input('startdate');
        $enddate = $request->input('enddate');
        $payment = StaffPayment::with('staff')->whereBetween('created_at', [$startdate, $enddate])->get();
        return response()->json($payment);
    }
}

<?php

namespace Modules\Staff\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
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
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:staff,email',
            'phone' => 'required|string|unique:staff,phone',
            'receivable_amount' => 'nullable|numeric',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $staff = new Staff;
            $staff->owner_id = session('current_restaurant_id');
            $staff->name = $request->name;
            $staff->email = $request->email;
            $staff->phone = $request->phone;
            $staff->address = $request->address;
            $staff->receivable_amount = $request->receivable_amount;
            $staff->description = $request->description;

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move('StaffPhotos', $imageName);
                $staff->image = $imageName;
            }

            $staff->save();

            $notify = [
                'message' => 'Data stored successfully!',
                'alert-type' => 'success'
            ];

            return redirect()->route('staff.index')->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error storing staff data: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->back()->withInput()->with($notify);
        }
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
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:staff,email,' . $id,
            'phone' => 'required|string|unique:staff,phone,' . $id,
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $staff = Staff::find($id);

            if (!$staff) {
                throw new \Exception('Staff member not found.');
            }

            $staff->name = $request->name;
            $staff->email = $request->email;
            $staff->phone = $request->phone;
            $staff->address = $request->address;
            $staff->description = $request->description;

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move('StaffPhotos', $imageName);
                $staff->image = $imageName;
            }

            $staff->save();

            $notify = [
                'message' => 'Data updated successfully!',
                'alert-type' => 'success'
            ];

            return redirect()->route('staff.index')->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error updating staff data: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->back()->withInput()->with($notify);
        }
    }

    public function destroy($id)
    {
        $staff = Staff::find($id);

        if (!$staff) {
            $notify = [
                'message' => 'Staff member not found!',
                'alert-type' => 'error'
            ];

            return back()->with($notify);
        }

        $staff->delete();

        $notify = [
            'message' => 'Data deleted successfully!',
            'alert-type' => 'success'
        ];

        return back()->with($notify);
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

<?php

namespace Modules\Staff\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Staff\Models\Staff;
use Modules\Staff\Models\StaffPayment;
use Illuminate\Validation\ValidationException;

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
        try {
            $request->validate([
                'recieve_amount' => 'required|numeric',
                'paid_by' => 'required',
                'checque_no' => 'nullable|numeric',
                'reference' => 'nullable|string',
                'date' => 'required|date',
                'description' => 'nullable|string',
                'sale_type' => 'nullable|string',
            ]);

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

            $notify = [
                'message' => 'Data stored successfully!',
                'alert-type' => 'success'
            ];

            return redirect()->route('staff.show', $request->staff_id)->with($notify);
        } catch (ValidationException $e) {
            $notify = [
                'message' => 'Validation error: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return redirect()->back()->withInput()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error storing payment data: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return redirect()->back()->withInput()->with($notify);
        }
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
        try {
            $request->validate([
                'recieve_amount' => 'required|numeric',
                'paid_by' => 'required',
                'checque_no' => 'nullable|numeric',
                'reference' => 'nullable|string',
                'date' => 'required|date',
                'description' => 'nullable|string',
                'sale_type' => 'nullable|string',
            ]);

            $pay = StaffPayment::find($id);
            $pay->staff_id = $request->staff_id;
            $pay->recieve_amount = $request->recieve_amount;
            $pay->paid_by = $request->paid_by;
            $pay->checque_no = $request->checque_no;
            $pay->reference = $request->reference;
            $pay->date = $request->date;
            $pay->description = $request->description;
            $pay->sale_type = $request->sale_type;
            $pay->save();

            $notify = [
                'message' => 'Data updated successfully!',
                'alert-type' => 'success'
            ];

            return redirect()->route('staff.show', $request->staff_id)->with($notify);
        } catch (ValidationException $e) {
            $notify = [
                'message' => 'Validation error: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return redirect()->back()->withInput()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error updating payment data: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return redirect()->back()->withInput()->with($notify);
        }
    }

    public function destroy($id)
    {
        try {
            $pay = StaffPayment::find($id);
            if ($pay) {
                $pay->delete();
                $notify = [
                    'message' => 'Payment deleted successfully!',
                    'alert-type' => 'success'
                ];
            } else {
                $notify = [
                    'message' => 'Payment not found!',
                    'alert-type' => 'error'
                ];
            }
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error deleting payment: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
        }

        return redirect()->back()->with($notify);
    }
}

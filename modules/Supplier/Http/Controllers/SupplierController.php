<?php

namespace Modules\Supplier\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\LivestockPurchase\Models\LivestockPurchase;
use Modules\Supplier\Models\SupplierPayment;

class SupplierController extends Controller
{

    public function index()
    {
        $sp = Supplier::all();
        return view('supplier::index', compact('sp'));
    }

    public function ledgerview($id)
    {
        $sup = Supplier::find($id);
        $purchase = LivestockPurchase::where('supplier_id', $id)->get();

        foreach ($purchase as $item) {
            $item->amount = SupplierPayment::where('purchase_id', $item->id)->sum('amount');
            $item->count = SupplierPayment::where('purchase_id', $item->id)->count();
            $item->due_amount = $item->total - $item->amount;
        }
        return view('supplier::ledger.index', compact('sup', 'purchase'));
    }

    public function CreatePayment($id)
    {
        $purchase = LivestockPurchase::find($id);
        $purchase->amount = SupplierPayment::where('purchase_id', $purchase->id)->sum('amount');
        $purchase->due_amount = $purchase->total - $purchase->amount;
        return view('supplier::ledger.create_payment', compact('purchase'));
    }

    public function AddPayment(Request $request)
    {
        try {
            $request->validate([
                'amount' => 'required|integer',
                'paid_by' => 'required',
                'ref_no' => 'required|integer',
                'description' => 'required|string'
            ]);

            $payment = new SupplierPayment;
            $payment->owner_id = session('current_restaurant_id');
            $payment->supplier_id = $request->supplier_id;
            $payment->purchase_id = $request->purchase_id;
            $payment->amount = $request->amount;
            $payment->paid_by = $request->paid_by;
            $payment->ref_no = $request->ref_no;
            $payment->date = $request->date;
            $payment->description = $request->description;
            $payment->save();

            $notify = [
                'message' => 'Payment added successfully!',
                'alert-type' => 'success'
            ];

            return back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error adding payment: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return back()->with($notify);
        }
    }

    public function viewpayment($id)
    {
        $purchase = LivestockPurchase::find($id);
        $payment = SupplierPayment::where('purchase_id', $id)->get();
        return view('supplier::ledger.viewpayment', compact('purchase', 'payment'));
    }

    public function EditPayment($payment_id, $purchase_id)
    {
        $payment = SupplierPayment::find($payment_id);
        return view('supplier::ledger.edit_payment', compact('payment', 'purchase_id'));
    }

    public function UpdatePayment(Request $request, $id)
    {
        try {
            $payment = SupplierPayment::find($id);

            if (!$payment) {
                // Handle case where payment record is not found
                $notify = [
                    'message' => 'Payment not found!',
                    'alert-type' => 'error'
                ];
                return redirect()->route('supplier.view.payment', ['id' => $payment->id])->with($notify);
            }

            $payment->amount = $request->amount;
            $payment->paid_by = $request->paid_by;
            $payment->ref_no = $request->ref_no;
            $payment->date = $request->date;
            $payment->description = $request->description;
            $payment->save();

            $notify = [
                'message' => 'Payment updated successfully!',
                'alert-type' => 'success'
            ];

            return redirect()->route('supplier.view.payment', ['id' => $payment->id])->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error updating payment: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return back()->with($notify);
        }
    }

    public function DeletePayment($id)
    {
        try {
            $payment = SupplierPayment::find($id);

            if (!$payment) {
                // Handle case where payment record is not found
                $notify = [
                    'message' => 'Payment not found!',
                    'alert-type' => 'error'
                ];
                return redirect()->route('supplier.view.payment')->with($notify);
            }

            $payment->delete();

            $notify = [
                'message' => 'Payment deleted successfully!',
                'alert-type' => 'success'
            ];

            return back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error deleting payment: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return back()->with($notify);
        }
    }

    public function create()
    {
        return view('supplier::supplier.create_supplier');
    }


    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string',
                'email' => 'nullable|email',
                'phone' => 'nullable|string',
                'address' => 'nullable|string',
                'description' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            $sup = new Supplier;
            $sup->owner_id = session('current_restaurant_id');
            $sup->name = $request->name;
            $sup->email = $request->email;
            $sup->phone = $request->phone;
            $sup->address = $request->address;
            $sup->description = $request->description;

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imagename = time() . '.' . $image->getClientOriginalExtension();
                $image->move('Photos', $imagename);
                $sup->image = $imagename;
            }

            $sup->save();

            $notify = [
                'message' => 'Supplier added successfully!',
                'alert-type' => 'success'
            ];

            return redirect()->route('supplier.index')->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error adding supplier: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return redirect()->route('supplier.index')->with($notify);
        }
    }

    public function show($id)
    {
        return view('supplier::show');
    }

    public function edit($id)
    {
        $sup = Supplier::find($id);
        return view('supplier::supplier.edit_supplier', compact('sup'));
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'name' => 'required|string',
                'email' => 'nullable|email',
                'phone' => 'nullable|string',
                'address' => 'nullable|string',
                'description' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            $sup = Supplier::find($id);
            $sup->name = $request->name;
            $sup->email = $request->email;
            $sup->phone = $request->phone;
            $sup->address = $request->address;
            $sup->description = $request->description;

            if ($request->hasFile('image')) {
                // Delete existing image
                if ($sup->image) {
                    unlink(public_path('Photos/' . $sup->image));
                }

                // Upload new image
                $image = $request->file('image');
                $imagename = time() . '.' . $image->getClientOriginalExtension();
                $image->move('Photos', $imagename);
                $sup->image = $imagename;
            }

            $sup->save();

            $notify = [
                'message' => 'Supplier updated successfully!',
                'alert-type' => 'success'
            ];

            return redirect()->route('supplier.index')->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error updating supplier: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return redirect()->route('supplier.index')->with($notify);
        }
    }

    public function destroy($id)
    {
        try {
            $sup = Supplier::find($id);

            // Delete associated image if exists
            if ($sup->image) {
                unlink(public_path('Photos/' . $sup->image));
            }

            $sup->delete();

            $notify = [
                'message' => 'Supplier deleted successfully!',
                'alert-type' => 'success'
            ];

            return redirect()->back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error deleting supplier: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return redirect()->back()->with($notify);
        }
    }

}

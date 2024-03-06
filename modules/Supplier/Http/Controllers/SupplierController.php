<?php

namespace Modules\Supplier\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Vaccine\Models\VaccinePurchase;
use Modules\FoodHistory\Models\FoodPurchase;
use Modules\Setting\Models\LiveStockSetting;
use Modules\Supplier\Models\SupplierPayment;
use Modules\LivestockPurchase\Models\LivestockPurchase;

class SupplierController extends Controller
{

    public function index()
    {
        $sp = Supplier::all();
        return view('supplier::index', compact('sp'));
    }

    // public function ledgerview($id)
    // {
    //     $sup = Supplier::find($id);
    //     $purchase = LivestockPurchase::where('supplier_id', $id)->get();

    //     foreach ($purchase as $item) {
    //         $item->amount = SupplierPayment::where('purchase_id', $item->id)->sum('amount');
    //         $item->count = SupplierPayment::where('purchase_id', $item->id)->count();
    //         $item->due_amount = $item->total - $item->amount;
    //     }
    //     return view('supplier::ledger.index', compact('sup', 'purchase'));
    // }

    public function ledgerview($id)
    {
        $sup = Supplier::find($id);

        // Retrieve food purchases for the supplier
        $foodPurchases = FoodPurchase::where('supplier_id', $id)->get();

        // Retrieve vaccine purchases for the supplier
        $vaccinePurchases = VaccinePurchase::where('supplier_id', $id)->get();

        // Retrieve livestock purchases for the supplier
        $livestockPurchases = LivestockPurchase::where('supplier_id', $id)->get();

        // Calculate values for each purchase type
        foreach ($foodPurchases as $item) {
            $item->amount = SupplierPayment::where('purchase_id', $item->id)->sum('amount');
            $item->count = SupplierPayment::where('purchase_id', $item->id)->count();
            $item->due_amount = $item->total - $item->amount;
            $item->purchase_type = 'Food Purchase';
        }

        foreach ($vaccinePurchases as $item) {
            $item->amount = SupplierPayment::where('purchase_id', $item->id)->sum('amount');
            $item->count = SupplierPayment::where('purchase_id', $item->id)->count();
            $item->due_amount = $item->total - $item->amount;
            $item->purchase_type = 'Vaccine Purchase';
        }

        foreach ($livestockPurchases as $item) {
            $item->amount = SupplierPayment::where('purchase_id', $item->id)->sum('amount');
            $item->count = SupplierPayment::where('purchase_id', $item->id)->count();
            $item->due_amount = $item->total - $item->amount;
            $item->purchase_type = 'Livestock Purchase';
        }

        // Combine all purchases into a single array
        $allPurchases = array_merge($foodPurchases->toArray(), $vaccinePurchases->toArray(), $livestockPurchases->toArray());

        // Sort the array by purchase date
        usort($allPurchases, function ($a, $b) {
            $dateA = array_key_exists('purchase_date', $a) ? strtotime($a['purchase_date']) : 0;
            $dateB = array_key_exists('purchase_date', $b) ? strtotime($b['purchase_date']) : 0;
            return $dateA - $dateB;
        });


        return view('supplier::ledger.index', compact('sup', 'allPurchases'));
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

    public function getInvoiceData($id, $type)
    {
        // You can use $id and $type to fetch the invoice data
        switch ($type) {
            case 'Food Purchase':
                $purchase = FoodPurchase::find($id);
                break;
            case 'Livestock Purchase':
                $purchase = LivestockPurchase::find($id);
                break;
            case 'Vaccine Purchase':
                $purchase = VaccinePurchase::find($id);
                break;
            default:
                $purchase = null;
        }

        $setting = LiveStockSetting::first();

        // Pass purchase data and setting to the invoice view
        return view('supplier::ledger.invoice', compact('purchase', 'setting'));
    }


}

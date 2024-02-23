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
        ;
        $purchase->due_amount = $purchase->total - $purchase->amount;
        return view('supplier::ledger.create_payment', compact('purchase'));
    }

    public function AddPayment(Request $request)
    {

        $request->validate([
            'amount' => 'required|integer',
            'paid_by' => 'required',
            'ref_no' => 'required|integer',
            'description' => 'required|string'
        ]);

        $payment = new SupplierPayment;
        $payment->supplier_id = $request->supplier_id;
        $payment->purchase_id = $request->purchase_id;
        $payment->amount = $request->amount;
        $payment->paid_by = $request->paid_by;
        $payment->ref_no = $request->ref_no;
        $payment->date = $request->date;
        $payment->description = $request->description;
        $payment->save();
        $notify = array(
            'message' => 'Payment Added Successfully...!',
            'alert-type' => 'success'
        );
        return back()->with($notify);
    }
    public function viewpayment($id)
    {
        $purchase = LivestockPurchase::find($id);
        $payment = SupplierPayment::where('purchase_id', $id)->get();
        return view('supplier::ledger.viewpayment', compact('purchase', 'payment'));
    }

    public function EditPayment($id)
    {
        $data = SupplierPayment::find($id);
        $data->supplier_id = $request->id;
        $data->date = $request->date;
        $data->amount = $request->sub_total;
        $data->paid_by = $request->payment_type;
        $data->ref_no = $request->ref_no;
        $data->description = $request->description;
        $data->save();
        return redirect()->back()->with('success', 'Payment Added Successfully!');
    }

    public function UpdatePayment(Request $request,$id)
    {

        $payment=SupplierPayment::find($id);
        $payment->amount = $request->amount;
        $payment->paid_by = $request->paid_by;
        $payment->ref_no = $request->ref_no;
        $payment->date = $request->date;
        $payment->description = $request->description;
        $payment->save();
        $notify=array(
                'message'=>'Record Updated Successfully..!',
                'alert-type'=>'success'
        );
        return redirect()->route('supplier.view.payment',['id' => $payment->id])->with($notify);
    }

    public function DeletePayment($id)
    {
       $payment=SupplierPayment::find($id);
       $payment->delete();
       $notify=array(
        'message'=>'Record Deleted Successfully..!',
        'alert-type'=>'success'
        );
        return back()->with($notify);
    }

    public function create()
    {
        return view('supplier::supplier.create_supplier');
    }


    public function store(Request $request)
    {
        $sup = new Supplier;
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
            $sup->save();
        }
        return redirect()->route('supplier.index')->with('message', 'Data stored successfully!');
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
        $sup = Supplier::find($id);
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
            $sup->save();
        }
        return redirect()->route('supplier.index')->with('message', 'Data updated successfully!');
    }

    public function destroy($id)
    {
        $sup = Supplier::find($id);
        $sup->delete();
        return redirect()->back()->with('message', 'Data deleted successfully!');
    }
}

<?php

namespace Modules\Client\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Client\Models\Client;
use Modules\Client\Models\ClientPayment;
use Modules\Sale\Models\Sale;

class ClientController extends Controller
{

    public function index()
    {
        $client = Client::all();
        return view('client::index', compact('client'));
    }

    public function create()
    {
        return view('client::client.create_client');
    }

    public function store(Request $request)
    {
        $cl = new Client;
        $cl->owner_id = session('current_restaurant_id');
        $cl->name = $request->name;
        $cl->email = $request->email;
        $cl->phone = $request->phone;
        $cl->address = $request->address;
        $cl->description = $request->description;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagename = time() . '.' . $image->getClientOriginalExtension();
            $image->move('Images', $imagename);
            $cl->image = $imagename;
            $cl->save();
        }
        return redirect()->route('client.index')->with('message', 'Data stored successfully!');
    }

    public function edit($id)
    {
        $client = Client::find($id);
        return view('client::client.edit_client', compact('client'));
    }

    public function CreatePayment($id)
    {
        $sale=Sale::find($id);
        $sale->amount=ClientPayment::where('sale_id',$sale->id)->sum('amount');
        $sale->due_amount=$sale->total-$sale->amount;
        return view('client::clientpayment.create_clientpayment',compact('sale'));
    }
    public function AddClientPayment(Request $request)
    {

        $data = new ClientPayment();
        $data->owner_id = session('current_restaurant_id');
        $data->client_id = $request->client_id;
        $data->sale_id = $request->sale_id;
        $data->amount = $request->amount;
        $data->paid_by = $request->paid_by;
        $data->ref_no = $request->ref_no;
        $data->date = $request->date;
        $data->description = $request->description;
        $data->save();
        $notify=array(
                'message'=>'Payment Stored Successfully...!',
                'alert-type'=>'success'
        );
        return redirect()->route('client.viewpayment',['id'=>$data->client_id])->with($notify);
    }
    public function viewpayment($id)
    {
        $client = Client::find($id);
        $sale=Sale::where('client_id',$id)->get();
        foreach($sale as $item)
        {
            $item->amount=ClientPayment::where('sale_id',$item->id)->sum('amount');
            $item->count=ClientPayment::where('sale_id',$item->id)->count();
            $item->due_amount=$item->total-$item->amount;
        }
        return view('client::client.viewpayment', compact('client','sale'));
    }

    public function Showpayment($id)
    {
        $sale=Sale::find($id);
        $payment=ClientPayment::where('sale_id',$id)->get();
        return view('client::client.show_payment',compact('sale','payment'));
    }

    public function Editpayment($payment_id,$sale_id)
    {
        $payment=ClientPayment::find($payment_id);
        return view('client::client.edit_payment',compact('payment', 'sale_id'));
    }
    public function UpdatePayment(Request $request, $id)
    {
        $payment=ClientPayment::find($id);
        $payment->amount = $request->amount;
        $payment->paid_by = $request->paid_by;
        $payment->ref_no = $request->ref_no;
        $payment->date = $request->date;
        $payment->description = $request->description;
        $payment->save();
        return redirect()->route('client.showpayment',['id'=>$request->sale_id])->with('message','Data updated successfully!');
    }
    public function DeletePayment($id)
    {
        $payment=ClientPayment::find($id);
        $payment->delete();
        $notify=array(
            'message'=>'Payment Deleted Successfully...!',
            'alert-type'=>'success'
    );
    return back()->with($notify);
    }

    public function update(Request $request, $id)
    {
        $client = Client::find($id);
        $client->name = $request->name;
        $client->email = $request->email;
        $client->phone = $request->phone;
        $client->address = $request->address;
        $client->description = $request->description;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagename = time() . '.' . $image->getClientOriginalExtension();
            $image->move('Images', $imagename);
            $client->image = $imagename;
            $client->save();
        }
        return redirect()->route('client.index')->with('message', 'Data updated successfully!');
    }


    public function destroy($id)
    {
        $clt = Client::find($id);
        $clt->delete();
        return redirect()->back()->with('message', 'Data deleted successfully!');
    }
}

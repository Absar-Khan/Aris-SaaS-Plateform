<?php

namespace Modules\Client\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Client\Models\Client;
use Modules\Client\Models\ClientPayment;
use Modules\Sale\Models\LivestockSale;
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


    public function show($id)
    {
        $client = Client::find($id);
        $sale = Sale::where('client_id', $client->id);
        return view('client::client.show_client', compact('client', 'sale'));
    }

    public function edit($id)
    {
        $client = Client::find($id);
        return view('client::client.edit_client', compact('client'));
    }

    public function storeclientpayment(Request $request)
    {
        $data = new ClientPayment();
        $data->client_id = $request->id;
        $data->recieve_amount = $request->amount;
        $data->paid_by = $request->payment_type;
        $data->reference = $request->ref_no;
        $data->recieve_amount = $request->recieve_amount;
        $data->checque_no = $request->cheque_no;
        $data->date = $request->date;
        $data->description = $request->description;
        $data->save();
        return redirect()->back()->with('success', 'Payment Added Successfully!');
    }
    public function viewpayment($id)
    {
        $sup = Client::find($id);
        $supplierinfo = ClientPayment::where('client_id', $id)->get();
        return view('client::client.viewpayment', compact('sup', 'supplierinfo'));
    }

    public function clientpaymentupdate(Request $request, $id)
    {
        $data = ClientPayment::find($id);
        $data->client_id = $request->id;
        $data->recieve_amount = $request->amount;
        $data->paid_by = $request->payment_type;
        $data->recieve_amount = $request->recieve_amount;
        $data->reference = $request->ref_no;
        $data->date = $request->date;
        $data->checque_no = $request->cheque_no;
        $data->description = $request->description;
        $data->save();
        return redirect()->back()->with('success', 'Payment Updated Successfully!');
    }
    public function clientpaymentdelete($id)
    {
        ClientPayment::destroy($id);
        return redirect()->back();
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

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
        try {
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
            }

            $cl->save();

            $notify = [
                'message' => 'Client data stored successfully!',
                'alert-type' => 'success'
            ];

            return redirect()->route('client.index')->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error storing client data: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return redirect()->route('client.index')->with($notify);
        }
    }

    public function edit($id)
    {
        $client = Client::find($id);
        return view('client::client.edit_client', compact('client'));
    }

    public function CreatePayment($id)
    {
        $sale = Sale::find($id);
        $sale->amount = ClientPayment::where('sale_id', $sale->id)->sum('amount');
        $sale->due_amount = $sale->total - $sale->amount;
        return view('client::clientpayment.create_clientpayment', compact('sale'));
    }
    public function AddClientPayment(Request $request)
    {
        try {
            $request->validate([
                'amount' => 'required|numeric',
                'paid_by' => 'required',
                'ref_no' => 'required|numeric',
                'description' => 'required|string'
            ]);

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

            $notify = [
                'message' => 'Payment stored successfully!',
                'alert-type' => 'success'
            ];

            return redirect()->route('client.viewpayment', ['id' => $data->client_id])->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error storing client payment: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return redirect()->route('client.viewpayment', ['id' => $request->client_id])->with($notify);
        }
    }

    public function viewpayment($id)
    {
        $client = Client::find($id);
        $sale = Sale::where('client_id', $id)->get();
        foreach ($sale as $item) {
            $item->amount = ClientPayment::where('sale_id', $item->id)->sum('amount');
            $item->count = ClientPayment::where('sale_id', $item->id)->count();
            $item->due_amount = $item->total - $item->amount;
        }
        return view('client::client.viewpayment', compact('client', 'sale'));
    }

    public function Showpayment($id)
    {
        $sale = Sale::find($id);
        $payment = ClientPayment::where('sale_id', $id)->get();
        return view('client::client.show_payment', compact('sale', 'payment'));
    }

    public function Editpayment($payment_id, $sale_id)
    {
        $payment = ClientPayment::find($payment_id);
        return view('client::client.edit_payment', compact('payment', 'sale_id'));
    }
    public function UpdatePayment(Request $request, $id)
    {
        try {
            $request->validate([
                'amount' => 'required|numeric',
                'paid_by' => 'required',
                'ref_no' => 'required|numeric',
                'description' => 'required|string'
            ]);

            $payment = ClientPayment::find($id);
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

            return redirect()->route('client.showpayment', ['id' => $request->sale_id])->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error updating client payment: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return redirect()->route('client.showpayment', ['id' => $request->sale_id])->with($notify);
        }
    }

    public function DeletePayment($id)
    {
        try {
            $payment = ClientPayment::find($id);

            if (!$payment) {
                $notify = [
                    'message' => 'Payment not found!',
                    'alert-type' => 'error'
                ];
                return back()->with($notify);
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

    public function update(Request $request, $id)
    {
        try {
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
            }

            $client->save();

            $notify = [
                'message' => 'Client data updated successfully!',
                'alert-type' => 'success'
            ];

            return redirect()->route('client.index')->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error updating client data: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return redirect()->route('client.index')->with($notify);
        }
    }


    public function destroy($id)
    {
        try {
            $client = Client::find($id);

            if (!$client) {
                $notify = [
                    'message' => 'Client not found!',
                    'alert-type' => 'error'
                ];
                return redirect()->back()->with($notify);
            }

            $client->delete();

            $notify = [
                'message' => 'Client deleted successfully!',
                'alert-type' => 'success'
            ];
            return redirect()->back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error deleting client: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notify);
        }
    }
}

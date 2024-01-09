<?php

namespace Modules\Client\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Client\Models\Client;
use Modules\Client\Models\ClientPayment;

class ClientPaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        return view('client::index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        $client=Client::all();
        return view('client::clientpayment.create_clientpayment',compact('client'));
    }

    /**
     * Store a newly created re source in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $cp=new ClientPayment;
        $cp->client_id=$request->client_id;
        $cp->recieve_amount=$request->recieve_amount;
        $cp->paid_by=$request->paid_by;
        $cp->checque_no=$request->checque_no;
        $cp->reference=$request->reference;
        $cp->date=$request->date;
        $cp->description=$request->description;
        $cp->sale_type=$request->sale_type;
        $cp->save();
        return redirect()->route('client.show');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('client::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('client::edit');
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

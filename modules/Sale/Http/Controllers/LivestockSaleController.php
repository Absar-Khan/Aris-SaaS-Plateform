<?php

namespace Modules\Sale\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Client\Models\Client;
use Modules\Supplier\Models\Supplier;
use Modules\LiveStock\Models\LiveStockModel;
use Modules\LivestockPurchase\Models\LivestockPurchase;

class LivestockSaleController extends Controller
{

    public function index()

    {
        $livestock_purchases = LivestockPurchase::latest()->get();
        return view('sale::index', compact('livestock_purchases'));
    }


    public function create()

    {
        $livestocks = LiveStockModel::latest()->get();
        $clients = Client::latest()->get();
        return view('sale::create', compact('livestocks', 'clients'));
    }


    public function store(Request $request)

    {
        //
    }


    public function show($id)

    {
        return view('sale::show');
    }


    public function edit($id)

    {
        return view('sale::edit');
    }


    public function update(Request $request, $id)

    {
        //
    }


    public function destroy($id)

    {
        //
    }
}

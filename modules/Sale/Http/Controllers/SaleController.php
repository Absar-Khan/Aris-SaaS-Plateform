<?php

namespace Modules\Sale\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Shed\Models\Shed;
use Modules\Shed\Models\ShedAssign;

class SaleController extends Controller
{
      public function index()
    {
        return view('sale::index');
    }


    public function create()
    {
        return view('sale::livestocksalelist.create');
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

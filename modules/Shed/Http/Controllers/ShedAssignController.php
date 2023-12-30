<?php

namespace Modules\Shed\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Shed\Models\Shed;
use Illuminate\Routing\Controller;
use Modules\LiveStock\Models\LiveStockModel;

class ShedAssignController extends Controller
{
    public function index()

    {
        $livestocks = LiveStockModel::with('variants')->get();
        $sheds = Shed::latest()->get();
        return view('shed::assign_shed.index', compact('livestocks','sheds'));
    }


    public function create()

    {
        return view('shed::create');
    }


    public function store(Request $request)

    {
        //
    }


    public function show($id)

    {
        return view('shed::show');
    }


    public function edit($id)

    {
        return view('shed::edit');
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

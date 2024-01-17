<?php

namespace Modules\Shed\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Shed\Models\Shed;
use Modules\Shed\Models\ShedAssign;

class ShedDeathController extends Controller
{

    public function index()

    {
        $shed_assigns = ShedAssign::select('shed_id')
        ->selectRaw('COUNT(shed_id) as shed_count')
        ->selectRaw('SUM(assigned_quantity) as total_assigned_quantity')
        ->selectRaw('SUM(sale_quantity) as total_sale_quantity')
        ->selectRaw('SUM(death_quantity) as total_death_quantity')
        ->selectRaw('SUM(instock_quantity) as total_instock_quantity')
        ->groupBy('shed_id')
        ->get();

    return view('shed::death.index', compact('shed_assigns'));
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
        $deaths = ShedAssign::where('shed_id', $id)->latest()->get();
        return view('shed::death.show', compact('deaths'));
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

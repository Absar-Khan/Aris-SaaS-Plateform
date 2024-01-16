<?php

namespace Modules\Shed\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Shed\Models\Death;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Shed\Models\ShedAssign;

class ShedDeathController extends Controller
{

    public function index()
    {
        $shed_assigns = ShedAssign::select(
            'shed_id',
            DB::raw('SUM(death_quantity) as total_death_quantity'),
            DB::raw('SUM(sale_quantity) as total_sale_quantity'),
            DB::raw('SUM(instock_quantity) as total_instock_quantity'),
            DB::raw('SUM(assigned_quantity) as total_assigned_quantity')
        )
        ->groupBy('shed_id')
        ->get();

        dd($shed_assigns);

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

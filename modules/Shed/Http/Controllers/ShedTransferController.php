<?php

namespace Modules\Shed\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Shed\Models\ShedAssign;

class ShedTransferController extends Controller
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
        return view('shed::transfer.index', compact('shed_assigns'));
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
        $shed_assign = ShedAssign::select('shed_id')
            ->selectRaw('COUNT(shed_id) as shed_count')
            ->selectRaw('SUM(CASE WHEN JSON_EXTRACT(status, "$.completed") IS NOT NULL THEN 1 ELSE 0 END) as completed_batch_count')
            ->selectRaw('SUM(CASE WHEN status IS NULL THEN 1 ELSE 0 END) as pending_batch_count')
            ->selectRaw('SUM(assigned_quantity) as total_assigned_quantity')
            ->selectRaw('SUM(sale_quantity) as total_sale_quantity')
            ->selectRaw('SUM(death_quantity) as total_death_quantity')
            ->selectRaw('SUM(instock_quantity) as total_instock_quantity')
            ->where('shed_id', $id)
            ->groupBy('shed_id')
            ->get();
        $transfers = ShedAssign::where('shed_id', $id)->latest()->get();
        return view('shed::transfer.show', compact('transfers', 'shed_assign'));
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

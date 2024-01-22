<?php

namespace Modules\Shed\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Shed\Models\Shed;
use Illuminate\Routing\Controller;
use Modules\Shed\Models\ShedAssign;
use Illuminate\Foundation\Validation\ValidatesRequests;

class ShedTransferController extends Controller
{
    use ValidatesRequests;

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


    public function store(Request $request, $id)

    {
        try {
            $this->validate($request, [
                'shed' => 'required',
                'new_batch_title' => 'required',
                'transfer_date' => 'required|date',
                'transfer_description' => 'required',
            ]);

            $shedAssign = ShedAssign::findOrFail($id);

            $shedAssign->shed_id = $request->shed;
            $shedAssign->batch_title = $request->new_batch_title;
            $shedAssign->assigned_date = $request->transfer_date;
            $shedAssign->description = $request->transfer_description;

            $shedAssign->save();

            return back()->with('message', 'ShedAssign updated successfully');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to transfer to another shed. ' . $e->getMessage());
        }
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
        $sheds = Shed::latest()->get();
        return view('shed::transfer.show', compact('transfers', 'shed_assign', 'sheds'));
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

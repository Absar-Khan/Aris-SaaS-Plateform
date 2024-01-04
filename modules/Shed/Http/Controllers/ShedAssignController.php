<?php

namespace Modules\Shed\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Shed\Models\Shed;
use Illuminate\Routing\Controller;
use Modules\LiveStock\Models\LiveStockModel;
use Modules\Shed\Models\ShedAssign;

class ShedAssignController extends Controller
{
    public function index()

    {
        $livestocks = LiveStockModel::with('variants')->get();
        $sheds = Shed::latest()->get();
        return view('shed::assign_shed.index', compact('livestocks', 'sheds'));
    }

    public function getNextBatchNumber($shedId)

    {
        $nextBatchNumber = ShedAssign::where('shed_id', $shedId)->count() + 1;
        $shed = Shed::find($shedId);

        $prefix = strtoupper(implode('', array_map(function ($word) {
            return substr($word, 0, 1);
        }, explode(' ', $shed->title))));
        return response()->json([
            'prefix' => $prefix,
            'nextBatchNumber' => $nextBatchNumber,
        ]);
    }



    public function create()

    {
        return view('shed::create');
    }


    public function store(Request $request, $id)
    {
        dd($request->all());
        // Validate the form data
        $request->validate([
            'assigned_quantity' => 'required|numeric',
            'variant_id' => 'required|numeric',
            'shed' => 'required|exists:sheds,id',
            'assign_date' => 'required|date',
            'lsh_description' => 'nullable|string',
        ]);

        // Extract the necessary data from the request
        $livestockId = $id;
        $livestockVariantId = $request->input('variant_id');
        $shedId = $request->input('shed');
        $assignedQuantity = $request->input('assigned_quantity');
        $batchTitle = $request->input('new_batch_title');
        $assignDate = $request->input('assign_date');
        $description = $request->input('lsh_description');

        // Create a new ShedAssign instance
        $shedAssign = new ShedAssign([
            'livestock_id' => $livestockId,
            'livestock_variant_id' => $livestockVariantId,
            'shed_id' => $shedId,
            'assigned_quantity' => $assignedQuantity,
            'batch_title' => $batchTitle,
            'assigned_date' => $assignDate,
            'description' => $description,
        ]);

        // Save the instance to the database
        $shedAssign->save();

        // Redirect or do something else after successful submission
        return redirect()->back()->with('message', 'Livestock Assign to Shed Successfully!');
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

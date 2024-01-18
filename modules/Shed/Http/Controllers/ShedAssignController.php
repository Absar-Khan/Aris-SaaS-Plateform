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
        $assign_sheds = ShedAssign::latest()->get();
        return view('shed::assign_shed.index', compact('livestocks', 'sheds', 'assign_sheds'));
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
        $request->validate([
            'total_quantity' => 'required|numeric',
            'assigned_quantity' => 'required|numeric',
            'variant_id' => 'required|numeric',
            'shed' => 'required|exists:sheds,id',
            'assign_date' => 'required|date',
            'lsh_description' => 'nullable|string',
            'new_batch_title' => 'required_if:assigned_quantity,>0|string',
        ]);

        $batchTitle = $request->input('new_batch_title');
        $batchNo = '';

        $titleParts = explode('-', $batchTitle);
        if (count($titleParts) === 2 && is_numeric($titleParts[1])) {
            $batchNo = $titleParts[1];
        }


        $livestockId = $id;
        $livestockVariantId = $request->input('variant_id');
        $shedId = $request->input('shed');
        $assignedQuantity = $request->input('assigned_quantity');
        $assignDate = $request->input('assign_date');
        $description = $request->input('lsh_description');

        $inStockQuantity = $request->input('total_quantity') - $assignedQuantity;


        // Create a new ShedAssign instance
        $shedAssign = new ShedAssign([
            'livestock_id' => $livestockId,
            'livestock_variant_id' => $livestockVariantId,
            'shed_id' => $shedId,
            'assigned_quantity' => $assignedQuantity,
            'instock_quantity' => $inStockQuantity,
            'batch_title' => $batchTitle,
            'batch_no' => $batchNo,
            'assigned_date' => $assignDate,
            'description' => $description,
        ]);

        $shedAssign->save();

        return redirect()->back()->with('message', 'Livestock Assign to Shed Successfully!');
    }

    public function AssignShedData(ShedAssign $data)

    {
        $ShedAssign = $data->latest()->get();
        $ShedAssign->load('livestock','variant','shed');
        return response()->json($ShedAssign);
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
        try {
            $shedAssignDelete = ShedAssign::findOrFail($id);

            $shedAssignDelete->delete();

            return response()->json(['success' => true, 'message' => 'Shed Assign record deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to delete Shed Assign record']);
        }
    }
}

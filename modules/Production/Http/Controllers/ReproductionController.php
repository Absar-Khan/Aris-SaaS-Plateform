<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\LiveStock\Models\LiveStockModel;
use Modules\LivestockVariant\Models\LivestockVariant;
use Modules\Production\Models\Reproduction;
use Modules\Shed\Models\Shed;
use Modules\Shed\Models\ShedAssign;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ReproductionController extends Controller
{
    public function index()
    {
        $reproduction = Reproduction::all();
        return view('production::reproduction.index', compact('reproduction'));
    }

    public function create()
    {
        $shed = Shed::all();
        $assign = ShedAssign::all();
        $livestock = LiveStockModel::all();
        $variant = LivestockVariant::all();
        return view('production::reproduction.create', compact('shed', 'assign', 'livestock', 'variant'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'birth_quantity' => 'required|numeric',
                'selling_price' => 'required|numeric',
            ]);

            $batchTitle = $request->input('new_batch_title');
            $batchNo = '';

            $titleParts = explode('-', $batchTitle);
            if (count($titleParts) === 2 && is_numeric($titleParts[1])) {
                $batchNo = $titleParts[1];
            }

            $reproduction = new Reproduction;
            $reproduction->owner_id = session('current_restaurant_id');
            $reproduction->shedassign_id = $request->batch_id;
            $reproduction->livestockvariant_id = $request->variant_id;
            $reproduction->birth_quantity = $request->birth_quantity;
            $reproduction->birth_date = $request->birth_date;
            $reproduction->new_shed_id = $request->new_shed_id;
            $reproduction->new_batch_no = $batchNo;
            $reproduction->new_batch_title = $batchTitle;
            $reproduction->selling_price = $request->selling_price;
            $reproduction->assign_date = $request->assign_date;
            $reproduction->description = $request->description;
            $reproduction->save();

            $assign = new ShedAssign;
            $assign->livestock_id = $request->livestock_id;
            $assign->livestock_variant_id = $request->variant_id;
            $assign->shed_id = $request->new_shed_id;
            $assign->batch_no = $batchNo;
            $assign->batch_title = $batchTitle;
            $assign->assigned_quantity = $request->birth_quantity;
            $assign->assigned_date = $request->assign_date;
            $assign->description = $request->description;
            $assign->save();

            $notify = [
                'message' => 'Reproduction data stored successfully!',
                'alert-type' => 'success'
            ];
            return redirect()->route('reproduction.index')->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error storing reproduction data: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->route('reproduction.index')->with($notify);
        }
    }

    public function show($id)
    {
        $repo = Reproduction::find($id);
        return view('production::reproduction.show', compact('repo'));
    }

    public function edit($id)
    {
        $shed = Shed::all();
        $repo = Reproduction::find($id);
        return view('production::reproduction.edit', compact('repo', 'shed'));
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'birth_quantity' => 'required|numeric',
                'selling_price' => 'required|numeric',
            ]);

            $batchTitle = $request->input('new_batch_title');
            $batchNo = '';

            $titleParts = explode('-', $batchTitle);
            if (count($titleParts) === 2 && is_numeric($titleParts[1])) {
                $batchNo = $titleParts[1];
            }

            $repo = Reproduction::find($id);
            $repo->shedassign_id = $request->batch_id;
            $repo->livestockvariant_id = $request->variant_id;
            $repo->birth_quantity = $request->birth_quantity;
            $repo->birth_date = $request->birth_date;
            $repo->new_shed_id = $request->new_shed_id;
            $repo->new_batch_no = $batchNo;
            $repo->new_batch_title = $batchTitle;
            $repo->selling_price = $request->selling_price;
            $repo->assign_date = $request->assign_date;
            $repo->description = $request->description;
            $repo->save();

            $assignShedId = $repo->shedassign_id;
            $assign = ShedAssign::find($assignShedId);
            $assign->livestock_id = $request->livestock_id;
            $assign->livestock_variant_id = $request->variant_id;
            $assign->shed_id = $request->new_shed_id;
            $assign->batch_no = $batchNo;
            $assign->batch_title = $batchTitle;
            $assign->assigned_quantity = $request->birth_quantity;
            $assign->assigned_date = $request->assign_date;
            $assign->description = $request->description;
            $assign->save();

            $notify = [
                'message' => 'Reproduction data updated successfully!',
                'alert-type' => 'success'
            ];
            return redirect()->route('reproduction.index')->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error updating reproduction data: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->route('reproduction.index')->with($notify);
        }
    }

    public function destroy($id)
    {
        try {
            $reproduction = Reproduction::findOrFail($id);
            $shedAssignId = $reproduction->shedassign_id;

            // Using Eloquent's destroy method for mass deletion
            ShedAssign::destroy($shedAssignId);
            $reproduction->delete();

            $notify = [
                'message' => 'Reproduction data deleted successfully!',
                'alert-type' => 'success'
            ];
            return redirect()->route('reproduction.index')->with($notify);
        } catch (ModelNotFoundException $e) {
            $notify = [
                'message' => 'Error deleting reproduction data: Record not found',
                'alert-type' => 'error'
            ];
            return redirect()->route('reproduction.index')->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error deleting reproduction data: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->route('reproduction.index')->with($notify);
        }
    }


    public function fetchBatchTitles(Request $request)
    {
        $shedId = $request->input('shed_id');

        $batches = ShedAssign::where('shed_id', $shedId)->pluck('batch_title', 'id');

        return response()->json(['batches' => $batches]);
    }


    public function fetchLivestockVariant(Request $request)
    {
        $batchId = $request->input('batch_id');
        $assignShedData = ShedAssign::where('id', $batchId)->with(['livestock', 'variant'])->first();

        if (!$assignShedData) {
            return response()->json(['error' => 'No data found for the given batch ID'], 404);
        }

        $livestock = $assignShedData->livestock;
        $variant = $assignShedData->variant;
        $data = [
            'livestock' => [
                'id' => $livestock->id,
                'name' => $livestock->name,
            ],
            'variant' => [
                'id' => $variant->id,
                'title' => $variant->title,
            ]
        ];

        return response()->json($data);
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

    ////Edit Ajax function

    public function finalBatchTitles(Request $request)
    {
        $shedId = $request->input('shed_id');

        $batches = ShedAssign::where('shed_id', $shedId)->pluck('batch_title', 'id');

        return response()->json(['batches' => $batches]);
    }
    public function finalLivestockVariant(Request $request)
    {
        $batchId = $request->input('batch_id');
        $assignShedData = ShedAssign::where('id', $batchId)->with(['livestock', 'variant'])->first();

        if (!$assignShedData) {
            return response()->json(['error' => 'No data found for the given batch ID'], 404);
        }

        $livestock = $assignShedData->livestock;
        $variant = $assignShedData->variant;
        $data = [
            'livestock' => [
                'id' => $livestock->id,
                'name' => $livestock->name,
            ],
            'variant' => [
                'id' => $variant->id,
                'title' => $variant->title,
            ]
        ];

        return response()->json($data);
    }
    public function finalNextBatchNumber($shedId)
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
}

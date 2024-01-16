<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\LiveStock\Models\LiveStockModel;
use Modules\LivestockVariant\Models\LivestockVariant;
use Modules\Shed\Models\Shed;
use Modules\Shed\Models\ShedAssign;

class ReproductionController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        return view('production::reproduction.index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        $shed=Shed::all();
        $assign=ShedAssign::all();
        $livestock=LiveStockModel::all();
        $variant=LivestockVariant::all();
        return view('production::reproduction.create',compact('shed','assign','livestock','variant'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        dd($request->all());
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('production::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('production::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        //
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
    $livestock = LivestockModel::where('id', $batchId)->pluck('name', 'id');
    $variants = LivestockVariant::where('id', $batchId)->pluck('title', 'id');

    return response()->json(['livestock' => $livestock, 'variants' => $variants]);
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
}

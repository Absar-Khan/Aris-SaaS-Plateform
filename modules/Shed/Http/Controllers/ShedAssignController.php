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

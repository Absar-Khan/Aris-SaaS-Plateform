<?php

namespace Modules\LiveStock\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\LiveStock\Models\LiveStockModel;

class LiveStockController extends Controller
{

    public function index()

    {
        $livestocks = LiveStockModel::latest()->get();
        return view('live-stock::index', compact('livestocks'));
    }

    public function create()

    {
        return view('live-stock::create');
    }

    public function store(Request $request)

    {
        $validatedData = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
        ]);

        $liveStock = new LiveStockModel([
            'name' => $validatedData['name'],
            'description' => $validatedData['description'],
        ]);

        $liveStock->save();

        return back()->with('message', 'Data added successfully!');
    }

    public function show($id)

    {
        return view('live-stock::show');
    }

    public function edit($id)

    {
        $livestock = LiveStockModel::find($id);
        return response()->json($livestock);
    }

    public function update(Request $request)

    {
        $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
        ]);

        $livestock = LiveStockModel::find($request->input('id'));

        if (!$livestock) {
            return response()->json(['error' => 'Livestock not found'], 404);
        }

        $livestock->update([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
        ]);

        return back()->with(['message' => 'Livestock updated successfully', 'livestock' => $livestock]);
    }

    public function destroy($id)

    {
        LiveStockModel::find($id)
            ->delete();
        return back()->with('message', 'Data deleted successfully!');
    }

    public function createVariant($id)

    {
        $variant = LiveStockModel::find($id);
        return response()->json($variant);
    }

    public function saveVariant(Request $request)

    {
        dd($request->all());
    }
}

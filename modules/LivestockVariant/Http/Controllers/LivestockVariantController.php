<?php

namespace Modules\LivestockVariant\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\LiveStock\Models\LiveStockModel;
use Modules\LivestockVariant\Models\LivestockVariant;

class LivestockVariantController extends Controller
{

    public function index($id)

    {
        $livestock_variants = LivestockVariant::where('livestock_id',$id)->get();
        return view('livestock-variant::index', compact('livestock_variants'));
    }
    public function create($id)

    {
        $variant = LiveStockModel::find($id);
        return response()->json($variant);
    }

    public function store(Request $request)

    {
        $validatedData = $request->validate([
            'id' => 'required|exists:livestocks,id',
            'title' => 'required|string',
            'description' => 'required|string',
        ]);

        $livestock = LiveStockModel::find($validatedData['id']);

        if (!$livestock) {
            return response()->json(['error' => 'Livestock not found'], 404);
        }

        $liveStock_variant = new LivestockVariant([
            'owner_id' => session('current_restaurant_id'),
            'livestock_id' => $validatedData['id'],
            'title' => $validatedData['title'],
            'description' => $validatedData['description'],
        ]);

        $liveStock_variant->save();

        return back()->with('message', 'Data stored successfully!');
    }


    public function edit($id)

    {
        $livestock = LivestockVariant::find($id);
        return response()->json($livestock);
    }

    public function update(Request $request)

    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
        ]);

        $livestock_variant = LivestockVariant::find($request->input('id'));

        if (!$livestock_variant) {
            return response()->json(['error' => 'Livestock Variant not found'], 404);
        }

        $livestock_variant->update([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
        ]);

        return back()->with(['message' => 'Livestock updated successfully', 'livestock' => $livestock_variant]);
    }

    public function destroy($id)

    {
        LivestockVariant::find($id)
            ->delete();
        return back()->with('message', 'Data deleted successfully!');
    }

}

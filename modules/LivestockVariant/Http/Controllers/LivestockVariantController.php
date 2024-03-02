<?php

namespace Modules\LivestockVariant\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\LiveStock\Models\LiveStockModel;
use Modules\LivestockVariant\Models\LivestockVariant;

class LivestockVariantController extends Controller
{

    public function index($id)
    {
        $livestock_variants = LivestockVariant::where('livestock_id', $id)->get();
        return view('livestock-variant::index', compact('livestock_variants'));
    }
    public function create($id)
    {
        $variant = LiveStockModel::find($id);
        return response()->json($variant);
    }

    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'id' => 'required|exists:livestocks,id',
                'title' => 'required|string',
                'description' => 'required|string',
            ]);

            $livestock = LiveStockModel::find($validatedData['id']);

            if (!$livestock) {
                return back()->with('message', 'Livestock not found')->with('alert-type', 'error');
            }

            $liveStock_variant = new LivestockVariant([
                'owner_id' => session('current_restaurant_id'),
                'livestock_id' => $validatedData['id'],
                'title' => $validatedData['title'],
                'description' => $validatedData['description'],
            ]);

            $liveStock_variant->save();

            $notify = [
                'message' => 'LivestockVariant added successfully!',
                'alert-type' => 'success',
            ];

            return back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error adding LivestockVariant: ' . $e->getMessage(),
                'alert-type' => 'error',
            ];

            return back()->with($notify);
        }
    }

    public function edit($id)
    {
        $variant = LivestockVariant::find($id);
        $variant->load('livestock');
        return response()->json($variant);
    }

    public function update(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string',
                'description' => 'required|string',
            ]);

            $livestock_variant = LivestockVariant::find($request->input('id'));

            if (!$livestock_variant) {
                return back()->with('message', 'Livestock Variant not found')->with('alert-type', 'error');
            }

            $livestock_variant->update([
                'title' => $request->input('title'),
                'description' => $request->input('description'),
            ]);

            $notify = [
                'message' => 'Livestock Variant updated successfully',
                'alert-type' => 'success',
                'livestock_variant' => $livestock_variant,
            ];

            return back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error updating Livestock Variant: ' . $e->getMessage(),
                'alert-type' => 'error',
            ];

            return back()->with($notify);
        }
    }


    public function destroy($id)
    {
        try {
            $livestock_variant = LivestockVariant::find($id);

            if (!$livestock_variant) {
                return back()->with('message', 'Livestock Variant not found')->with('alert-type', 'error');
            }

            $livestock_variant->delete();

            $notify = [
                'message' => 'Variant deleted successfully!',
                'alert-type' => 'success',
            ];

            return back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error deleting Variant: ' . $e->getMessage(),
                'alert-type' => 'error',
            ];

            return back()->with($notify);
        }
    }

}

<?php

namespace Modules\LiveStock\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\LiveStock\Models\LiveStockModel;

class LiveStockController extends Controller
{

    public function index()
    {
        $livestocks = LiveStockModel::latest()->get();
        return view('live-stock::index', compact('livestocks'));
    }

    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string',
                'description' => 'required|string',
            ]);

            $liveStock = new LiveStockModel([
                'owner_id' => session('current_restaurant_id'),
                'name' => $validatedData['name'],
                'description' => $validatedData['description'],
            ]);

            $liveStock->save();

            $notify = [
                'message' => 'Data stored successfully!',
                'alert-type' => 'success'
            ];

            return back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Something went wrong!',
                'alert-type' => 'error'
            ];

            return back()->with($notify);
        }
    }

    public function edit($id)
    {
        $livestock = LiveStockModel::find($id);
        return response()->json($livestock);
    }

    public function update(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string',
                'description' => 'required|string',
            ]);

            $livestock = LiveStockModel::find($request->input('id'));

            if (!$livestock) {
                return response()->json(['message' => 'Livestock not found'], 404);
            }

            $livestock->update([
                'name' => $request->input('name'),
                'description' => $request->input('description'),
            ]);

            $notify = [
                'message' => 'Livestock updated successfully',
                'alert-type' => 'success',
                'livestock' => $livestock,
            ];

            return back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Something went wrong!',
                'alert-type' => 'error',
            ];

            return back()->with($notify);
        }
    }


    public function destroy($id)
    {
        try {
            $livestock = LiveStockModel::find($id);

            if (!$livestock) {
                return back()->with('message', 'Livestock not found!')->with('alert-type', 'error');
            }

            $livestock->delete();

            $notify = [
                'message' => 'Data deleted successfully!',
                'alert-type' => 'success',
            ];

            return back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error deleting data: ' . $e->getMessage(),
                'alert-type' => 'error',
            ];

            return back()->with($notify);
        }
    }
}

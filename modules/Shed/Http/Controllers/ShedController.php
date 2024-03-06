<?php

namespace Modules\Shed\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Shed\Models\Shed;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Shed\Models\ShedAssign;
use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ShedController extends Controller
{
    public function index()
    {
        $sheds = Shed::with('assignSheds')->latest()->get();
        return view('shed::index', compact('sheds'));
    }

    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'title' => 'required|string',
                'shed_no' => 'required|string',
                'description' => 'required|string',
            ]);

            $shed = new Shed([
                'owner_id' => session('current_restaurant_id'),
                'title' => $validatedData['title'],
                'sh_no' => $validatedData['shed_no'],
                'description' => $validatedData['description'],
            ]);

            $shed->save();

            $notify = [
                'message' => 'Data stored successfully!',
                'alert-type' => 'success',
            ];

            return back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error storing data: ' . $e->getMessage(),
                'alert-type' => 'error',
            ];

            return back()->withInput()->with($notify);
        }
    }

    public function details($id)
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
        $deaths = ShedAssign::where('shed_id', $id)->latest()->get();
        return view('shed::details', compact('shed_assign','deaths'));
    }


    public function update(Request $request, $id)
    {
        try {
            $validatedData = $request->validate([
                'title' => 'required|string',
                'shed_no' => 'required|string',
                'description' => 'required|string',
            ]);

            $shed = Shed::findOrFail($id);

            $shed->title = $validatedData['title'];
            $shed->sh_no = $validatedData['shed_no'];
            $shed->description = $validatedData['description'];

            $shed->save();

            $notify = [
                'message' => 'Data updated successfully!',
                'alert-type' => 'success',
            ];

            return back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error updating data: ' . $e->getMessage(),
                'alert-type' => 'error',
            ];

            return back()->withInput()->with($notify);
        }
    }


    public function destroy($id)
    {
        try {
            $shed = Shed::findOrFail($id);
            $shed->delete();

            $notify = [
                'message' => 'Data deleted successfully!',
                'alert-type' => 'success',
            ];

            return back()->with($notify);
        } catch (ModelNotFoundException $e) {
            $notify = [
                'message' => 'Data not found!',
                'alert-type' => 'error',
            ];

            return back()->with($notify);
        } catch (QueryException $e) {
            $notify = [
                'message' => 'Error deleting data. Please try again.',
                'alert-type' => 'error',
            ];

            return back()->with($notify);
        }
    }

}

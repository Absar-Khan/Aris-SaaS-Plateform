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
        $shed_assigns = ShedAssign::select('shed_id')
            ->selectRaw('COUNT(shed_id) as shed_count')
            ->selectRaw('SUM(assigned_quantity) as total_assigned_quantity')
            ->selectRaw('SUM(sale_quantity) as total_sale_quantity')
            ->selectRaw('SUM(death_quantity) as total_death_quantity')
            ->selectRaw('SUM(instock_quantity) as total_instock_quantity')
            ->groupBy('shed_id')
            ->get();

        return view('shed::index', compact('shed_assigns'));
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

            return back()->with('message', 'Data stored successfully!');
        } catch (\Exception $e) {
            // Handle exceptions
            return back()->with('error', 'Error storing data. Please try again.');
        }
    }


    public function show($id)

    {
        return view('shed::show');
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

            return back()->with('message', 'Data updated successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error updating data. Please try again.');
        }
    }


    public function destroy($id)

    {
        try {
            $shed = Shed::findOrFail($id);
            $shed->delete();

            return back()->with('message', 'Data deleted successfully!');
        } catch (ModelNotFoundException $e) {
            return back()->with('error', 'Data not found!');
        } catch (QueryException $e) {
            return back()->with('error', 'Error deleting data. Please try again.');
        }
    }
}

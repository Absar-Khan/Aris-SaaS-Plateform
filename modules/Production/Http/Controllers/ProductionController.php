<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Production\Models\ProductionCategory;

class ProductionController extends Controller
{

    public function index()
    {
        $category = ProductionCategory::all();
        return view('production::index', compact('category'));
    }

    public function create()
    {
        return view('production::productioncategory.create_category');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string',
                'description' => 'required|string',
            ]);

            $category = new ProductionCategory;
            $category->owner_id = session('current_restaurant_id');
            $category->name = $request->name;
            $category->description = $request->description;
            $category->save();

            $notify = [
                'message' => 'Production category added successfully!',
                'alert-type' => 'success'
            ];
            return redirect()->route('production.index')->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error adding production category: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->route('production.index')->with($notify);
        }
    }

    public function show($id)
    {
        return view('production::show');
    }

    public function edit($id)
    {
        $category = ProductionCategory::find($id);
        return view('production::productioncategory.edit_category', compact('category'));
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'name' => 'required|string',
                'description' => 'required|string',
            ]);

            $category = ProductionCategory::find($id);

            if (!$category) {
                return redirect()->route('production.index')->with('error', 'Production category not found.');
            }

            $category->name = $request->name;
            $category->description = $request->description;
            $category->save();

            $notify = [
                'message' => 'Production category updated successfully!',
                'alert-type' => 'success'
            ];
            return redirect()->route('production.index')->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error updating production category: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->route('production.index')->with($notify);
        }
    }

    public function destroy($id)
    {
        try {
            $category = ProductionCategory::find($id);

            if (!$category) {
                return redirect()->route('production.index')->with('error', 'Production category not found.');
            }

            $category->delete();

            $notify = [
                'message' => 'Production category deleted successfully!',
                'alert-type' => 'success'
            ];
            return redirect()->route('production.index')->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error deleting production category: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->route('production.index')->with($notify);
        }
    }

}

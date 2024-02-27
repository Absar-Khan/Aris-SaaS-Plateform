<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Production\Models\ProductionCategory;

class ProductionController extends Controller
{

    public function index()
    {
        $category=ProductionCategory::all();
        return view('production::index',compact('category'));
    }

    public function create()
    {
        return view('production::productioncategory.create_category');
    }

    public function store(Request $request)
    {
        $category=new ProductionCategory;
        $category->owner_id = session('current_restaurant_id');
        $category->name=$request->name;
        $category->description=$request->description;
        $category->save();
        return redirect()->route('production.index')->with('message', 'Data stored successfully!');
    }

    public function show($id)
    {
        return view('production::show');
    }

    public function edit($id)
    {
        $category=ProductionCategory::find($id);
        return view('production::productioncategory.edit_category',compact('category'));
    }

    public function update(Request $request, $id)
    {

        $category=ProductionCategory::find($id);
        $category->name=$request->name;
        $category->description=$request->description;
        $category->save();
        return redirect()->route('production.index')->with('message', 'Data updated successfully!');
    }

    public function destroy($id)
    {
        $category=ProductionCategory::find($id);
        $category->delete();
        return redirect()->back()->with('message', 'Data deleted successfully!');
    }
}

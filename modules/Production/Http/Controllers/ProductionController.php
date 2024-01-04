<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Production\Models\ProductionCategory;
use Modules\Shed\Models\ShedAssign;

class ProductionController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $category=ProductionCategory::all();
        return view('production::index',compact('category'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('production::productioncategory.create_category');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $category=new ProductionCategory;
        $category->name=$request->name;
        $category->description=$request->description;
        $category->save();
        return redirect()->route('production.index');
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
        $category=ProductionCategory::find($id);
        return view('production::productioncategory.edit_category',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {

        $category=ProductionCategory::find($id);
        $category->name=$request->name;
        $category->description=$request->description;
        $category->save();
        return redirect()->route('production.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        $category=ProductionCategory::find($id);
        $category->delete();
        return redirect()->back();
    }
}

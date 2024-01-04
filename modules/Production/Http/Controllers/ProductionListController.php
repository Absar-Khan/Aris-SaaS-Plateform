<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Production\Models\Product;
use Modules\Production\Models\ProductionCategory;
use Modules\Setting\Models\Unit;
use Modules\Shed\Models\Shed;
use Modules\Shed\Models\ShedAssign;

class ProductionListController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        return view ('production::index');
    }
    public function AllList()
    {
        $product=Product::all();
        return view('production::productionlist.all_productionlist',compact('product'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        $category=ProductionCategory::all();
        $unit=Unit::all();
        return view('production::productionlist.add_product',compact('category','unit'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $product=new Product;
        $product->productioncategory_id=$request->productioncategory_id;;
        $product->unit_id=$request->unit_id;
        $product->name=$request->name;
        $product->selling_price=$request->selling_price;
        $product->description=$request->description;
        $product->save();
        return redirect()->route('productionlist.alllist');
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
        $category=ProductionCategory::all();
        $unit=Unit::all();
        $product=Product::find($id);
        return view('production::productionlist.edit',compact('product','category','unit'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $product=Product::find($id);
        $product->productioncategory_id=$request->productioncategory_id;;
        $product->unit_id=$request->unit_id;
        $product->name=$request->name;
        $product->selling_price=$request->selling_price;
        $product->description=$request->description;
        $product->save();
        return redirect()->route('productionlist.alllist');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        Product::find($id)
            ->delete();
        return redirect()->back();
    }
    public function AssignProduct($id)
    {
        $assign=ShedAssign::all();
        $shed=Shed::all();
        $product=Product::find($id);
        return view('production::productionlist.assign_product',compact('product','shed','assign'));
    }
    public function ProductDetail($id)
    {
       $product=Product::find($id);
       return view('production::productionlist.details',compact('product'));
    }

    public function fetchBatchTitles(Request $request)
{
    $shedId = $request->input('shed_id');

    // Fetch batch titles based on the selected shed
    $batches = ShedAssign::where('shed_id', $shedId)->pluck('batch_title', 'id');

    return response()->json(['batches' => $batches]);
}
public function AddAssignProduct(Request $request)
{
    dd($request->all());
}
}

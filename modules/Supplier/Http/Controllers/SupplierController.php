<?php

namespace Modules\Supplier\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $sp=Supplier::all();
        return view('supplier::index',compact('sp'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('supplier::supplier.create_supplier');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $sup=new Supplier;
        $sup->name=$request->name;
        $sup->email=$request->email;
        $sup->phone=$request->phone;
        $sup->address=$request->address;
        $sup->description=$request->description;
        if($request->hasFile('image'))
        {
            $image=$request->file('image');
            $imagename=time().'.'.$image->getClientOriginalExtension();
            $image->move('Photos',$imagename);
            $sup->image=$imagename;
            $sup->save();
        }
        return redirect()->route('supplier.index');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('supplier::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        $sup=Supplier::find($id);
        return view('supplier::supplier.edit_supplier',compact('sup'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $sup=Supplier::find($id);
        $sup->name=$request->name;
        $sup->email=$request->email;
        $sup->phone=$request->phone;
        $sup->address=$request->address;
        $sup->description=$request->description;
        if($request->hasFile('image'))
        {
            $image=$request->file('image');
            $imagename=time().'.'.$image->getClientOriginalExtension();
            $image->move('Photos',$imagename);
            $sup->image=$imagename;
            $sup->save();
        }
        return redirect()->route('supplier.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        $sup=Supplier::find($id);
        $sup->delete();
        return redirect()->back();
    }
}

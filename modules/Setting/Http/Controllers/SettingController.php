<?php

namespace Modules\Setting\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\LiveStock\Models\LiveStockModel;
use Modules\Setting\Models\LiveStockSetting;
use Modules\Setting\Models\Unit;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        return view('setting::index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        $find=LiveStockSetting::find(1);
        return view('setting::Setting.create',compact('find'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request,$id)
    {
        $data=LiveStockSetting::find($id);
        $data->name=$request->name;
        $data->currency=$request->currency;
        $data->title=$request->title;
        $data->unit=$request->unit;
        $data->address=$request->address;
        $data->date=$request->date;
        $data->phone=$request->name;
        $data->login=$request->login_title;
        $data->email=$request->email;
        $imagePath=$request->file('image')->storeAs('images','public');
        $data->image=$imagePath;
        $data->save();
        return redirect()->back()->with('success','Settings Updated Successfully!');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show()
    {
        $units=Unit::all();
        return view('setting::unitsetup.unitsetup',compact('units'));
    }

    public function storeUnit(Request $request){
        $data=new Unit();
        $data->name=$request->name;
        $data->description=$request->description;
        $data->save();
        return redirect()->back();
;    }
    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('setting::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $data=Unit::find($id);
        $data->name=$request->name;
        $data->description=$request->description;
        $data->save();
        return redirect()->back()->with('success','Product Unit Updated!');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        Unit::destroy($id);
        return redirect()->back();
    }
    public function display(){
        return view('setting::language.language');
    }
    public function backupview(){
        return view('setting::backup.create');
    }
}

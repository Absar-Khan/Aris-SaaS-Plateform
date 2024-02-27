<?php

namespace Modules\Setting\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Setting\Models\LiveStockSetting;
use Modules\Setting\Models\Unit;

class SettingController extends Controller
{
    public function index()
    {
        return view('setting::index');
    }

    public function create()
    {
        $find = LiveStockSetting::find(1);
        return view('setting::Setting.create', compact('find'));
    }

    public function store(Request $request, $id)
    {
        $data = LiveStockSetting::find($id);
        $data->owner_id = session('current_restaurant_id');
        $data->name = $request->name;
        $data->currency = $request->currency;
        $data->title = $request->title;
        $data->unit = $request->unit;
        $data->address = $request->address;
        $data->date = $request->date;
        $data->phone = $request->name;
        $data->login = $request->login_title;
        $data->email = $request->email;
        $imagePath = $request->file('image')->storeAs('images', 'public');
        $data->image = $imagePath;
        $data->save();
        return redirect()->back()->with('success', 'Settings Updated Successfully!');
    }

    public function show()
    {
        $units = Unit::all();
        return view('setting::unitsetup.unitsetup', compact('units'));
    }

    public function storeUnit(Request $request)
    {
        $data = new Unit();
        $data->owner_id = session('current_restaurant_id');
        $data->name = $request->name;
        $data->description = $request->description;
        $data->save();
        return redirect()->back()->with('message', 'Data stored successfully');
    }

    public function edit($id)
    {
        return view('setting::edit');
    }


    public function update(Request $request, $id)
    {
        $data = Unit::find($id);
        $data->name = $request->name;
        $data->description = $request->description;
        $data->save();
        return redirect()->back()->with('success', 'Product Unit Updated!');
    }


    public function destroy($id)
    {
        Unit::destroy($id);
        return redirect()->back();
    }
    public function display()
    {
        return view('setting::language.language');
    }
    public function backupview()
    {
        return view('setting::backup.create');
    }
}

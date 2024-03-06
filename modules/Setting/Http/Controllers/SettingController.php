<?php

namespace Modules\Setting\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Setting\Models\LiveStockSetting;
use Modules\Setting\Models\Unit;
use Illuminate\Validation\ValidationException;

class SettingController extends Controller
{
    public function index()
    {
        return view('setting::index');
    }

    public function create()
    {
        $setting = LiveStockSetting::first();
        return view('setting::Setting.create', compact('setting'));
    }

    public function store(Request $request, $id)
    {
        try {
            $request->validate([
                'name' => 'required|string',
                'currency' => 'required|string',
                'title' => 'required|string',
                'unit' => 'required|string',
                'address' => 'required|string',
                'date' => 'required|date',
                'phone' => 'required|string',
                'login_title' => 'required|string',
                'email' => 'required|email',
                'image' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            $data = LiveStockSetting::updateOrCreate(
                ['id' => $id],
                [
                    'owner_id' => session('current_restaurant_id'),
                    'name' => $request->name,
                    'currency' => $request->currency,
                    'title' => $request->title,
                    'unit' => $request->unit,
                    'address' => $request->address,
                    'date' => $request->date,
                    'phone' => $request->phone,
                    'login' => $request->login_title,
                    'email' => $request->email,
                ]
            );

            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->storeAs('images', 'public');
                $data->image = $imagePath;
                $data->save();
            }

            $notify = [
                'message' => 'Settings Updated Successfully!',
                'alert-type' => 'success',
            ];
            return redirect()->back()->with($notify);
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error updating settings: ' . $e->getMessage(),
                'alert-type' => 'error',
            ];
            return redirect()->back()->withInput()->with($notify);
        }
    }

    public function show()
    {
        $units = Unit::all();
        return view('setting::unitsetup.unitsetup', compact('units'));
    }

    public function storeUnit(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string',
                'description' => 'nullable|string',
            ]);

            $data = new Unit();
            $data->owner_id = session('current_restaurant_id');
            $data->name = $request->name;
            $data->description = $request->description;
            $data->save();

            $notify = [
                'message' => 'Data stored successfully!',
                'alert-type' => 'success'
            ];

            return redirect()->back()->with($notify);
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error storing unit data: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->back()->withInput()->with($notify);
        }
    }

    public function edit($id)
    {
        return view('setting::edit');
    }


    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'name' => 'required|string',
                'description' => 'nullable|string',
            ]);

            $data = Unit::find($id);

            if (!$data) {
                throw new \Exception('Unit not found.');
            }

            $data->name = $request->name;
            $data->description = $request->description;
            $data->save();

            $notify = [
                'message' => 'Product Unit updated successfully!',
                'alert-type' => 'success'
            ];

            return redirect()->back()->with($notify);
        } catch (ValidationException $e) {
            $notify = [
                'message' => 'Validation error while updating unit data.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->withErrors($e->validator)->withInput()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error updating unit data: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->back()->withInput()->with($notify);
        }
    }

    public function destroy($id)
    {
        try {
            $unit = Unit::find($id);

            if (!$unit) {
                throw new \Exception('Unit not found.');
            }

            $unit->delete();

            $notify = [
                'message' => 'Product Unit deleted successfully!',
                'alert-type' => 'success'
            ];

            return redirect()->back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error deleting unit: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return redirect()->back()->with($notify);
        }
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

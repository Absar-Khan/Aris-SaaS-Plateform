<?php

namespace Modules\Shed\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Shed\Models\Shed;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;

class ShedController extends Controller
{

    public function index()

    {
        $sheds = Shed::latest()->get();
        return view('shed::index', compact('sheds'));
    }


    public function create()

    {
        return view('shed::create');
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


    public function edit($id)

    {
        return view('shed::edit');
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

    public function list()

    {
        dd('ok');
        // return view('shed.assign_shed::index');
    }
}

<?php

namespace Modules\Vaccine\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Vaccine\Models\VaccineWasted;

class VaccineWastedController extends Controller
{

    public function index()

    {
        return view('vaccine::index');
    }


    public function create()

    {
        return view('vaccine::create');
    }


    public function store(Request $request, $id)

    {
        try {
            $quantity = $request->quantity;

            $validatedData = $request->validate([
                'quantity' => 'required|numeric',
                'description' => 'nullable|string|max:1000',
            ]);

            $vaccineWasted = VaccineWasted::firstOrNew(['vaccine_id' => $id]);

            $vaccineWasted->quantity += $quantity;
            $vaccineWasted->description = $validatedData['description'];

            $vaccineWasted->save();

            return back()->with(['message' => 'Vaccine Wasted created/updated successfully'], 201);
        } catch (\Exception $e) {
            return back()->with(['error' => 'Failed to create/update vaccine Wasted.'], 500);
        }
    }



    public function show($id)

    {
        return view('vaccine::show');
    }


    public function edit($id)

    {
        return view('vaccine::edit');
    }


    public function update(Request $request, $id)

    {
        //
    }


    public function destroy($id)

    {
        //
    }
}

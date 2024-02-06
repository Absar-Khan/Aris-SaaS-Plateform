<?php

namespace Modules\Vaccine\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Vaccine\Models\Vaccine;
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

            $vaccine = Vaccine::findOrFail($id);

            $vaccineWasted = VaccineWasted::create([
                'vaccine_id' => $id,
                'quantity' => $quantity,
                'description' => $validatedData['description'],
            ]);

            if ($vaccineWasted->wasRecentlyCreated) {
                $vaccine->wasted_quantity += $quantity;
                $vaccine->instock_quantity -= $quantity;
                $vaccine->update();
            }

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

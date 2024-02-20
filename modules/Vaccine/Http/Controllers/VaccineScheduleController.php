<?php

namespace Modules\Vaccine\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class VaccineScheduleController extends Controller
{
    public function index()
    {
        return view('vaccine::schedule.index');
    }

    public function create()
    {
        return view('vaccine::create');
    }

    public function store(Request $request)
    {
        //
    }

    public function show()
    {
        return view('vaccine::schedule.show');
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

<?php

namespace Modules\Shed\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Shed\Models\ShedAssign;

class ShedDeathController extends Controller
{

    public function index()
    {
        $shed_assigns = ShedAssign::latest()->get();
        return view('shed::death.index', compact('shed_assigns'));
    }


    public function create()
    {
        return view('shed::create');
    }


    public function store(Request $request)
    {
        //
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
        //
    }


    public function destroy($id)
    {
        //
    }
}

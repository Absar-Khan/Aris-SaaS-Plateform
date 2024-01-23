<?php

namespace Modules\FoodHistory\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;

class FoodHistoryController extends Controller
{

    public function index()
    {
        return view('food-history::index');
    }


    public function create()
    {
        return view('food-history::create');
    }


    public function store(Request $request)
    {
        //
    }


    public function show($id)
    {
        return view('food-history::show');
    }


    public function edit($id)
    {
        return view('food-history::edit');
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

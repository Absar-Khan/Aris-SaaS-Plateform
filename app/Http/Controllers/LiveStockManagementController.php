<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LiveStockManagementController extends Controller
{
    public function index()
    {
        return view('livestockmanagement.index');
    }

    public function livestock()

    {
        dd(123);
    }
}

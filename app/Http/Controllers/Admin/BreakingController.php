<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class BreakingController extends Controller
{
    public function BreakingList()
    {
        return view('admin.backend.breaking.breaking_list');
    } // End Method

    public function BreakingAdd()
    {
        return view('admin.backend.breaking.breaking_add');
    } // End Method

    public function BreakingEdit()
    {
        return view('admin.backend.breaking.breaking_edit');
    } // End Method
}

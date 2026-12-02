<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class EpaperController extends Controller
{
    public function EpaperList()
    {
        return view('admin.backend.epaper.epaper_list');
    } // End Method

    public function EpaperAdd()
    {
        return view('admin.backend.epaper.epaper_add');
    } // End Method

    public function EpaperEdit()
    {
        return view('admin.backend.epaper.epaper_edit');
    } // End Method
}

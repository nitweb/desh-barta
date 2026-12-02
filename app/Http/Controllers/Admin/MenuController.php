<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class MenuController extends Controller
{
    public function MenuList()
    {
        return view('admin.backend.menu.menu_list');
    } // End Method

    public function MenuAdd()
    {
        return view('admin.backend.menu.menu_add');
    } // End Method

    public function MenuEdit()
    {
        return view('admin.backend.menu.menu_edit');
    } // End Method
}

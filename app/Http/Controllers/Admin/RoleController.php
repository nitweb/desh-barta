<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class RoleController extends Controller
{
    public function RoleList()
    {
        return view('admin.backend.role.role_list');
    } // End Method

    public function RoleAdd()
    {
        return view('admin.backend.role.role_add');
    } // End Method

    public function RoleEdit()
    {
        return view('admin.backend.role.role_edit');
    } // End Method
}

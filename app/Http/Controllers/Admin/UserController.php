<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function UserList()
    {
        return view('admin.backend.user.user_list');
    } // End Method

    public function UserAdd()
    {
        return view('admin.backend.user.user_add');
    } // End Method

    public function UserEdit()
    {
        return view('admin.backend.user.user_edit');
    } // End Method
}

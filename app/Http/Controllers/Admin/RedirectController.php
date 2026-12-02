<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class RedirectController extends Controller
{
    public function RedirectAdd()
    {
        return view('admin.backend.redirect.redirect_add');
    } // End Method

    public function RedirectEdit()
    {
        return view('admin.backend.redirect.redirect_edit');
    } // End Method
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class NotFoundController extends Controller
{
    public function NotFoundList()
    {
        return view('admin.backend.not_found.not_found_list');
    } // End Method
}

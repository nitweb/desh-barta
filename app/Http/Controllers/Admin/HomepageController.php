<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class HomepageController extends Controller
{
    public function HomepageList()
    {
        return view('admin.backend.homepage.homepage_list');
    } // End Method
}

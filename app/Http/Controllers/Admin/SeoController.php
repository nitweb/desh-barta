<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class SeoController extends Controller
{
    public function SeoList()
    {
        return view('admin.backend.seo.seo_list');
    } // End Method
}

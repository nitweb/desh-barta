<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class AdController extends Controller
{
    public function AdList()
    {
        return view('admin.backend.ad.ad_list');
    } // End Method

    public function AdAdd()
    {
        return view('admin.backend.ad.ad_add');
    } // End Method

    public function AdEdit()
    {
        return view('admin.backend.ad.ad_edit');
    } // End Method
}

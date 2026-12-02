<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class PageController extends Controller
{
    public function PageList()
    {
        return view('admin.backend.page.page_list');
    } // End Method

    public function PageAdd()
    {
        return view('admin.backend.page.page_add');
    } // End Method

    public function PageEdit()
    {
        return view('admin.backend.page.page_edit');
    } // End Method
}

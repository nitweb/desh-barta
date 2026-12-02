<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class TagController extends Controller
{
    public function TagList()
    {
        return view('admin.backend.tag.tag_list');
    } // End Method

    public function TagAdd()
    {
        return view('admin.backend.tag.tag_add');
    } // End Method

    public function TagEdit()
    {
        return view('admin.backend.tag.tag_edit');
    } // End Method
}

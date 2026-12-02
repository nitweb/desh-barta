<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class MediaController extends Controller
{
    public function MediaList()
    {
        return view('admin.backend.media.media_list');
    } // End Method

    public function MediaAdd()
    {
        return view('admin.backend.media.media_add');
    } // End Method

    public function MediaEdit()
    {
        return view('admin.backend.media.media_edit');
    } // End Method
}

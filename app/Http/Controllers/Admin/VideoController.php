<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class VideoController extends Controller
{
    public function VideoList()
    {
        return view('admin.backend.video.video_list');
    } // End Method

    public function VideoAdd()
    {
        return view('admin.backend.video.video_add');
    } // End Method

    public function VideoEdit()
    {
        return view('admin.backend.video.video_edit');
    } // End Method
}

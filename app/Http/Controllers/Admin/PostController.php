<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class PostController extends Controller
{
    public function PostList()
    {
        return view('admin.backend.post.post_list');
    } // End Method

    public function PostAdd()
    {
        return view('admin.backend.post.post_add');
    } // End Method

    public function PostEdit()
    {
        return view('admin.backend.post.post_edit');
    } // End Method
}

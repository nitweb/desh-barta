<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class CommentController extends Controller
{
    public function CommentList()
    {
        return view('admin.backend.comment.comment_list');
    } // End Method

    public function CommentEdit()
    {
        return view('admin.backend.comment.comment_edit');
    } // End Method
}

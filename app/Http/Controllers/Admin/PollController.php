<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class PollController extends Controller
{
    public function PollList()
    {
        return view('admin.backend.poll.poll_list');
    } // End Method

    public function PollAdd()
    {
        return view('admin.backend.poll.poll_add');
    } // End Method

    public function PollEdit()
    {
        return view('admin.backend.poll.poll_edit');
    } // End Method
}

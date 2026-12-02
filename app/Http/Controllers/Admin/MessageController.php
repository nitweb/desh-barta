<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class MessageController extends Controller
{
    public function MessageList()
    {
        return view('admin.backend.message.message_list');
    } // End Method

    public function MessageView()
    {
        return view('admin.backend.message.message_view');
    } // End Method
}

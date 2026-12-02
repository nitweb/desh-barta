<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class SubscriberController extends Controller
{
    public function SubscriberAdd()
    {
        return view('admin.backend.subscriber.subscriber_add');
    } // End Method

    public function SubscriberEdit()
    {
        return view('admin.backend.subscriber.subscriber_edit');
    } // End Method
}

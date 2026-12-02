<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class WidgetController extends Controller
{
    public function WidgetList()
    {
        return view('admin.backend.widget.widget_list');
    } // End Method
}

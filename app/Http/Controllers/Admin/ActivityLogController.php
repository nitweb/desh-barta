<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class ActivityLogController extends Controller
{
    public function ActivityLogList()
    {
        return view('admin.backend.activity_log.activity_log_list');
    } // End Method
}

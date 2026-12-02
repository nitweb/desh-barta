<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class AnalyticsController extends Controller
{
    public function AnalyticsList()
    {
        return view('admin.backend.analytics.analytics_list');
    } // End Method
}

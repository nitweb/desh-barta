<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class SettingController extends Controller
{
    public function SettingList()
    {
        return view('admin.backend.setting.setting_list');
    } // End Method
}

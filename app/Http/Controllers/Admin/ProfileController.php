<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class ProfileController extends Controller
{
    public function ProfileList()
    {
        return view('admin.backend.profile.profile_list');
    } // End Method
}

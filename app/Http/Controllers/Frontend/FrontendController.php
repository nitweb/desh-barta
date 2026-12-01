<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function AboutUs()
    {
        return view('frontend.pages.about_us');
    } // End Method

    public function ContactUs()
    {
        return view('frontend.pages.contact_us');
    } // End Method
}

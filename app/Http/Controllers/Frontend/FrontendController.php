<?php

namespace App\Http\Controllers\Frontend;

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

    public function Advertise()
    {
        return view('frontend.pages.advertise');
    } // End Method

    public function Careers()
    {
        return view('frontend.pages.careers');
    } // End Method

    public function PrivacyPolicy()
    {
        return view('frontend.pages.privacy_policy');
    } // End Method

    public function TermsOfUse()
    {
        return view('frontend.pages.terms_of_use');
    } // End Method

    public function Sitemap()
    {
        return view('frontend.pages.sitemap');
    } // End Method

    public function Search()
    {
        return view('frontend.pages.search');
    } // End Method

    public function Archive()
    {
        return view('frontend.pages.archive');
    } // End Method
}

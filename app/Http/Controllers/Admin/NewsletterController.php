<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class NewsletterController extends Controller
{
    public function NewsletterList()
    {
        return view('admin.backend.newsletter.newsletter_list');
    } // End Method
}

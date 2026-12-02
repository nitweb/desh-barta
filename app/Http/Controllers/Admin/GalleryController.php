<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class GalleryController extends Controller
{
    public function GalleryList()
    {
        return view('admin.backend.gallery.gallery_list');
    } // End Method

    public function GalleryAdd()
    {
        return view('admin.backend.gallery.gallery_add');
    } // End Method

    public function GalleryEdit()
    {
        return view('admin.backend.gallery.gallery_edit');
    } // End Method
}

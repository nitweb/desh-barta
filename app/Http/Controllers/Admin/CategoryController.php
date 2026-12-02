<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    public function CategoryList()
    {
        return view('admin.backend.category.category_list');
    } // End Method

    public function CategoryAdd()
    {
        return view('admin.backend.category.category_add');
    } // End Method

    public function CategoryEdit()
    {
        return view('admin.backend.category.category_edit');
    } // End Method
}

<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $data_category = Category::all();

        return view('pages.category.index', [
            'data_category' => $data_category,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        return view('admin.products.index', ['categories' => $categories]);
    }

    public function show(Category $category)
    {
        $products = $category->products()->with('category')->get();

        return view('admin.products.show', [
            'category' => $category,
            'products' => $products
        ]);
    }
}

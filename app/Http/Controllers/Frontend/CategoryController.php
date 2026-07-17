<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{

    /**
     * Display all categories.
     */
    public function index()
    {
        $categories = Category::where('status', 1)
            ->latest()
            ->paginate(12);

        return view(
            'frontend.categories.index',
            compact('categories')
        );
    }

    /**
     * Display products of a category.
     */
    public function show(Category $category)
    {
        $products = $category->products()
            ->where('status', 1)
            ->latest()
            ->paginate(12);

        return view(
            'frontend.categories.show',
            compact('category', 'products')
        );
    }
}


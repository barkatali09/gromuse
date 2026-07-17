<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Cache::rememberForever('home_categories', function () {

            return Category::select(
                'id',
                'name',
                'slug',
                'image'
            )
                ->where('status', true)
                ->latest()
                ->take(8)
                ->get();
        });

        $products = Cache::rememberForever('home_products', function () {

            return Product::select(
                'id',
                'category_id',
                'name',
                'description',
                'slug',
                'price',
                'sale_price',
                'image',
                'stock'
            )
                ->with('category:id,name')
                ->where('status', true)
                ->latest()
                ->take(8)
                ->get();
        });

        return view(
            'frontend.home',
            compact(
                'categories',
                'products'
            )
        );
    }
}

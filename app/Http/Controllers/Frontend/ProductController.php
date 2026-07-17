<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    public function show($slug)
    {
        $product = Cache::remember(
            "product_{$slug}",
            now()->addHour(),
            function () use ($slug) {

                return Product::select(
                    'id',
                    'category_id',
                    'name',
                    'slug',
                    'description',
                    'price',
                    'sale_price',
                    'stock',
                    'image',
                    'status',
                    'created_at'
                )
                    ->with([

                        'category:id,name,slug',

                        'reviews' => function ($query) {

                            $query->approved()
                                ->select(
                                    'id',
                                    'product_id',
                                    'user_id',
                                    'rating',
                                    'comment',
                                    'created_at'
                                )
                                ->with('user:id,name')
                                ->latest();
                        }

                    ])
                    ->where('slug', $slug)
                    ->where('status', true)
                    ->firstOrFail();
            }
        );

        $relatedProducts = Cache::remember(
            "related_products_{$product->id}",
            now()->addHour(),
            function () use ($product) {

                return Product::select(
                    'id',
                    'name',
                    'slug',
                    'price',
                    'sale_price',
                    'image'
                )
                    ->where('category_id', $product->category_id)
                    ->where('status', true)
                    ->where('id', '!=', $product->id)
                    ->latest()
                    ->take(4)
                    ->get();
            }
        );

        return view(
            'frontend.shop.details',
            compact(
                'product',
                'relatedProducts'
            )
        );
    }

    public function category($slug)
    {
        $category = Cache::remember(
            "category_{$slug}",
            now()->addHours(6),
            function () use ($slug) {

                return Category::select(
                    'id',
                    'name',
                    'slug'
                )
                    ->where('slug', $slug)
                    ->firstOrFail();
            }
        );

        $products = Product::select(
            'id',
            'category_id',
            'name',
            'slug',
            'price',
            'sale_price',
            'image',
            'stock'
        )
            ->with('category:id,name')
            ->where('category_id', $category->id)
            ->where('status', true)
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view(
            'frontend.shop.index',
            compact(
                'category',
                'products'
            )
        );
    }
}

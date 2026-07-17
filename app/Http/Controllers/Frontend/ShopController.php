<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()
            ->select(
                'id',
                'category_id',
                'name',
                'description',
                'slug',
                'price',
                'sale_price',
                'image',
                'stock',
                'status',
                'created_at'
            )
            ->with('category:id,name')
            ->where('status', true);

        if ($request->filled('search')) {

            $query->where(
                'name',
                'like',
                '%' . trim($request->search) . '%'
            );
        }

        $products = $query
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view(
            'frontend.shop.index',
            compact('products')
        );
    }
}

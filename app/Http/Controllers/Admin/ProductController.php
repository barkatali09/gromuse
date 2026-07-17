<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{

    public function index()
    {
        $products = Product::select(
            'id',
            'category_id',
            'brand_id',
            'name',
            'slug',
            'price',
            'sale_price',
            'stock',
            'status',
            'image',
            'created_at'
        )
            ->with([
                'category:id,name',
                'brand:id,name'
            ])
            ->latest()
            ->paginate(10);

        return view(
            'admin.products.index',
            compact('products')
        );
    }



    public function create()
    {
        $categories = Cache::rememberForever(
            'product_form_categories',
            fn() => Category::select('id', 'name')
                ->orderBy('name')
                ->get()
        );

        $brands = Cache::rememberForever(
            'product_form_brands',
            fn() => Brand::select('id', 'name')
                ->orderBy('name')
                ->get()
        );

        return view(
            'admin.products.create',
            compact(
                'categories',
                'brands'
            )
        );
    }




    public function store(Request $request)
    {
        $data = $request->validate([

            'category_id' => ['required', 'exists:categories,id'],

            'brand_id' => ['nullable', 'exists:brands,id'],

            'name' => ['required', 'max:255'],

            'slug' => ['required', 'unique:products'],

            'description' => ['nullable'],

            'price' => ['required', 'numeric', 'min:0'],

            'sale_price' => ['nullable', 'numeric', 'lte:price'],

            'stock' => ['required', 'integer', 'min:0'],

            'image' => ['nullable', 'image', 'max:2048'],

        ]);

        DB::transaction(function () use ($request, &$data) {

            if ($request->hasFile('image')) {

                $data['image'] = $request
                    ->file('image')
                    ->store('products', 'public');
            }

            $data['status'] = $request->boolean('status');

            Product::create($data);
        });

        $this->clearProductCaches();

        return redirect()
            ->route('admin.products.index')
            ->with(
                'success',
                'Product created successfully.'
            );
    }




    public function edit(Product $product)
    {

        $categories = Category::all();

        $brands = Brand::all();



        return view(
            'admin.products.edit',
            compact(
                'product',
                'categories',
                'brands'
            )
        );
    }





    public function update(Request $request, Product $product)
    {
        $data = $request->validate([

            'category_id' => ['required', 'exists:categories,id'],

            'brand_id' => ['nullable', 'exists:brands,id'],

            'name' => ['required', 'max:255'],

            'slug' => [
                'required',
                Rule::unique('products')->ignore($product->id)
            ],

            'description' => ['nullable'],

            'price' => ['required', 'numeric', 'min:0'],

            'sale_price' => ['nullable', 'numeric', 'lte:price'],

            'stock' => ['required', 'integer', 'min:0'],

            'image' => ['nullable', 'image', 'max:2048'],

        ]);

        DB::transaction(function () use ($request, $product, &$data) {

            if ($request->hasFile('image')) {

                if (
                    $product->image &&
                    Storage::disk('public')->exists($product->image)
                ) {
                    Storage::disk('public')->delete($product->image);
                }

                $data['image'] = $request
                    ->file('image')
                    ->store('products', 'public');
            }

            $data['status'] = $request->boolean('status');

            $product->update($data);
        });

        $this->clearProductCaches();

        return redirect()
            ->route('admin.products.index')
            ->with(
                'success',
                'Product updated successfully.'
            );
    }





    public function destroy(Product $product)
    {
        DB::transaction(function () use ($product) {

            if (
                $product->image &&
                Storage::disk('public')->exists($product->image)
            ) {
                Storage::disk('public')->delete($product->image);
            }

            $product->delete();
        });

        $this->clearProductCaches();

        return back()->with(
            'success',
            'Product deleted successfully.'
        );
    }
    protected function clearProductCaches(): void
    {
        Cache::forget('home_products');
        Cache::forget('dashboard_stats');
        Cache::forget('product_form_categories');
        Cache::forget('product_form_brands');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{


    public function index()
    {

        $categories = Cache::remember(
            'admin_categories_page_' . request('page', 1),
            now()->addMinutes(10),
            function () {

                return Category::latest()
                    ->paginate(10);
            }
        );


        return view(
            'admin.categories.index',
            compact('categories')
        );
    }





    public function create()
    {
        return view('admin.categories.create');
    }





    public function store(Request $request)
    {


        $data = $request->validate([

            'name' => 'required|string|max:255|unique:categories,name',

            'image' => 'nullable|image|max:2048',

            'status' => 'nullable|boolean'

        ]);




        if ($request->hasFile('image')) {

            $data['image'] =
                $request->file('image')
                ->store('categories', 'public');
        }




        $data['status'] =
            $request->boolean('status');




        Category::create($data);



        // Clear cache

        Cache::forget('admin_categories_page_1');



        return redirect()
            ->route('admin.categories.index')
            ->with(
                'success',
                'Category created successfully.'
            );
    }





    public function edit(Category $category)
    {

        return view(
            'admin.categories.edit',
            compact('category')
        );
    }





    public function update(
        Request $request,
        Category $category
    ) {


        $data = $request->validate([

            'name' =>
            'required|string|max:255|unique:categories,name,' . $category->id,

            'image' =>
            'nullable|image|max:2048',

            'status' =>
            'nullable|boolean'

        ]);




        if ($request->hasFile('image')) {


            if ($category->image) {

                Storage::disk('public')
                    ->delete($category->image);
            }



            $data['image'] =
                $request->file('image')
                ->store('categories', 'public');
        }



        $data['status'] =
            $request->boolean('status');



        $category->update($data);



        Cache::forget('admin_categories_page_1');



        return redirect()
            ->route('admin.categories.index')
            ->with(
                'success',
                'Category updated successfully.'
            );
    }





    public function destroy(Category $category)
    {


        if ($category->products()->exists()) {


            return redirect()
                ->route('admin.categories.index')
                ->with(
                    'error',
                    'Category contains products.'
                );
        }




        if ($category->image) {

            Storage::disk('public')
                ->delete($category->image);
        }



        $category->delete();



        Cache::forget('admin_categories_page_1');



        return redirect()
            ->route('admin.categories.index')
            ->with(
                'success',
                'Category deleted successfully.'
            );
    }
}

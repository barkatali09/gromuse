@extends('admin.layouts.app')

@section('content')

<h2>
    Add Product
</h2>


<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="mt-4">

    @csrf


    <div class="mb-3">

        <label class="form-label">
            Category
        </label>

        <select name="category_id" class="form-control">

            <option value="">
                Select Category
            </option>

            @foreach($categories as $category)

            <option value="{{ $category->id }}">
                {{ $category->name }}
            </option>

            @endforeach

        </select>

    </div>



    <div class="mb-3">

        <label class="form-label">
            Brand
        </label>

        <select name="brand_id" class="form-control">

            <option value="">
                Select Brand
            </option>

            @foreach($brands as $brand)

            <option value="{{ $brand->id }}">
                {{ $brand->name }}
            </option>

            @endforeach

        </select>

    </div>



    <div class="mb-3">

        <label>
            Product Name
        </label>

        <input type="text" name="name" class="form-control">

    </div>



    <div class="mb-3">

        <label>
            Slug
        </label>

        <input type="text" name="slug" class="form-control">

    </div>



    <div class="mb-3">

        <label>
            Description
        </label>

        <textarea name="description" class="form-control" rows="4"></textarea>

    </div>



    <div class="row">


        <div class="col-md-6 mb-3">

            <label>
                Price
            </label>

            <input type="number" name="price" class="form-control">

        </div>



        <div class="col-md-6 mb-3">

            <label>
                Sale Price
            </label>

            <input type="number" name="sale_price" class="form-control">

        </div>


    </div>




    <div class="mb-3">

        <label>
            Stock
        </label>

        <input type="number" name="stock" class="form-control">

    </div>




    <div class="mb-3">

        <label>
            Product Image
        </label>

        <input type="file" name="image" class="form-control">

    </div>




    <div class="form-check mb-4">

        <input type="checkbox" name="status" value="1" checked class="form-check-input">

        <label>
            Active
        </label>

    </div>



    <button class="btn btn-dark">

        Save Product

    </button>


    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">

        Cancel

    </a>


</form>


@endsection
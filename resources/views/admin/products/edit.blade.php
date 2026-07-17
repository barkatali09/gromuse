@extends('admin.layouts.app')

@section('content')

<h2>
    Edit Product
</h2>


<form action="{{ route('admin.products.update',$product) }}" method="POST" enctype="multipart/form-data">

    @csrf
    @method('PUT')


    <div class="mb-3">

        <label>
            Category
        </label>

        <select name="category_id" class="form-control">

            @foreach($categories as $category)

            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected':'' }}

                >

                {{ $category->name }}

            </option>

            @endforeach

        </select>

    </div>



    <div class="mb-3">

        <label>
            Brand
        </label>

        <select name="brand_id" class="form-control">


            @foreach($brands as $brand)

            <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected':'' }}

                >

                {{ $brand->name }}

            </option>

            @endforeach


        </select>

    </div>



    <div class="mb-3">

        <label>
            Product Name
        </label>

        <input type="text" name="name" class="form-control" value="{{ $product->name }}">

    </div>



    <div class="mb-3">

        <label>
            Slug
        </label>

        <input type="text" name="slug" class="form-control" value="{{ $product->slug }}">

    </div>



    <div class="mb-3">

        <label>
            Description
        </label>

        <textarea name="description" class="form-control" rows="4">{{ $product->description }}</textarea>

    </div>



    <div class="row">


        <div class="col-md-6 mb-3">

            <label>
                Price
            </label>

            <input type="number" name="price" value="{{ $product->price }}" class="form-control">

        </div>



        <div class="col-md-6 mb-3">

            <label>
                Sale Price
            </label>

            <input type="number" name="sale_price" value="{{ $product->sale_price }}" class="form-control">

        </div>


    </div>




    <div class="mb-3">

        <label>
            Stock
        </label>

        <input type="number" name="stock" value="{{ $product->stock }}" class="form-control">

    </div>




    @if($product->image)

    <div class="mb-3">

        <img src="{{ asset('storage/'.$product->image) }}" width="100">

    </div>

    @endif



    <div class="mb-3">

        <label>
            Change Image
        </label>

        <input type="file" name="image" class="form-control">

    </div>




    <div class="form-check mb-3">

        <input type="checkbox" name="status" value="1" {{ $product->status ? 'checked':'' }}

        class="form-check-input">


        <label>
            Active
        </label>


    </div>




    <button class="btn btn-primary">

        Update Product

    </button>


    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">

        Cancel

    </a>


</form>


@endsection
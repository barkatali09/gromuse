@extends('admin.layouts.app')

@section('content')


<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>
        Products
    </h2>


    <a href="{{ route('admin.products.create') }}" class="btn btn-success">
        <i class="fa fa-plus me-2"></i>
        Add Product

    </a>

</div>



@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif




<table class="table table-bordered table-hover">


    <thead>

        <tr>

            <th>
                Image
            </th>


            <th>
                Name
            </th>


            <th>
                Category
            </th>


            <th>
                Brand
            </th>


            <th>
                Price
            </th>


            <th>
                Stock
            </th>


            <th>
                Status
            </th>


            <th>
                Action
            </th>

        </tr>

    </thead>



    <tbody>


        @foreach($products as $product)


        <tr>


            <td>


                @if($product->image)

                <img src="{{ asset('storage/'.$product->image) }}" width="60" height="60" class="rounded">


                @else

                No Image

                @endif


            </td>




            <td>

                {{ $product->name }}

            </td>




            <td>

                {{ $product->category->name ?? 'N/A' }}

            </td>




            <td>

                {{ $product->brand->name ?? 'N/A' }}

            </td>




            <td>


                @if($product->sale_price)


                <span class="text-success">

                    ${{ $product->sale_price }}

                </span>


                <del class="text-muted">

                    ${{ $product->price }}

                </del>


                @else


                ${{ $product->price }}


                @endif


            </td>




            <td>

                {{ $product->stock }}

            </td>




            <td>


                @if($product->status)

                <span class="badge bg-success">

                    Active

                </span>


                @else

                <span class="badge bg-danger">

                    Inactive

                </span>


                @endif


            </td>




            <td>


                <a href="{{ route('admin.products.edit',$product) }}" class="btn btn-sm btn-primary">

                    Edit

                </a>



                <form action="{{ route('admin.products.destroy',$product) }}" method="POST" class="d-inline">


                    @csrf

                    @method('DELETE')


                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')">

                        Delete

                    </button>


                </form>


            </td>



        </tr>


        @endforeach



    </tbody>


</table>



<div class="mt-4">

    {{ $products->links('pagination::bootstrap-5') }}

</div>



@endsection
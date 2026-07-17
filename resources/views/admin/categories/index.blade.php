@extends('admin.layouts.app')


@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>
        Categories
    </h2>



    <a href="{{ route('admin.categories.create') }}" class="btn btn-success">
        <i class="fa fa-plus me-2"></i>
        Add Category

    </a>

</div>

<table class="table mt-4">

    <tr>

        <th>Name</th>

        <th>Status</th>

        <th>Action</th>

    </tr>


    @foreach($categories as $category)

    <tr>

        <td>
            {{ $category->name }}
        </td>


        <td>

            {{ $category->status ? 'Active':'Inactive' }}

        </td>


        <td>

            <a href="{{ route('admin.categories.edit',$category) }}" class="btn btn-sm btn-primary">

                Edit

            </a>

        </td>

    </tr>


    @endforeach


</table>
<div class="mt-4">

    {{ $categories->links('pagination::bootstrap-5') }}

</div>


@endsection
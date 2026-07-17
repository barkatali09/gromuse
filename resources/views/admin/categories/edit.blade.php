@extends('admin.layouts.app')

@section('content')

<h2>
    Edit Category
</h2>

<form action="{{ route('admin.categories.update',$category) }}" method="POST" enctype="multipart/form-data"
    class="mt-4">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label class="form-label">

            Category Name

        </label>

        <input type="text" name="name" class="form-control" value="{{ old('name',$category->name) }}" required>

        @error('name')

        <small class="text-danger">

            {{ $message }}

        </small>

        @enderror

    </div>

  

    <div class="mb-3">

        <label class="form-label">

            Current Image

        </label>

        <br>

        @if($category->image)

        <img src="{{ asset('storage/'.$category->image) }}" width="120" class="img-thumbnail mb-2">

        @else

        <p class="text-muted">

            No image uploaded.

        </p>

        @endif

    </div>

    <div class="mb-3">

        <label class="form-label">

            Change Image

        </label>

        <input type="file" name="image" class="form-control">

    </div>

    <div class="form-check mb-4">

        <input class="form-check-input" type="checkbox" name="status" value="1" id="status" {{ $category->status ?
        'checked' : '' }}>

        <label class="form-check-label" for="status">

            Active

        </label>

    </div>

    <button class="btn btn-primary">

        Update Category

    </button>

    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">

        Cancel

    </a>

</form>

@endsection
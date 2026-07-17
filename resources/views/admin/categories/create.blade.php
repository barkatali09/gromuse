@extends('admin.layouts.app')

@section('content')

<h2>
    Add Category
</h2>

<form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="mt-4">

    @csrf

    <div class="mb-3">

        <label class="form-label">

            Category Name

        </label>

        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>

        @error('name')

        <small class="text-danger">

            {{ $message }}

        </small>

        @enderror

    </div>

   

    <div class="mb-3">

        <label class="form-label">

            Image

        </label>

        <input type="file" name="image" class="form-control">

    </div>

    <div class="form-check mb-4">

        <input class="form-check-input" type="checkbox" name="status" value="1" checked id="status">

        <label class="form-check-label" for="status">

            Active

        </label>

    </div>

    <button class="btn btn-dark">

        Save Category

    </button>

    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">

        Cancel

    </a>

</form>

@endsection
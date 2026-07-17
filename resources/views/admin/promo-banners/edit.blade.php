@extends('admin.layouts.app')


@section('content')


<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>
        Edit Promo Banner
    </h2>


    <a href="{{ route('admin.promo-banners.index') }}" class="btn btn-outline-secondary">

        <i class="fa-solid fa-arrow-left"></i>
        Back

    </a>

</div>



<div class="card shadow border-0">

    <div class="card-body">


        <form method="POST" action="{{ route('admin.promo-banners.update',$promoBanner->id) }}">

            @csrf

            @method('PUT')



            <div class="mb-3">

                <label class="form-label">
                    Title
                </label>


                <input type="text" name="title" class="form-control" value="{{ old('title',$promoBanner->title) }}"
                    placeholder="Summer Grocery Sale">


                @error('title')
                <small class="text-danger">
                    {{ $message }}
                </small>
                @enderror

            </div>




            <div class="mb-3">

                <label class="form-label">
                    Discount
                </label>


                <input type="text" name="discount" class="form-control"
                    value="{{ old('discount',$promoBanner->discount) }}" placeholder="30%">


                @error('discount')
                <small class="text-danger">
                    {{ $message }}
                </small>
                @enderror

            </div>




            <div class="mb-3">

                <label class="form-label">
                    Description
                </label>


                <textarea name="description" class="form-control" rows="4"
                    placeholder="Fresh fruits and vegetables delivered daily">{{ old('description',$promoBanner->description) }}</textarea>


                @error('description')
                <small class="text-danger">
                    {{ $message }}
                </small>
                @enderror


            </div>




            <div class="mb-3">

                <label class="form-label">
                    Button Text
                </label>


                <input type="text" name="button_text" class="form-control"
                    value="{{ old('button_text',$promoBanner->button_text) }}">


                @error('button_text')
                <small class="text-danger">
                    {{ $message }}
                </small>
                @enderror


            </div>




            <div class="mb-3">

                <label class="form-label">
                    Button URL
                </label>


                <input type="text" name="button_url" class="form-control"
                    value="{{ old('button_url',$promoBanner->button_url) }}">


                @error('button_url')
                <small class="text-danger">
                    {{ $message }}
                </small>
                @enderror


            </div>




            <div class="mb-3">

                <label class="form-label">
                    Status
                </label>


                <select name="status" class="form-control">


                    <option value="1" {{ $promoBanner->status == 1 ? 'selected' : '' }}>

                        Active

                    </option>


                    <option value="0" {{ $promoBanner->status == 0 ? 'selected' : '' }}>

                        Inactive

                    </option>


                </select>


            </div>




            <button class="btn btn-success">

                <i class="fa-solid fa-save"></i>

                Update Banner

            </button>



        </form>


    </div>

</div>


@endsection
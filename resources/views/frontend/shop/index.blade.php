@extends('frontend.layouts.app')

@section('content')

<div class="container py-5">

    {{-- <h1 data-aos="fade-right">
        Shop Products
    </h1> --}}

    <div class="text-center mb-5">

            <h2 data-aos="fade-down">All Products</h2>

            <p class="text-muted" data-aos="fade-up">
                Browse all grocery categories
            </p>

        </div>

    <div class="row mt-4">

        @foreach($products as $product)

        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4" data-aos="zoom-in-up" data-aos-delay="{{ $loop->index * 100 }}"
            data-aos-duration="800">

            @include(
            'frontend.components.product-card',
            ['product' => $product]
            )

        </div>

        @endforeach

    </div>

</div>

@endsection
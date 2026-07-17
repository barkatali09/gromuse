@extends('frontend.layouts.app')

@section('content')

<section class="py-5">

    <div class="container-fluid px-5">

        <div class="text-center mb-5">

            <h2 data-aos="fade-down">All Categories</h2>

            <p class="text-muted" data-aos="fade-up">
                Browse all grocery categories
            </p>

        </div>

        <div class="row g-4">

            @foreach($categories as $category)

            <div class="col-xl-3 col-lg-3 col-md-4 col-6">

                @include('frontend.components.category-card', [
                'category' => $category
                ])

            </div>

            @endforeach

        </div>

        <div class="d-flex justify-content-center mt-5">

            {{ $categories->links() }}

        </div>

    </div>

</section>

@endsection
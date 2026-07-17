@extends('frontend.layouts.app')

@section('content')

<div class="container py-5">

    <h2 class="mb-4">My Wishlist</h2>

    <div class="row">

        @forelse($items as $item)

        <div class="col-lg-3 col-md-4 mb-4">

            @include('frontend.components.product-card', [
            'product' => $item->product
            ])

        </div>

        @empty

        <div class="col-12">

            <div class="alert alert-info">
                Your wishlist is empty.
            </div>

        </div>

        @endforelse

    </div>

</div>

@endsection
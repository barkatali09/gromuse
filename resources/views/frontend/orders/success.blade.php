@extends('frontend.layouts.app')

@section('content')

<div class="container py-5">

    <div class="card shadow border-0 text-center">

        <div class="card-body p-5">

            <h1 class="text-success">
                ✅ Order Placed Successfully
            </h1>

            <p class="mt-3">
                Thank you for shopping with GroceryGo.
            </p>

            <a href="{{ route('shop') }}" class="btn btn-success mt-3">
                Continue Shopping
            </a>

        </div>

    </div>

</div>

@endsection
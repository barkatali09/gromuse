@extends('frontend.layouts.app')

@section('content')

<section class="cart-page py-5">

    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-5">

            <div>

                <span class="section-badge">
                    🛒 Shopping Cart
                </span>

                <h2 class="section-title mt-2">
                    Your Cart
                </h2>

            </div>

            <a href="{{ route('shop') }}" class="btn btn-outline-success rounded-pill px-4">

                Continue Shopping

            </a>

        </div>

        @if($cartItems->count())

        <div class="row">

            {{-- Cart Items --}}
            <div class="col-lg-8">

                @foreach($cartItems as $item)

                <div class="cart-item mb-4">

                    <div class="row align-items-center">

                        <div class="col-md-2 col-4">

                            <img src="{{ asset('storage/'.$item->product->image) }}" class="img-fluid rounded-4">

                        </div>

                        <div class="col-md-4 col-8">

                            <h5 class="mb-1">

                                {{ $item->product->name }}

                            </h5>

                            <small class="text-muted">

                                {{ $item->product->category->name ?? '' }}

                            </small>

                        </div>

                        <div class="col-md-2 mt-3 mt-md-0">
                            <td>

                                <strong>



                                    <div class="quantity-box">

                                        {{-- Decrease --}}
                                        <form action="{{ route('cart.quantity', $item) }}" method="POST">

                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="action" value="decrease">

                                            <button class="qty-btn">
                                                -
                                            </button>

                                        </form>

                                        <span class="qty-number">
                                            {{ $item->quantity }}
                                        </span>

                                        {{-- Increase --}}
                                        <form action="{{ route('cart.quantity', $item) }}" method="POST">

                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="action" value="increase">

                                            <button class="qty-btn">
                                                +
                                            </button>

                                        </form>

                                    </div>



                                </strong>
                            </td>

                        </div>

                        <div class="col-md-2 mt-3 mt-md-0">

                            <td>

                                <strong>

                                    ${{ number_format($item->price * $item->quantity,2) }}

                                </strong>

                            </td>

                        </div>

                        <div class="col-md-2 text-end mt-3 mt-md-0">

                            <form action="{{ route('cart.remove',$item) }}" method="POST">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-light text-danger rounded-circle">

                                    <i class="fa-solid fa-trash"></i>

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

                @endforeach

            </div>

            {{-- Summary --}}
            <div class="col-lg-4">

                <div class="cart-summary">

                    <h4>

                        Order Summary

                    </h4>

                    <hr>

                    <div class="d-flex justify-content-between">

                        <span>Items</span>

                        <strong>{{ $cartItems->sum('quantity') }}</strong>

                    </div>

                    <div class="d-flex justify-content-between mt-3">

                        <span>Total</span>

                        <h4 class="text-success">

                            ${{ number_format($cartItems->sum(fn($item)=>$item->price*$item->quantity),2) }}

                        </h4>

                    </div>

                    <a href="{{ route('checkout') }}" class="btn btn-success w-100 mt-4 rounded-pill">

                        Proceed to Checkout

                    </a>

                </div>

            </div>

        </div>

        @else

        <div class="empty-cart text-center">

            <div class="empty-cart-icon">

                <i class="fa-solid fa-cart-shopping"></i>

            </div>

            <h2 class="mt-4">

                Your Cart is Empty

            </h2>

            <p class="text-muted">

                Start adding fresh groceries to your cart.

            </p>

            <a href="{{ route('shop') }}" class="btn btn-success rounded-pill px-5">

                Shop Now

            </a>

        </div>

        @endif

    </div>

</section>

@endsection
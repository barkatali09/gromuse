@extends('frontend.layouts.app')

@section('content')

<section class="mt-7">

    <div class="container">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-5">

            <div>

                <h2 class="fw-bold mb-1">
                    Order #{{ $order->id }}
                </h2>

                <p class="text-muted mb-0">
                    Placed on {{ $order->created_at->format('d M Y, h:i A') }}
                </p>

            </div>

            <a href="{{ route('orders.index') }}" class="btn btn-outline-success rounded-pill">

                <i class="fa-solid fa-arrow-left me-2"></i>

                Back to Orders

            </a>

        </div>



        <div class="row g-4">

            {{-- Left Side --}}
            <div class="col-lg-8">

                <div class="order-details-card">

                    <h4 class="mb-4">

                        Products

                    </h4>

                    @foreach($order->items as $item)

                    <div class="product-row">

                        <div class="d-flex align-items-center">

                            <img src="{{ asset('storage/'.$item->product->image) }}" class="product-thumb">

                            <div>

                                <h6 class="mb-1">

                                    {{ $item->product->name }}

                                </h6>

                                <small class="text-muted">

                                    Quantity: {{ $item->quantity }}

                                </small>

                            </div>

                        </div>

                        <div class="text-end">

                            <strong>

                                $ {{ number_format($item->price * $item->quantity,2) }}

                            </strong>

                        </div>

                    </div>

                    @endforeach

                </div>

            </div>



            {{-- Right Side --}}
            <div class="col-lg-4">

                <div class="order-summary-card">

                    <h5 class="mb-4">

                        Order Summary

                    </h5>

                    <div class="summary-item">

                        <span>Status</span>

                        @php

                        $statusClass = match($order->status){

                        'completed' => 'success',

                        'processing' => 'primary',

                        'pending' => 'warning',

                        'cancelled' => 'danger',

                        default => 'secondary'

                        };

                        @endphp

                        <span class="badge bg-{{ $statusClass }} rounded-pill">

                            {{ ucfirst($order->status) }}

                        </span>

                    </div>

                    <div class="summary-item">

                        <span>Products</span>

                        <strong>

                            {{ $order->items->count() }}

                        </strong>

                    </div>

                    <div class="summary-item">

                        <span>Subtotal</span>

                        <strong>

                            $ {{ number_format($order->total,2) }}

                        </strong>

                    </div>

                    <div class="summary-item">

                        <span>Delivery</span>

                        <strong class="text-success">

                            Free

                        </strong>

                    </div>

                    <hr>

                    <div class="summary-total">

                        <span>Total</span>

                        <h3>

                            $ {{ number_format($order->total,2) }}

                        </h3>

                    </div>

                    <a href="{{ route('shop') }}" class="btn btn-success w-100 rounded-pill mt-4">

                        Continue Shopping

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection
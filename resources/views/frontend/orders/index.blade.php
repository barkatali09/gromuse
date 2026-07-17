@extends('frontend.layouts.app')

@section('content')

<section class="mt-7">

    <div class="container">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-5">

            <div>

                <h2 class="fw-bold mb-1">
                    My Orders
                </h2>

                <p class="text-muted mb-0">
                    Track and manage your grocery orders.
                </p>

            </div>

            <a href="{{ route('shop') }}" class="btn btn-success rounded-pill px-4">
                <i class="fa-solid fa-cart-shopping me-2"></i>
                Continue Shopping
            </a>

        </div>



        @if($orders->count())

        @foreach($orders as $order)

        <div class="order-card mb-4">

            <div class="row align-items-center gy-4">

                {{-- Order --}}
                <div class="col-lg-3">

                    <small class="text-muted">
                        Order ID
                    </small>

                    <h5 class="fw-bold mb-1">
                        #{{ $order->id }}
                    </h5>

                    <small class="text-muted">

                        <i class="fa-regular fa-calendar me-1"></i>

                        {{ $order->created_at->format('d M Y') }}

                    </small>

                </div>



                {{-- Status --}}
                <div class="col-lg-2">

                    @php

                    $statusClass = match($order->status){

                    'completed' => 'success',

                    'processing' => 'primary',

                    'pending' => 'warning',

                    'cancelled' => 'danger',

                    default => 'secondary'

                    };

                    @endphp

                    <span class="badge bg-{{ $statusClass }} rounded-pill px-3 py-2">

                        {{ ucfirst($order->status) }}

                    </span>

                </div>



                {{-- Total --}}
                <div class="col-lg-3">

                    <small class="text-muted">

                        Total Amount

                    </small>

                    <h4 class="text-success fw-bold mb-0">

                        $ {{ number_format($order->total,2) }}

                    </h4>

                </div>



                {{-- Items --}}
                <div class="col-lg-2">

                    <small class="text-muted">

                        Items

                    </small>

                    <div class="fw-semibold">

                        {{ $order->items->count() }}

                        Products

                    </div>

                </div>



                {{-- Action --}}
                <div class="col-lg-2 text-lg-end">

                    <a href="{{ route('orders.show',$order) }}" class="btn btn-success rounded-pill px-4">

                        View Details

                    </a>

                </div>

            </div>

        </div>

        @endforeach



        <div class="mt-5">

            {{ $orders->links() }}

        </div>

        @else

        <div class="empty-orders text-center">

            <div class="empty-icon">

                <i class="fa-solid fa-box-open"></i>

            </div>

            <h3 class="fw-bold mt-4">

                No Orders Yet

            </h3>

            <p class="text-muted">

                Looks like you haven't placed your first order.

            </p>

            <a href="{{ route('shop') }}" class="btn btn-success rounded-pill px-5">

                Start Shopping

            </a>

        </div>

        @endif

    </div>

</section>

@endsection
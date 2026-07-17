@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">

                Order {{ $order->order_number }}

            </h2>

            <p class="text-muted mb-0">

                Placed on
                {{ $order->created_at->format('d M Y • h:i A') }}

            </p>

        </div>

        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">

            <i class="fa-solid fa-arrow-left me-2"></i>

            Back to Orders

        </a>

    </div>

  

    @if(session('info'))

    <div class="alert alert-info alert-dismissible fade show">

        {{ session('info') }}

        <button type="button" class="btn-close" data-bs-dismiss="alert">
        </button>

    </div>

    @endif

    {{-- Order Overview --}}
    <div class="row g-4 mb-4">

        <div class="col-lg-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <small class="text-muted">

                        Order Number

                    </small>

                    <h5 class="fw-bold mt-2">

                        {{ $order->order_number }}

                    </h5>

                </div>

            </div>

        </div>

        <div class="col-lg-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <small class="text-muted">

                        Total Amount

                    </small>

                    <h5 class="fw-bold text-success mt-2">

                        ${{ number_format($order->total,2) }}

                    </h5>

                </div>

            </div>

        </div>

        <div class="col-lg-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <small class="text-muted">

                        Payment Status

                    </small>

                    <div class="mt-2">

                        @if($order->payment_status=='paid')

                        <span class="badge bg-success">

                            Paid

                        </span>

                        @else

                        <span class="badge bg-danger">

                            Unpaid

                        </span>

                        @endif

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <small class="text-muted">

                        Order Status

                    </small>

                    <div class="mt-2">

                        @php

                        $statusClasses = [
                        'pending' => 'bg-warning text-dark',
                        'processing' => 'bg-info',
                        'completed' => 'bg-success',
                        'cancelled' => 'bg-danger',
                        ];

                        @endphp

                        <span
                            class="badge rounded-pill px-3 py-2 {{ $statusClasses[$order->status] ?? 'bg-secondary' }}">

                            {{ ucfirst($order->status) }}

                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>





    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-white">

            <h5 class="mb-0">

                <i class="fa-solid fa-truck-fast text-success me-2"></i>

                Order Progress

            </h5>

        </div>

        <div class="card-body">

            @php

            $steps = [
            'pending' => 1,
            'processing' => 2,
            'completed' => 3,
            ];

            $current = $steps[$order->status] ?? 0;

            @endphp

            @if($order->status == 'cancelled')

            <div class="alert alert-danger mb-0">

                <i class="fa-solid fa-circle-xmark me-2"></i>

                This order has been cancelled.

            </div>

            @else

            <div class="order-timeline">

                <div class="timeline-step {{ $current >= 1 ? 'active' : '' }}">

                    <div class="circle">

                        <i class="fa-solid fa-receipt"></i>

                    </div>

                    <p>Pending</p>

                </div>

                <div class="timeline-line {{ $current >= 2 ? 'active' : '' }}"></div>

                <div class="timeline-step {{ $current >= 2 ? 'active' : '' }}">

                    <div class="circle">

                        <i class="fa-solid fa-box"></i>

                    </div>

                    <p>Processing</p>

                </div>

                <div class="timeline-line {{ $current >= 3 ? 'active' : '' }}"></div>

                <div class="timeline-step {{ $current >= 3 ? 'active' : '' }}">

                    <div class="circle">

                        <i class="fa-solid fa-circle-check"></i>

                    </div>

                    <p>Completed</p>

                </div>

            </div>

            @endif

        </div>

    </div>




    {{-- Customer & Shipping --}}
    <div class="row g-4 mb-4">

        {{-- Customer Information --}}
        <div class="col-lg-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white">

                    <h5 class="mb-0">

                        <i class="fa-solid fa-user text-success me-2"></i>

                        Customer Information

                    </h5>

                </div>

                <div class="card-body">

                    <table class="table table-borderless mb-0">

                        <tr>

                            <th width="140">

                                Name

                            </th>

                            <td>

                                {{ $order->user?->name }}

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Email

                            </th>

                            <td>

                                {{ $order->user?->email }}

                            </td>

                        </tr>

                    </table>

                </div>

            </div>

        </div>

        {{-- Shipping Address --}}
        <div class="col-lg-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white">

                    <h5 class="mb-0">

                        <i class="fa-solid fa-location-dot text-danger me-2"></i>

                        Shipping Address

                    </h5>

                </div>

                <div class="card-body">

                    @if($order->address)

                    <p class="mb-2">

                        <strong>

                            {{ $order->address->full_name }}

                        </strong>

                    </p>

                    <p class="mb-2">

                        {{ $order->address->phone }}

                    </p>

                    <p class="mb-2">

                        {{ $order->address->address }}

                    </p>

                    <p class="mb-0">

                        {{ $order->address->city }}

                        @if($order->address->postal_code)

                        -
                        {{ $order->address->postal_code }}
                        @endif

                    </p>

                    @else

                    <span class="text-muted">

                        No shipping address available.

                    </span>

                    @endif

                </div>

            </div>

        </div>

    </div>

    {{-- Products Section Starts Here --}}
    {{-- Products & Summary --}}
    <div class="row g-4 mb-4">

        {{-- Products --}}
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">

                    <h5 class="mb-0">

                        <i class="fa-solid fa-cart-shopping text-success me-2"></i>

                        Ordered Products

                    </h5>

                </div>

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">

                            <tr>

                                <th class="ps-4">
                                    Product
                                </th>

                                <th>
                                    Price
                                </th>

                                <th>
                                    Quantity
                                </th>

                                <th class="text-end pe-4">
                                    Total
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach($order->items as $item)

                            <tr>

                                <td class="ps-4">

                                    <div class="d-flex align-items-center">

                                        @if($item->product && $item->product->image)

                                        <img src="{{ asset('storage/'.$item->product->image) }}" width="70" height="70"
                                            class="rounded border me-3" style="object-fit:cover;">

                                        @else

                                        <div class="rounded border bg-light d-flex align-items-center justify-content-center me-3"
                                            style="width:70px;height:70px;">

                                            <i class="fa-solid fa-image text-muted"></i>

                                        </div>

                                        @endif

                                        <div>

                                            <div class="fw-semibold">

                                                {{ $item->product?->name }}

                                            </div>

                                            @if($item->product)

                                            <small class="text-muted">

                                                Product ID:
                                                {{ $item->product->id }}

                                            </small>

                                            @endif

                                        </div>

                                    </div>

                                </td>

                                <td>

                                    ${{ number_format($item->price,2) }}

                                </td>

                                <td>

                                    <span class="badge bg-secondary">

                                        {{ $item->quantity }}

                                    </span>

                                </td>

                                <td class="text-end pe-4 fw-bold">

                                    ${{ number_format($item->price * $item->quantity,2) }}

                                </td>

                            </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        {{-- Order Summary --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">

                    <h5 class="mb-0">

                        <i class="fa-solid fa-file-invoice-dollar text-primary me-2"></i>

                        Order Summary

                    </h5>

                </div>

                <div class="card-body">

                    <div class="d-flex justify-content-between mb-3">

                        <span>

                            Subtotal

                        </span>

                        <strong>

                            ${{ number_format($order->subtotal,2) }}

                        </strong>

                    </div>

                    <div class="d-flex justify-content-between mb-3">

                        <span>

                            Discount

                        </span>

                        <strong class="text-danger">

                            - ${{ number_format($order->discount,2) }}

                        </strong>

                    </div>

                    <div class="d-flex justify-content-between mb-3">

                        <span>

                            Shipping

                        </span>

                        <strong>

                            Free

                        </strong>

                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">

                        <h5 class="mb-0">

                            Grand Total

                        </h5>

                        <h4 class="text-success mb-0">

                            ${{ number_format($order->total,2) }}

                        </h4>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Status Section Starts Here --}}
    <div class="row g-4">

        {{-- Update Order Status --}}
        <div class="col-lg-6">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">

                    <h5 class="mb-0">

                        <i class="fa-solid fa-truck-fast text-primary me-2"></i>

                        Update Order Status

                    </h5>

                </div>

                <div class="card-body">

                  

                    <form method="POST" action="{{ route('admin.orders.status', $order) }}"
                        onsubmit="return confirm('Are you sure you want to update the order status?')">

                        @csrf
                        @method('PUT')

                        <label class="form-label">

                            Order Status

                        </label>

                        <select name="status" class="form-select mb-3">

                            @foreach([
                            'pending',
                            'processing',
                            'completed',
                            'cancelled'
                            ] as $status)

                            <option value="{{ $status }}" @selected($order->status == $status)>

                                {{ ucfirst($status) }}

                            </option>

                            @endforeach

                        </select>

                        <button class="btn btn-success w-100">

                            <i class="fa-solid fa-floppy-disk me-2"></i>

                            Update Status

                        </button>

                    </form>

                </div>

            </div>

        </div>

        {{-- Order Timeline --}}
        <div class="col-lg-6">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">

                    <h5 class="mb-0">

                        <i class="fa-solid fa-clock-rotate-left text-warning me-2"></i>

                        Order Timeline

                    </h5>

                </div>

                <div class="card-body">

                    <ul class="list-group list-group-flush">

                        <li class="list-group-item">

                            ✅ Order Placed

                            <br>

                            <small class="text-muted">

                                {{ $order->created_at->format('d M Y h:i A') }}

                            </small>

                        </li>

                        <li class="list-group-item">

                            @if($order->status == 'pending')

                            🟡 Pending

                            @elseif($order->status == 'processing')

                            🔵 Processing

                            @elseif($order->status == 'completed')

                            🟢 Completed

                            @elseif($order->status == 'cancelled')

                            🔴 Cancelled

                            @endif

                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </div>

    {{-- Action Buttons --}}
    <div class="mt-4 d-flex gap-3">

        <button onclick="window.print()" class="btn btn-primary">
            <i class="fa-solid fa-print me-2"></i>
            Print Invoice
        </button>

        <button class="btn btn-danger">

            <a href="{{ route('admin.orders.invoice', $order) }}" class="btn btn-danger">
                <i class="fa-solid fa-file-pdf me-2"></i>
                Download PDF
            </a>

        </button>

     

    </div>

    @endsection
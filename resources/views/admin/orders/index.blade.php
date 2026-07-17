@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">



    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">
                Orders
            </h2>

            <p class="text-muted mb-0">
                Manage and track all customer orders.
            </p>

        </div>

    </div>

    {{-- Statistics --}}
    <div class="row g-4 mb-4">

        <div class="col-lg-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small class="text-muted">
                                Total Orders
                            </small>

                            <h3 class="fw-bold mt-2 mb-0">

                                {{ $stats['total'] }}

                            </h3>

                        </div>

                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">

                            <i class="fa-solid fa-cart-shopping text-primary fs-4"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small class="text-muted">
                                Pending Orders
                            </small>

                            <h3 class="fw-bold mt-2 mb-0">

                                {{ $stats['pending'] }}

                            </h3>

                        </div>

                        <div class="bg-warning bg-opacity-10 rounded-circle p-3">

                            <i class="fa-solid fa-clock text-warning fs-4"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small class="text-muted">
                                Completed Orders
                            </small>

                            <h3 class="fw-bold mt-2 mb-0">

                                {{ $stats['completed'] }}

                            </h3>

                        </div>

                        <div class="bg-success bg-opacity-10 rounded-circle p-3">

                            <i class="fa-solid fa-circle-check text-success fs-4"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small class="text-muted">
                                Revenue
                            </small>

                            <h3 class="fw-bold mt-2 mb-0">

                                ${{ number_format($stats['revenue'],2) }}

                            </h3>

                        </div>

                        <div class="bg-success bg-opacity-10 rounded-circle p-3">

                            <i class="fa-solid fa-dollar-sign text-success fs-4"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Search & Filter --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <form method="GET">

                <div class="row g-3 align-items-end">

                    <div class="col-lg-6">

                        <label class="form-label">
                            Search
                        </label>

                        <input type="text" name="search" class="form-control"
                            placeholder="Search by Order Number or Customer..." value="{{ request('search') }}">

                    </div>

                    <div class="col-lg-3">

                        <label class="form-label">
                            Status
                        </label>

                        <select name="status" class="form-select">

                            <option value="">
                                All Orders
                            </option>

                            <option value="pending" @selected(request('status')=='pending' )>
                                Pending
                            </option>

                            <option value="processing" @selected(request('status')=='processing' )>
                                Processing
                            </option>

                            <option value="completed" @selected(request('status')=='completed' )>
                                Completed
                            </option>

                            <option value="cancelled" @selected(request('status')=='cancelled' )>
                                Cancelled
                            </option>

                        </select>

                    </div>

                    <div class="col-lg-3 d-grid">

                        <button class="btn btn-success">

                            <i class="fa-solid fa-magnifying-glass me-2"></i>

                            Search

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- Orders Table Starts Here --}}

    <div class="card border-0 shadow-sm">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th class="ps-4">
                                Order #
                            </th>

                            <th>
                                Customer
                            </th>

                            <th>
                                Items
                            </th>

                            <th>
                                Total
                            </th>

                            <th>
                                Payment
                            </th>

                            <th>
                                Status
                            </th>

                            <th>
                                Date
                            </th>

                            <th class="text-center">
                                Action
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($orders as $order)

                        <tr>

                            <td class="ps-4">

                                <strong>

                                    {{ $order->order_number }}

                                </strong>

                            </td>

                            <td>

                                <div class="fw-semibold">

                                    {{ $order->user?->name ?? 'Guest' }}

                                </div>

                                <small class="text-muted">

                                    {{ $order->user?->email }}

                                </small>

                            </td>

                            <td>

                                <span class="badge bg-secondary">

                                    {{ $order->items->count() }} Items

                                </span>

                            </td>

                            <td>

                                <strong>

                                    ${{ number_format($order->total,2) }}

                                </strong>

                            </td>

                            <td>

                                @if($order->payment_status=='paid')

                                <span class="badge bg-success">

                                    Paid

                                </span>

                                @else

                                <span class="badge bg-danger">

                                    Unpaid

                                </span>

                                @endif

                            </td>

                            <td>

                                <div class="mb-2">

                                    @php
                                    $statusClasses = [
                                    'pending' => 'bg-warning text-dark',
                                    'processing' => 'bg-info',
                                    'completed' => 'bg-success',
                                    'cancelled' => 'bg-danger',
                                    ];
                                    @endphp

                                    <span
                                        class="badge rounded-pill {{ $statusClasses[$order->status] ?? 'bg-secondary' }}">

                                        {{ ucfirst($order->status) }}

                                    </span>

                                </div>

                                <form method="POST" action="{{ route('admin.orders.status', $order) }}"
                                    onsubmit="return confirm('Are you sure you want to update the order status?')">

                                    @csrf
                                    @method('PUT')

                                    <select name="status" class="form-select form-select-sm"
                                        onchange="this.form.submit()">

                                        <option value="pending" @selected($order->status == 'pending')>
                                            Pending
                                        </option>

                                        <option value="processing" @selected($order->status == 'processing')>
                                            Processing
                                        </option>

                                        <option value="completed" @selected($order->status == 'completed')>
                                            Completed
                                        </option>

                                        <option value="cancelled" @selected($order->status == 'cancelled')>
                                            Cancelled
                                        </option>

                                    </select>

                                </form>

                            </td>

                            <td>

                                {{ $order->created_at->format('d M Y') }}

                                <br>

                                <small class="text-muted">

                                    {{ $order->created_at->format('h:i A') }}

                                </small>

                            </td>

                            <td class="text-center">

                                <a href="{{ route('admin.orders.show',$order) }}"
                                    class="btn btn-sm btn-outline-primary">

                                    <i class="fa-solid fa-eye"></i>

                                </a>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="8" class="text-center py-5">

                                <i class="fa-solid fa-box-open fa-3x text-muted mb-3"></i>

                                <h5>

                                    No Orders Found

                                </h5>

                                <p class="text-muted mb-0">

                                    There are no orders matching your search.

                                </p>

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    {{-- Pagination --}}
    <div class="d-flex justify-content-between align-items-center mt-4">

        <div class="text-muted">

            Showing

            <strong>

                {{ $orders->firstItem() ?? 0 }}

            </strong>

            to

            <strong>

                {{ $orders->lastItem() ?? 0 }}

            </strong>

            of

            <strong>

                {{ $orders->total() }}

            </strong>

            orders

        </div>

        <div>

            {{ $orders->links() }}

        </div>

    </div>

    @endsection
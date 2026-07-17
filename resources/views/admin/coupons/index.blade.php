@extends('admin.layouts.app')

@section('title', 'Coupons')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">Coupons</h2>
            <p class="text-muted mb-0">
                Manage discount coupons for your store.
            </p>
        </div>

        <a href="{{ route('admin.coupons.create') }}" class="btn btn-success">

            <i class="fa fa-plus me-2"></i>

            Add Coupon

        </a>

    </div>

    {{-- Success Message --}}
    @if(session('success'))

    <div class="alert alert-success">

        {{ session('success') }}

    </div>

    @endif

    {{-- Coupons Table --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th>#</th>

                            <th>Code</th>

                            <th>Type</th>

                            <th>Value</th>

                            <th>Minimum</th>

                            <th>Used</th>

                            <th>Expiry</th>

                            <th>Status</th>

                            <th width="170">Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($coupons as $coupon)

                        <tr>

                            <td>

                                {{ $loop->iteration + ($coupons->firstItem() - 1) }}

                            </td>

                            <td>

                                <span class="fw-bold">

                                    {{ $coupon->code }}

                                </span>

                            </td>

                            <td>

                                @if($coupon->type == 'fixed')

                                <span class="badge bg-primary">

                                    Fixed

                                </span>

                                @else

                                <span class="badge bg-warning text-dark">

                                    Percentage

                                </span>

                                @endif

                            </td>

                            <td>

                                @if($coupon->type == 'fixed')

                                ${{ number_format($coupon->value,2) }}

                                @else

                                {{ $coupon->value }}%

                                @endif

                            </td>

                            <td>

                                ${{ number_format($coupon->minimum_amount,2) }}

                            </td>

                            <td>

                                {{ $coupon->used_count }}

                                @if($coupon->usage_limit)

                                /

                                {{ $coupon->usage_limit }}

                                @endif

                            </td>

                            <td>

                                {{ $coupon->end_date->format('d M Y') }}

                            </td>

                            <td>

                                @if($coupon->status)

                                <span class="badge bg-success">

                                    Active

                                </span>

                                @else

                                <span class="badge bg-danger">

                                    Inactive

                                </span>

                                @endif

                            </td>

                            <td>

                                <a href="{{ route('admin.coupons.edit',$coupon) }}" class="btn btn-sm btn-warning">

                                    <i class="fa fa-edit"></i>

                                </a>

                                <form action="{{ route('admin.coupons.destroy',$coupon) }}" method="POST"
                                    class="d-inline">

                                    @csrf

                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete this coupon?')">

                                        <i class="fa fa-trash"></i>

                                    </button>

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="9" class="text-center py-5">

                                <h5 class="text-muted">

                                    No coupons found.

                                </h5>

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- Pagination --}}
    <div class="mt-4">

        {{ $coupons->links() }}

    </div>

</div>

@endsection
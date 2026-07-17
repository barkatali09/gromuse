@extends('admin.layouts.app')

@section('title', 'Edit Coupon')

@section('content')

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">

                Edit Coupon

            </h2>

            <p class="text-muted mb-0">

                Update coupon information.

            </p>

        </div>

        <a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary">

            <i class="fa fa-arrow-left me-2"></i>

            Back

        </a>

    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())

    <div class="alert alert-danger">

        <ul class="mb-0">

            @foreach ($errors->all() as $error)

            <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

    @endif

    {{-- Form --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-warning">

            <h5 class="mb-0">

                Edit Coupon

            </h5>

        </div>

        <div class="card-body">

            <form action="{{ route('admin.coupons.update', $coupon) }}" method="POST">

                @csrf
                @method('PUT')

                @include('admin.coupons.form')

                <hr>

                <div class="d-flex justify-content-end">

                    <a href="{{ route('admin.coupons.index') }}" class="btn btn-light me-2">

                        Cancel

                    </a>

                    <button type="submit" class="btn btn-warning">

                        <i class="fa fa-save me-2"></i>

                        Update Coupon

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
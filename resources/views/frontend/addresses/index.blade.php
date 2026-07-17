@extends('frontend.layouts.app')

@section('content')

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>My Addresses</h2>

        <a href="{{ route('addresses.create') }}" class="btn btn-success">

            <i class="fa fa-plus me-2"></i>

            Add Address

        </a>

    </div>

    @if(session('success'))

    <div class="alert alert-success">

        {{ session('success') }}

    </div>

    @endif

    <div class="row">

        @forelse($addresses as $address)

        <div class="col-lg-6 mb-4">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    @if($address->is_default)

                    <span class="badge bg-success mb-2">

                        Default

                    </span>

                    @endif

                    <h5>{{ $address->full_name }}</h5>

                    <p class="mb-1">{{ $address->phone }}</p>

                    <p class="mb-1">

                        {{ $address->city }}, {{ $address->country }}

                    </p>

                    @if($address->postal_code)

                    <p class="mb-1">

                        Postal Code: {{ $address->postal_code }}

                    </p>

                    @endif

                    <p>{{ $address->address }}</p>

                </div>

                <div class="card-footer bg-white">

                    @unless($address->is_default)

                    <form action="{{ route('addresses.default',$address) }}" method="POST" class="d-inline">

                        @csrf
                        @method('PUT')

                        <button class="btn btn-outline-success btn-sm">

                            Make Default

                        </button>

                    </form>

                    @endunless

                    <a href="{{ route('addresses.edit',$address) }}" class="btn btn-warning btn-sm">

                        Edit

                    </a>

                    <form action="{{ route('addresses.destroy',$address) }}" method="POST" class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this address?')">

                            Delete

                        </button>

                    </form>

                </div>

            </div>

        </div>

        @empty

        <div class="col-12">

            <div class="alert alert-info">

                You haven't added any addresses yet.

            </div>

        </div>

        @endforelse

    </div>

</div>

@endsection
@extends('frontend.layouts.app')

@section('content')

<div class="container py-5">

    <div class="row">

        {{-- Billing Information --}}
        <div class="col-lg-8">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Billing Details</h4>
                </div>
                @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

                @endif

                @if(session('error'))

                <div class="alert alert-danger">

                    {{ session('error') }}

                </div>

                @endif

                <div class="card-body">

                    <form method="POST" action="{{ route('checkout.store') }}">

                        @csrf

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">Full Name</label>

                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', auth()->user()->name) }}" required>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">Email</label>

                                <input type="email" class="form-control" value="{{ auth()->user()->email }}" readonly>

                            </div>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Phone Number</label>

                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>

                        </div>

                        {{-- <div class="mb-3">

                            <label class="form-label">Shipping Address</label>

                            <textarea name="address" rows="4" class="form-control"
                                required>{{ old('address') }}</textarea>

                        </div> --}}


                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Delivery Address

                            </label>

                            <input type="text" id="address" name="address" class="form-control"
                                value="{{ old('address') }}" placeholder="Click on the map or use your current location"
                                readonly required>

                        </div>

                        <input type="hidden" id="latitude" name="latitude">
                        <input type="hidden" id="longitude" name="longitude">

                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <button type="button" id="currentLocation" class="btn btn-outline-success rounded-pill">

                                <i class="fa-solid fa-location-crosshairs me-2"></i>

                                Use My Location

                            </button>

                            <small class="text-muted">

                                Click anywhere on the map

                            </small>

                        </div>

                        <div id="checkoutMap"></div>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">City</label>

                                <input type="text" name="city" class="form-control" value="{{ old('city') }}" required>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">Postal Code</label>

                                <input type="text" name="postal_code" class="form-control"
                                    value="{{ old('postal_code') }}">

                            </div>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">Payment Method</label>

                            <select class="form-select" name="payment_method">

                                <option value="cod">
                                    Cash On Delivery
                                </option>

                            </select>

                        </div>

                        <button class="btn btn-success btn-lg w-100">

                            <i class="fa fa-check-circle me-2"></i>

                            Place Order

                        </button>

                    </form>

                </div>

            </div>

        </div>

        {{-- Order Summary --}}
        <div class="col-lg-4">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-dark text-white">

                    <h5 class="mb-0">

                        Order Summary

                    </h5>

                </div>

                <div class="card-body">

                    @php

                    $cart = auth()->user()
                    ->cart()
                    ->with('items.product')
                    ->first();

                    $subtotal = 0;

                    @endphp

                    @if($cart && $cart->items->count())

                    @foreach($cart->items as $item)

                    @php
                    $lineTotal = $item->price * $item->quantity;
                    $subtotal += $lineTotal;
                    @endphp

                    <div class="d-flex justify-content-between mb-2">

                        <span>

                            {{ $item->product->name }}

                            × {{ $item->quantity }}

                        </span>

                        <strong>

                            ${{ number_format($lineTotal,2) }}

                        </strong>

                    </div>

                    @endforeach

                    <hr>

                    {{-- Coupon Form --}}
                    <form action="{{ route('coupon.apply') }}" method="POST" class="mb-3">

                        @csrf

                        <div class="input-group">

                            <input type="text" name="code" class="form-control" placeholder="Coupon Code">

                            <button class="btn btn-outline-success">

                                Apply

                            </button>

                        </div>

                    </form>

                    <div class="d-flex justify-content-between">

                        <span>Subtotal</span>

                        <strong>

                            ${{ number_format($subtotal,2) }}

                        </strong>

                    </div>
                    @if(session()->has('coupon_code'))

                    <div class="alert alert-success py-2">

                        <i class="fa-solid fa-ticket me-2"></i>

                        Coupon Applied:
                        <strong>{{ session('coupon_code') }}</strong>

                    </div>

                    <div class="d-flex justify-content-between text-success mb-2">

                        <span>Discount</span>

                        <strong>

                            -${{ number_format(session('discount'),2) }}

                        </strong>

                    </div>

                    @endif

                    <hr>

                    <div class="d-flex justify-content-between">

                        <span>Subtotal</span>

                        <strong>

                            ${{ number_format($subtotal,2) }}

                        </strong>

                    </div>

                    <div class="d-flex justify-content-between fs-5 mt-3">

                        <strong>Total</strong>

                        <strong class="text-success">

                            ${{ number_format($subtotal - session('discount',0),2) }}

                        </strong>

                    </div>

                    @else

                    <div class="alert alert-warning mb-0">

                        Your cart is empty.

                    </div>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

@endsection



@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function () {

    const map = L.map('checkoutMap').setView([24.8607,67.0011],13);

    L.tileLayer(
        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            attribution:'© OpenStreetMap contributors'
        }
    ).addTo(map);

    const marker = L.marker(
        [24.8607,67.0011],
        {
            draggable:true
        }
    ).addTo(map);

    function updateLocation(lat,lng){

        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;

        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
        .then(response => response.json())
        .then(data => {

            document.getElementById('address').value =
                data.display_name;

        });

    }

    updateLocation(24.8607,67.0011);

    marker.on('dragend', function(){

        let pos = marker.getLatLng();

        updateLocation(pos.lat,pos.lng);

    });

    map.on('click', function(e){

        marker.setLatLng(e.latlng);

        updateLocation(e.latlng.lat,e.latlng.lng);

    });

    document.getElementById('currentLocation').addEventListener('click', function(){

        if(!navigator.geolocation){

            alert('Geolocation is not supported.');

            return;

        }

        navigator.geolocation.getCurrentPosition(

            function(position){

                let lat = position.coords.latitude;
                let lng = position.coords.longitude;

                map.setView([lat,lng],15);

                marker.setLatLng([lat,lng]);

                updateLocation(lat,lng);

            },

            function(error){

                alert(error.message);

            }

        );

    });

});

</script>

@endpush
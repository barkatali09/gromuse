@extends('frontend.layouts.app')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow-sm">

                <div class="card-header bg-warning">

                    <h4 class="mb-0">

                        Edit Address

                    </h4>

                </div>

                <div class="card-body">

                    @if($errors->any())

                    <div class="alert alert-danger">

                        <ul class="mb-0">

                            @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                    @endif

                    <form method="POST" action="{{ route('addresses.update',$address) }}">

                        @csrf
                        @method('PUT')

                        @include('frontend.addresses.form')

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
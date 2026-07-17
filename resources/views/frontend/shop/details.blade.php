@extends('frontend.layouts.app')


@section('content')


<div class="container py-5">


    <div class="row">


        <div class="col-md-6">


            <img src="{{ asset('storage/'.$product->image) }}" class="img-fluid rounded">


        </div>



        <div class="col-md-6">


            <h1>

                {{ $product->name }}

            </h1>


            <h3 class="text-success">

                ${{ $product->price }}

            </h3>


            <p>

                {{ $product->description }}

            </p>



            <form>

                <button class="btn btn-success">

                    Add To Cart

                </button>

            </form>


        </div>


    </div>


</div>


@endsection
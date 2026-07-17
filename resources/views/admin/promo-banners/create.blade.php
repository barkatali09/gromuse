@extends('admin.layouts.app')


@section('content')


<h2 class="mb-4">
    Create Promo Banner
</h2>



<div class="card shadow border-0">

    <div class="card-body">


        <form method="POST" action="{{ route('admin.promo-banners.store') }}">

            @csrf



            <div class="mb-3">

                <label>
                    Title
                </label>

                <input type="text" name="title" class="form-control" placeholder="Summer Grocery Sale">

            </div>




            <div class="mb-3">

                <label>
                    Discount
                </label>

                <input type="text" name="discount" class="form-control" placeholder="30%">

            </div>




            <div class="mb-3">

                <label>
                    Description
                </label>


                <textarea name="description" class="form-control" rows="4"></textarea>


            </div>




            <div class="mb-3">

                <label>
                    Button Text
                </label>


                <input type="text" name="button_text" class="form-control" value="Shop Now">


            </div>




            <div class="mb-3">

                <label>
                    Button URL
                </label>


                <input type="text" name="button_url" class="form-control" value="/shop">


            </div>



            <button class="btn btn-success">

                Save Banner

            </button>



        </form>


    </div>

</div>


@endsection
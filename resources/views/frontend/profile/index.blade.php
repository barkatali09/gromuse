@extends('frontend.layouts.app')


@section('content')


<div class="container py-5">


    <h2 class="mb-4">
        My Profile
    </h2>



    <div class="row g-4">


        <div class="col-lg-4">


            <div class="profile-box text-center">


                <div class="profile-avatar">

                    <i class="fa-solid fa-user"></i>

                </div>


                <h4>

                    {{ $user->name }}

                </h4>


                <p class="text-muted">

                    GroceryGo Customer

                </p>


                <a href="{{ route('orders.index') }}" class="btn btn-success rounded-pill">

                    My Orders

                </a>


            </div>


        </div>





        <div class="col-lg-8">


            <div class="card border-0 shadow-sm p-4">


                <h5>
                    Update Information
                </h5>


                <form method="POST" action="{{ route('profile.update') }}">


                    @csrf


                    <div class="mb-3">

                        <label>Name</label>

                        <input type="text" class="form-control" name="name" value="{{ $user->name }}">

                    </div>




                    <div class="mb-3">

                        <label>Email</label>

                        <input type="email" class="form-control" name="email" value="{{ $user->email }}">

                    </div>




                    <button class="btn btn-success rounded-pill px-4">

                        Save

                    </button>


                </form>


            </div>






            <div class="card border-0 shadow-sm p-4 mt-4">


                <h5>
                    Change Password
                </h5>


                <form method="POST" action="{{ route('profile.password') }}">


                    @csrf


                    <input class="form-control mb-3" type="password" name="current_password"
                        placeholder="Current password">



                    <input class="form-control mb-3" type="password" name="password" placeholder="New password">



                    <input class="form-control mb-3" type="password" name="password_confirmation"
                        placeholder="Confirm password">



                    <button class="btn btn-dark rounded-pill px-4">

                        Change Password

                    </button>


                </form>


            </div>


        </div>



    </div>


</div>


@endsection
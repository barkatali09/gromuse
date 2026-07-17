@extends('admin.layouts.app')


@section('content')


<div class="container-fluid">


    <h2 class="fw-bold mb-4">
        Admin Profile
    </h2>




    <div class="row g-4">



        {{-- Profile Card --}}

        <div class="col-lg-4">


            <div class="profile-card text-center">


                <div class="profile-avatar">

                    <i class="fa-solid fa-user"></i>

                </div>



                <h4>

                    {{ $admin->name }}

                </h4>


                <p class="text-muted">

                    Administrator

                </p>



            </div>


        </div>





        {{-- Update Profile --}}

        <div class="col-lg-8">


            <div class="admin-panel">


                <h5 class="mb-4">
                    Update Profile
                </h5>



                @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

                @endif



                <form method="POST" action="{{ route('admin.profile.update') }}">


                    @csrf



                    <div class="mb-3">

                        <label>
                            Name
                        </label>


                        <input type="text" name="name" class="form-control" value="{{ $admin->name }}">

                    </div>




                    <div class="mb-3">

                        <label>
                            Email
                        </label>


                        <input type="email" name="email" class="form-control" value="{{ $admin->email }}">

                    </div>



                    <button class="btn btn-success rounded-pill px-4">

                        Save Changes

                    </button>



                </form>


            </div>



        </div>



    </div>





    {{-- Password --}}


    <div class="row mt-4">


        <div class="col-lg-8 offset-lg-4">


            <div class="admin-panel">


                <h5>
                    Change Password
                </h5>



                <form method="POST" action="{{ route('admin.profile.password') }}">


                    @csrf



                    <div class="mb-3">

                        <input type="password" name="current_password" class="form-control"
                            placeholder="Current Password">

                    </div>



                    <div class="mb-3">

                        <input type="password" name="password" class="form-control" placeholder="New Password">

                    </div>




                    <div class="mb-3">

                        <input type="password" name="password_confirmation" class="form-control"
                            placeholder="Confirm Password">

                    </div>




                    <button class="btn btn-dark rounded-pill px-4">

                        Change Password

                    </button>


                </form>


            </div>


        </div>


    </div>



</div>


@endsection
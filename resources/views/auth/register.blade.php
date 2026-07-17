<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>

        {{ $setting?->meta_title
        ?? $setting?->site_name
        ?? 'GroceryGo' }}

    </title>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">



    <style>
        * {
            font-family: 'Segoe UI', sans-serif;
        }


        body {

            min-height: 100vh;

            background: #f5faf2;

            display: flex;

            align-items: center;

            justify-content: center;

            overflow: hidden;

        }



        /* Floating Background Animation */


        .floating-circle {

            position: fixed;

            border-radius: 50%;

            background: rgba(85, 166, 48, .12);

            animation: float 6s infinite ease-in-out;

        }



        .circle-one {

            width: 120px;

            height: 120px;

            top: 60px;

            left: 80px;

        }



        .circle-two {

            width: 160px;

            height: 160px;

            right: 80px;

            bottom: 50px;

            animation-delay: 2s;

        }



        @keyframes float {

            50% {

                transform: translateY(-20px);

            }

        }





        /* Main Card */


        .auth-wrapper {

            width: 850px;

            min-height: 520px;

            background: white;

            border-radius: 25px;

            overflow: hidden;

            display: flex;

            box-shadow: 0 20px 50px rgba(0, 0, 0, .1);

            animation: show .7s ease;

        }



        @keyframes show {


            from {

                opacity: 0;

                transform: translateY(30px);

            }


            to {

                opacity: 1;

                transform: none;

            }


        }





        /* Left Branding */


        .auth-image {


            width: 45%;



            background:


                linear-gradient(rgba(35, 90, 40, .55),
                    rgba(35, 90, 40, .55)),


                url('https://images.unsplash.com/photo-1542838132-92c53300491e?w=800');



            background-size: cover;

            background-position: center;


            color: white;


            padding: 40px;


            display: flex;

            flex-direction: column;

            justify-content: center;


            animation: left .8s ease;


        }



        @keyframes left {


            from {

                opacity: 0;

                transform: translateX(-40px);

            }


            to {

                opacity: 1;

                transform: none;

            }


        }




        .brand {


            font-size: 34px;

            font-weight: 800;


        }



        .brand span {

            color: #b8e986;

        }




        .tagline {


            font-size: 15px;

            line-height: 1.6;

            margin-top: 15px;


        }




        .features {

            margin-top: 25px;

        }



        .features div {


            font-size: 14px;

            margin-bottom: 10px;


        }





        /* Register Form */


        .auth-form {


            width: 55%;


            padding: 40px;


            animation: right .8s ease;


        }



        @keyframes right {


            from {

                opacity: 0;

                transform: translateX(40px);

            }


            to {

                opacity: 1;

                transform: none;

            }


        }




        .auth-form h2 {


            font-size: 26px;

            font-weight: 700;

            color: #1b4332;


        }




        .subtitle {


            font-size: 14px;

            color: #777;

            margin-bottom: 25px;


        }





        .form-control {


            height: 46px;

            border-radius: 12px;

            border: 1px solid #ddd;

            transition: .3s;


        }





        .form-control:focus {


            border-color: #55a630;

            box-shadow: none;

            transform: translateY(-2px);


        }







        .btn-gromuse {


            height: 46px;

            border-radius: 12px;


            background: #55a630;


            color: white;


            font-weight: 600;


            border: none;


            transition: .3s;


        }




        .btn-gromuse:hover {


            background: #2b9348;


            transform: translateY(-2px);


            box-shadow: 0 10px 20px rgba(85, 166, 48, .25);


        }






        .login-text {


            text-align: center;


            font-size: 14px;


            margin-top: 20px;


            color: #777;


        }




        .login-text a {


            color: #55a630;


            font-weight: 600;


            text-decoration: none;


        }




        @media(max-width:768px) {


            .auth-wrapper {

                width: 95%;

            }



            .auth-image {

                display: none;

            }



            .auth-form {

                width: 100%;

                padding: 35px;

            }


        }
    </style>


</head>



<body>



    <div class="floating-circle circle-one"></div>

    <div class="floating-circle circle-two"></div>





    <div class="auth-wrapper">




        <div class="auth-image">



            <div class="brand">

                🌱 Gro<span>muse</span>

            </div>




            <div class="tagline">


                Create your account and start shopping fresh groceries.


            </div>




            <div class="features">


                <div>
                    ✓ Fresh fruits & vegetables
                </div>


                <div>
                    ✓ Secure shopping experience
                </div>


                <div>
                    ✓ Fast doorstep delivery
                </div>


            </div>



        </div>







        <div class="auth-form">




            <h2>

                Create Account

            </h2>




            <p class="subtitle">

                Join GroceryGo and enjoy fresh products.

            </p>






            @if($errors->any())


            <div class="alert alert-danger rounded-3">


                <ul class="mb-0">


                    @foreach($errors->all() as $error)


                    <li>

                        {{ $error }}

                    </li>


                    @endforeach


                </ul>


            </div>


            @endif








            <form method="POST" action="{{ route('register') }}">


                @csrf






                <div class="mb-3">


                    <input type="text" name="name" class="form-control" placeholder="Full name"
                        value="{{ old('name') }}" required>


                </div>







                <div class="mb-3">


                    <input type="email" name="email" class="form-control" placeholder="Email address"
                        value="{{ old('email') }}" required>


                </div>







                <div class="mb-3">


                    <input type="password" name="password" class="form-control" placeholder="Password" required>


                </div>







                <div class="mb-3">


                    <input type="password" name="password_confirmation" class="form-control"
                        placeholder="Confirm password" required>


                </div>








                <button class="btn btn-gromuse w-100">


                    Create Account


                </button>





            </form>







            <div class="login-text">


                Already have an account?


                <a href="{{ route('login') }}">

                    Login

                </a>



            </div>





        </div>



    </div>




</body>


</html>
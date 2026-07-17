<footer class="gromuse-footer" data-aos="fade-up">


    <div class="container py-5">


        <div class="row g-4">



            {{-- Brand --}}
            <div class="col-lg-4 col-md-6">


                <a class="navbar-brand gromuse-logo" href="{{ route('home') }}">

                    @if($setting?->logo)

                    <img src="{{ asset('storage/'.$setting->logo) }}" alt="{{ $setting->site_name }}" class="me-2"
                        style="height:45px; width:auto;">

                    @else

                    <span class="logo-icon">
                        🌱
                    </span>

                    @endif

                    <span>
                        {{ $setting?->site_name ?? 'GroceryGo' }}
                    </span>

                </a>


                <p>

                    Your trusted online grocery store.
                    Fresh vegetables, fruits and daily essentials
                    delivered to your doorstep.

                </p>


                <div class="footer-social">


                    <a href="{{ $setting?->facebook }}">
                        <i class="fab fa-facebook-f"></i>
                    </a>


                    <a href="{{ $setting?->instagram }}">
                        <i class="fab fa-instagram"></i>
                    </a>


                    <a href="{{ $setting?->twitter }}">
                        <i class="fab fa-twitter"></i>
                    </a>


                    <a href="{{ $setting?->youtube }}">
                        <i class="fab fa-youtube"></i>
                    </a>


                </div>


            </div>





            {{-- Quick Links --}}
            <div class="col-lg-2 col-md-6">


                <h5>

                    Quick Links

                </h5>


                <ul>


                    <li>
                        <a href="{{ route('home') }}">
                            Home
                        </a>
                    </li>


                    <li>
                        <a href="{{ route('shop') }}">
                            Shop
                        </a>
                    </li>


                    {{-- <li>
                        <a href="#">
                            About Us
                        </a>
                    </li>


                    <li>
                        <a href="#">
                            Contact
                        </a>
                    </li> --}}


                </ul>


            </div>





            {{-- Categories --}}
            <div class="col-lg-3 col-md-6">


                <h5>

                    Categories

                </h5>



                <ul>


                    @foreach(
                    \App\Models\Category::where('status',1)
                    ->take(5)
                    ->get()
                    as $category)


                    <li>

                        <a href="{{ route('shop.category',$category->slug) }}">
                            {{ $category->name }}
                        </a>

                    </li>


                    @endforeach


                </ul>


            </div>





            {{-- Contact --}}
            <div class="col-lg-3 col-md-6">


                <h5>

                    Contact

                </h5>



                <p>

                    <i class="fa fa-location-dot"></i>

                    {{ $setting?->address }}

                </p>



                <p>

                    <i class="fa fa-phone"></i>
                    {{ $setting?->phone }}

                </p>



                <p>

                    <i class="fa fa-envelope"></i>

                    {{ $setting?->email }}

                </p>



            </div>



        </div>


    </div>





    {{-- Bottom --}}
    <div class="footer-bottom">


        <div class="container text-center">


            <p class="mb-0">

            {{ $setting?->copyright }}

            </p>


        </div>


    </div>



</footer>
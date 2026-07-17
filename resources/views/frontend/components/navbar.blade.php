<nav class="navbar navbar-expand-lg gromuse-navbar sticky-top">

    <div class="container">


        {{-- Logo --}}
        <a class="navbar-brand gromuse-logo d-flex align-items-center" href="{{ route('home') }}">

            @if(!empty($setting->logo))

            <img src="{{ asset('storage/' . $setting->logo) }}" alt="Logo" style="height:45px">

            @else
            <i class="fa-solid fa-leaf me-2">GroceryGo</i>
            

             

            @endif

        </a>



        {{-- Mobile Button --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#gromuseMenu">

            <span class="navbar-toggler-icon"></span>

        </button>




        <div class="collapse navbar-collapse" id="gromuseMenu">



            {{-- Search Center --}}
            <form action="{{ route('shop') }}" method="GET" class="gromuse-search mx-lg-auto">


                <input type="text" name="search" placeholder="Search vegetables, fruits, groceries..."
                    value="{{ request('search') }}">


                <button>

                    <i class="fa-solid fa-search"></i>

                </button>


            </form>





            {{-- Actions --}}
            <div class="navbar-actions d-flex align-items-center gap-4">



                {{-- Wishlist --}}
                <a href="#" class="nav-icon">

                    <i class="fa-regular fa-heart"></i>

                </a>





                {{-- Cart --}}
                <a href="{{ auth()->check() ? route('cart') : route('login') }}" class="nav-icon position-relative">


                    <i class="fa-solid fa-cart-shopping"></i>


                    @auth

                    @php
                    $cartCount = auth()->user()->cart?->items()->count() ?? 0;
                    @endphp


                    @if($cartCount > 0)

                    <span class="cart-count">
                        {{ $cartCount }}
                    </span>

                    @endif

                    @endauth


                </a>







                {{-- User --}}
                @auth


                <div class="dropdown">

                    <a href="#" class="user-profile dropdown-toggle" data-bs-toggle="dropdown">

                        <i class="fa-solid fa-user"></i>

                        {{ auth()->user()->name }}

                    </a>

                    <ul class="dropdown-menu dropdown-menu-end">

                        @if(auth()->user()->is_admin)

                        <li>

                            <a class="dropdown-item" href="{{ route('admin.dashboard') }}">

                                <i class="fa-solid fa-gauge-high"></i>

                                Admin Dashboard

                            </a>

                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        @endif

                        <li>

                            <a class="dropdown-item" href="{{ route('profile') }}">

                                <i class="fa-solid fa-user-circle"></i>

                                My Profile

                            </a>

                        </li>

                        <li>

                            <a class="dropdown-item" href="{{ route('orders.index') }}">

                                <i class="fa-solid fa-box"></i>

                                My Orders

                            </a>

                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>

                            <form method="POST" action="{{ route('logout') }}">

                                @csrf

                                <button type="submit" class="dropdown-item">

                                    <i class="fa-solid fa-right-from-bracket"></i>

                                    Logout

                                </button>

                            </form>

                        </li>

                    </ul>

                </div>




                @else


                <a href="{{ route('login') }}" class="btn btn-success rounded-pill px-4">

                    Login

                </a>


                @endauth



            </div>


        </div>


    </div>


</nav>
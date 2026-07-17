<nav class="admin-navbar">

    <div class="navbar-left d-flex align-items-center">

        <button id="sidebarToggle" class="sidebar-toggle d-lg-none me-3">

            <i class="fa-solid fa-bars"></i>

        </button>

        <h5 class="mb-0">

            Welcome to {{ $setting?->site_name }}

        </h5>

    </div>




    <div class="navbar-right d-flex align-items-center gap-4">


        {{-- Notifications --}}

        <div class="dropdown">


            <a href="#" class="position-relative text-dark text-decoration-none" data-bs-toggle="dropdown">


                <i class="fa-solid fa-bell fs-5"></i>


                @php

                $unreadCount = $notifications
                ->where('is_read', false)
                ->count();

                @endphp


                @if($unreadCount > 0)

                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">

                    {{ $unreadCount }}

                </span>

                @endif


            </a>



            <ul class="dropdown-menu dropdown-menu-end shadow" style="width:350px;">


                @forelse($notifications as $notification)


                <li>

                    <a href="{{ route('admin.notifications.read', $notification->id) }}"
                        class="dropdown-item {{ $notification->is_read ? '' : 'bg-light fw-bold' }}">


                        <div class="d-flex gap-2">


                            <span style="font-size:20px">

                                {{ $notification->icon }}

                            </span>


                            <div>


                                <strong>

                                    {{ $notification->title }}

                                </strong>


                                <br>


                                <small class="text-muted">

                                    {{ $notification->message }}

                                </small>


                                <br>


                                <small class="text-secondary">

                                    {{ $notification->created_at->diffForHumans() }}

                                </small>


                            </div>


                        </div>


                    </a>

                </li>


                @empty


                <li>

                    <span class="dropdown-item text-muted">

                        No notifications

                    </span>

                </li>


                @endforelse


            </ul>


        </div>




        {{-- Profile Dropdown --}}

        <div class="dropdown">


            <a class="d-flex align-items-center text-decoration-none dropdown-toggle" href="#"
                data-bs-toggle="dropdown">


                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=4caf50&color=fff"
                    width="42" height="42" class="rounded-circle me-2">


                <strong>

                    {{ auth()->user()->name }}

                </strong>


            </a>



            <ul class="dropdown-menu dropdown-menu-end shadow">


                <li>

                    <a class="dropdown-item" href="{{ route('admin.profile') }}">

                        <i class="fa-solid fa-user me-2"></i>

                        Profile

                    </a>

                </li>
                <li>

                    <hr class="dropdown-divider">

                </li>

                <li>
                    <a class="dropdown-item" href="{{route('home')}}">
                        <i class="fa-solid fa-globe me-2"></i>
                        Website
                        </i>
                    </a>
                </li>



                <li>

                    <hr class="dropdown-divider">

                </li>



                <li>


                    <form method="POST" action="{{ route('logout') }}">


                        @csrf


                        <button class="dropdown-item text-danger">


                            <i class="fa-solid fa-right-from-bracket me-2"></i>

                            Logout


                        </button>


                    </form>


                </li>


            </ul>


        </div>


    </div>



</nav>
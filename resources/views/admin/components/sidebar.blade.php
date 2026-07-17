<div class="sidebar" id="adminSidebar">

    <!-- Logo -->
    <div class="sidebar-header">

        <a href="{{ route('admin.dashboard') }}" class="logo">

            @if($setting && $setting->logo)

            <img src="{{ asset('storage/' . $setting->logo) }}" alt="{{ $setting->site_name }}"
                style="height:50px; width:auto;">

            @else

            <i class="fa-solid fa-leaf me-2">GroceryGo</i>

           

            @endif

        </a>

    </div>

    <!-- Navigation -->
    <ul class="sidebar-menu">

        <li>
            <a href="{{ route('admin.dashboard') }}"
                class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li>
            <a href="{{ route('admin.categories.index') }}"
                class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="fa-solid fa-layer-group"></i>
                <span>Categories</span>
            </a>
        </li>

        <li>
            <a href="{{ route('admin.products.index') }}"
                class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="fa-solid fa-box"></i>
                <span>Products</span>
            </a>
        </li>

        <li>
            <a href="{{ route('admin.orders.index') }}"
                class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <i class="fa-solid fa-cart-shopping"></i>
                <span>Orders</span>
            </a>
        </li>

        <li>
            <a href="{{ route('admin.customers.index') }}"
                class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i>
                <span>Customers</span>
            </a>
        </li>

        <li>
            <a href="{{ route('admin.coupons.index') }}"
                class="{{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
                <i class="fa-solid fa-ticket"></i>
                <span>Coupons</span>
            </a>
        </li>

        <li>
            <a href="{{ route('admin.reviews.index') }}"
                class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                <i class="fa-solid fa-star"></i>
                <span>Reviews</span>
            </a>
        </li>


        <li>

            <a href="{{ route('admin.promo-banners.index') }}"
                class="{{ request()->routeIs('admin.promo-banners.*') ? 'active':'' }}">

                <i class="fa-solid fa-bullhorn"></i>

                <span>
                    Promo Banner
                </span>

            </a>

        </li>

        <li>

            <a href="{{ route('admin.newsletter-subscribers.index') }}"
                class="{{ request()->routeIs('admin.newsletter-subscribers.*') ? 'active' : '' }}">


                <i class="fa-solid fa-envelope"></i>


                <span>
                    Newsletter
                </span>


            </a>

        </li>

        <li>

            <a href="{{ route('admin.settings.edit') }}"
                class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">

                <i class="fa-solid fa-gear"></i>

                <span>Settings</span>

            </a>

        </li>

    </ul>

    <!-- Bottom -->
    <div class="sidebar-footer">

        {{-- <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i>
                Logout
            </button>

        </form> --}}

    </div>

</div>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
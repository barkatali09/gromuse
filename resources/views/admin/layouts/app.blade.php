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


    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">



    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">



    <!-- Admin CSS -->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/style.css') }}">


</head>



<body>

    <div class="admin-wrapper">

        @include('admin.components.sidebar')

        <div class="admin-content">

            @include('admin.components.navbar')

            @if(session('success'))

            <div class="alert alert-success alert-dismissible fade show">

                {{ session('success') }}


                <button class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>

            @endif

            <main class="dashboard-area p-4">

                @yield('content')

            </main>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


    <script>
        document.addEventListener('DOMContentLoaded', function () {

    const sidebar = document.getElementById('adminSidebar');
    const toggle = document.getElementById('sidebarToggle');
    const overlay = document.getElementById('sidebarOverlay');

    function closeSidebar() {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
    }

    function openSidebar() {
        sidebar.classList.add('show');
        overlay.classList.add('show');
    }

    toggle.addEventListener('click', function (e) {
        e.stopPropagation();

        if (sidebar.classList.contains('show')) {
            closeSidebar();
        } else {
            openSidebar();
        }
    });

    // Clicking the overlay closes the sidebar
    overlay.addEventListener('click', closeSidebar);

    // Clicking anywhere outside the sidebar closes it
    document.addEventListener('click', function (e) {

        if (
            window.innerWidth < 992 &&
            sidebar.classList.contains('show') &&
            !sidebar.contains(e.target) &&
            !toggle.contains(e.target)
        ) {
            closeSidebar();
        }

    });

    // Clicking a menu item closes it
    document.querySelectorAll('.sidebar-menu a').forEach(function (link) {

        link.addEventListener('click', function () {

            if (window.innerWidth < 992) {
                closeSidebar();
            }

        });

    });

    // Close automatically when switching to desktop
    window.addEventListener('resize', function () {

        if (window.innerWidth >= 992) {
            closeSidebar();
        }

    });

});
    </script>


    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @stack('scripts')

</body>


</html>
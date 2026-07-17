@extends('admin.layouts.app')


@section('content')


<div class="container-fluid">


    <div class="d-flex justify-content-between align-items-center mb-4">


        <div>

            <h2 class="fw-bold mb-1">
                Dashboard
            </h2>

            <p class="text-muted mb-0">
                Welcome back! Here is your store overview.
            </p>

        </div>






    </div>





    <div class="row g-4">



        {{-- Products --}}

        <div class="col-xl-3 col-md-6">


            <div class="dashboard-card">


                <div class="icon-box product-icon">

                    <i class="fa-solid fa-box"></i>

                </div>


                <div>

                    <h6>
                        Products
                    </h6>


                    <h2>
                        {{ $stats['products'] }}
                    </h2>


                    <span>
                        Total products
                    </span>


                </div>


            </div>


        </div>







        {{-- Categories --}}

        <div class="col-xl-3 col-md-6">


            <div class="dashboard-card">


                <div class="icon-box category-icon">

                    <i class="fa-solid fa-layer-group"></i>

                </div>


                <div>

                    <h6>
                        Categories
                    </h6>


                    <h2>
                        {{ $stats['categories'] }}
                    </h2>


                    <span>
                        Product categories
                    </span>


                </div>


            </div>


        </div>







        {{-- Orders --}}

        <div class="col-xl-3 col-md-6">


            <div class="dashboard-card">


                <div class="icon-box order-icon">

                    <i class="fa-solid fa-cart-shopping"></i>

                </div>


                <div>

                    <h6>
                        Orders
                    </h6>


                    <h2>
                        {{ $stats['orders'] }}
                    </h2>


                    <span>
                        Customer orders
                    </span>


                </div>


            </div>


        </div>







 {{-- Revenue --}}
        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card">
                <div class="icon-box bg-success text-white">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </div>

                <div>
                    <h6>Total Revenue</h6>
                    <h2>$ {{ number_format($stats['revenue'],2) }}</h2>
                    <span>Completed orders</span>
                </div>
            </div>
        </div>

        
        {{-- Customers --}}

        <div class="col-xl-3 col-md-6">


            <div class="dashboard-card">


                <div class="icon-box customer-icon">

                    <i class="fa-solid fa-users"></i>

                </div>


                <div>

                    <h6>
                        Customers
                    </h6>


                    <h2>
                        {{ $stats['customers'] }}
                    </h2>


                    <span>
                        Registered users
                    </span>


                </div>


            </div>


        </div>

       

        {{-- Pending Orders --}}
        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card">
                <div class="icon-box bg-warning text-white">
                    <i class="fa-solid fa-clock"></i>
                </div>

                <div>
                    <h6>Pending Orders</h6>
                    <h2>{{ $stats['pending_orders'] }}</h2>
                    <span>Need processing</span>
                </div>
            </div>
        </div>

        {{-- Low Stock --}}
        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card">
                <div class="icon-box bg-danger text-white">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>

                <div>
                    <h6>Low Stock</h6>
                    <h2>{{ $stats['low_stock'] }}</h2>
                    <span>Products ≤ 10</span>
                </div>
            </div>
        </div>

        {{-- Subscribers --}}
        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card">
                <div class="icon-box bg-info text-white">
                    <i class="fa-solid fa-envelope"></i>
                </div>

                <div>
                    <h6>Subscribers</h6>
                    <h2>{{ $stats['subscribers'] }}</h2>
                    <span>Newsletter users</span>
                </div>
            </div>
        </div>



    </div>

    <div class="row mt-5">

        <div class="col-lg-8">

            <div class="admin-panel">

                <div class="panel-header">
                    <h5>Monthly Revenue</h5>
                </div>

                <canvas id="monthlyRevenueChart" height="120"></canvas>

            </div>

        </div>
        

        <div class="col-lg-4">

            <div class="admin-panel">

                <div class="panel-header">
                    <h5>Weekly Orders</h5>
                </div>

                <canvas id="weeklyOrdersChart"></canvas>

            </div>

        </div>

    </div>








    {{-- Bottom Section --}}

    <div class="row mt-5 g-4">



        <div class="col-lg-8">


            <div class="admin-panel">


                <div class="panel-header">

                    <h5>
                        Recent Orders
                    </h5>


                    <a href="{{ route('admin.orders.index') }}">
                        View All
                    </a>


                </div>




                <table class="table align-middle">


                    <thead>

                        <tr>

                            <th>Order</th>

                            <th>Customer</th>

                            <th>Status</th>

                            <th>Total</th>

                            <th>Date</th>

                            <th>Action</th>

                        </tr>

                    </thead>


                    <tbody>


                        @if(isset($recentOrders))


                        @foreach($recentOrders as $order)


                        <tr>

                            <td>#{{ $order->order_number ?? $order->id }}</td>

                            <td>{{ $order->user->name ?? 'Guest' }}</td>

                            <td>

                                @php
                                $colors = [
                                'pending' => 'warning',
                                'processing' => 'primary',
                                'completed' => 'success',
                                'cancelled' => 'danger',
                                ];
                                @endphp

                                <span class="badge bg-{{ $colors[$order->status] ?? 'secondary' }}">
                                    {{ ucfirst($order->status) }}
                                </span>

                            </td>

                            <td>

                                $ {{ number_format($order->total,2) }}

                            </td>

                            <td>

                                {{ $order->created_at->format('d M Y') }}

                            </td>

                            <td>

                                <a href="{{ route('admin.orders.show',$order) }}"
                                    class="btn btn-sm btn-outline-success">

                                    View

                                </a>

                            </td>


                        </tr>


                        @endforeach


                        @else


                        <tr>

                            <td colspan="4" class="text-center text-muted">

                                No orders yet

                            </td>

                        </tr>


                        @endif


                    </tbody>


                </table>



            </div>


        </div>





        <div class="col-lg-4">


            <div class="admin-panel">


                <h5 class="mb-4">
                    Quick Actions
                </h5>



                <a href="{{ route('admin.products.create') }}" class="quick-action">

                    <i class="fa-solid fa-plus"></i>

                    Add Product

                </a>




                <a href="{{ route('admin.orders.index') }}" class="quick-action">

                    <i class="fa-solid fa-list"></i>

                    Manage Orders

                </a>





                <a href="{{ route('admin.customers.index') }}" class="quick-action">

                    <i class="fa-solid fa-users"></i>

                    Customers

                </a>



            </div>


        </div>




    </div>



</div>


@endsection

@push('scripts')

<script>
    new Chart(document.getElementById('monthlyRevenueChart'),{

    type:'line',

    data:{

        labels:[
            'Jan','Feb','Mar','Apr','May','Jun',
            'Jul','Aug','Sep','Oct','Nov','Dec'
        ],

        datasets:[{

            label:'Revenue',

            data:@json($monthlyRevenue),

            borderColor:'#4CAF50',

            backgroundColor:'rgba(76,175,80,.15)',

            fill:true,

            tension:.4

        }]

    }

});

new Chart(document.getElementById('weeklyOrdersChart'),{

    type:'bar',

    data:{

        labels:@json($weeklyLabels),

        datasets:[{

            label:'Orders',

            data:@json($weeklyOrders),

            backgroundColor:'#4CAF50'

        }]

    }

});

</script>

@endpush
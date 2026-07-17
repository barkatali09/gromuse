@extends('admin.layouts.app')

@section('content')


<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2>
            Customer Details
        </h2>

        <p class="text-muted mb-0">
            View customer information and orders
        </p>

    </div>


    <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">

        Back

    </a>

</div>




<div class="row">


    {{-- Customer Information --}}

    <div class="col-md-5">


        <div class="card shadow-sm border-0">


            <div class="card-body">


                <h5 class="mb-4">
                    Customer Information
                </h5>



                <p>
                    <strong>Name:</strong>

                    {{ $customer->name }}

                </p>



                <p>
                    <strong>Email:</strong>

                    {{ $customer->email }}

                </p>



                <p>
                    <strong>Phone:</strong>

                    {{ $customer->phone ?? 'N/A' }}

                </p>



                <p>
                    <strong>Registered:</strong>

                    {{ $customer->created_at->format('d M Y') }}

                </p>



            </div>


        </div>


    </div>





    {{-- Orders --}}

    <div class="col-md-7">


        <div class="card shadow-sm border-0">


            <div class="card-body">


                <h5 class="mb-4">

                    Customer Orders

                </h5>



                @if($customer->orders->count())


                <table class="table table-bordered">


                    <thead>

                        <tr>

                            <th>
                                Order ID
                            </th>


                            <th>
                                Total
                            </th>


                            <th>
                                Status
                            </th>


                            <th>
                                Date
                            </th>

                        </tr>

                    </thead>



                    <tbody>


                        @foreach($customer->orders as $order)


                        <tr>


                            <td>

                                #{{ $order->id }}

                            </td>



                            <td>

                                ${{ $order->total }}

                            </td>



                            <td>


                                @if($order->status == 'completed')

                                <span class="badge bg-success">

                                    Completed

                                </span>


                                @elseif($order->status == 'pending')


                                <span class="badge bg-warning">

                                    Pending

                                </span>


                                @else

                                <span class="badge bg-secondary">

                                    {{ ucfirst($order->status) }}

                                </span>


                                @endif


                            </td>



                            <td>

                                {{ $order->created_at->format('d M Y') }}

                            </td>


                        </tr>


                        @endforeach


                    </tbody>


                </table>



                @else


                <p class="text-muted">

                    No orders found.

                </p>


                @endif



            </div>


        </div>


    </div>


</div>


@endsection
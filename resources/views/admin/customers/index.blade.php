@extends('admin.layouts.app')

@section('content')


<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>
        Customers
    </h2>

</div>



@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif




<table class="table table-bordered table-hover">


    <thead>

        <tr>

            <th>
                #
            </th>


            <th>
                Name
            </th>


            <th>
                Email
            </th>


            <th>
                Phone
            </th>


            <th>
                Joined
            </th>


            <th>
                Action
            </th>

        </tr>

    </thead>



    <tbody>


        @foreach($customers as $customer)


        <tr>


            <td>

                {{ $customer->id }}

            </td>



            <td>

                {{ $customer->name }}

            </td>



            <td>

                {{ $customer->email }}

            </td>



            <td>

                {{ $customer->phone ?? 'N/A' }}

            </td>



            <td>

                {{ $customer->created_at->format('d M Y') }}

            </td>



            <td>


                <a href="{{ route('admin.customers.show',$customer) }}" class="btn btn-sm btn-primary">

                    View

                </a>


            </td>


        </tr>


        @endforeach



    </tbody>


</table>



<div class="mt-3">

    {{ $customers->links() }}

</div>


@endsection
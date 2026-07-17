@extends('admin.layouts.app')


@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>
        Promo Banners
    </h2>


    <a href="{{ route('admin.promo-banners.create') }}" class="btn btn-success">

        <i class="fa-solid fa-plus"></i>
        Add Banner

    </a>

</div>



<div class="card shadow border-0">

    <div class="card-body">


        <table class="table table-hover">


            <thead>

                <tr>

                    <th>
                        Title
                    </th>


                    <th>
                        Discount
                    </th>


                    <th>
                        Status
                    </th>


                    <th>
                        Action
                    </th>

                </tr>

            </thead>



            <tbody>


                @foreach($banners as $banner)


                <tr>


                    <td>

                        {{ $banner->title }}

                    </td>



                    <td>

                        {{ $banner->discount }}

                    </td>



                    <td>

                        <form action="{{ route('admin.promo-banners.toggle',$banner->id) }}" method="POST">

                            @csrf
                            @method('PATCH')


                            <button class="btn btn-sm 
        {{ $banner->status ? 'btn-success' : 'btn-secondary' }}">

                                {{ $banner->status ? 'Active' : 'Inactive' }}

                            </button>


                        </form>

                    </td>



                    <td>


                        <a href="{{ route('admin.promo-banners.edit',$banner->id) }}" class="btn btn-sm btn-primary">

                            <i class="fa-solid fa-edit"></i>

                        </a>



                        <form action="{{ route('admin.promo-banners.destroy',$banner->id) }}" method="POST"
                            class="d-inline">

                            @csrf
                            @method('DELETE')


                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete banner?')">

                                <i class="fa-solid fa-trash"></i>

                            </button>


                        </form>


                    </td>


                </tr>


                @endforeach


            </tbody>


        </table>


    </div>

</div>


@endsection
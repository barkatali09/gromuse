@extends('admin.layouts.app')


@section('content')


<div class="d-flex justify-content-between align-items-center mb-4">


    <h2>
        Newsletter Subscribers
    </h2>


    <a href="{{ route('admin.newsletter-subscribers.export') }}" class="btn btn-success">

        <i class="fa-solid fa-file-csv"></i>

        Export CSV

    </a>


</div>




<div class="card shadow border-0">


    <div class="card-body">


        <table class="table table-hover">


            <thead>

                <tr>

                    <th>
                        #
                    </th>


                    <th>
                        Email
                    </th>


                    <th>
                        Status
                    </th>


                    <th>
                        Date
                    </th>


                    <th>
                        Action
                    </th>

                </tr>


            </thead>



            <tbody>


                @forelse($subscribers as $subscriber)


                <tr>


                    <td>
                        {{ $subscriber->id }}
                    </td>



                    <td>
                        {{ $subscriber->email }}
                    </td>



                    <td>


                        @if($subscriber->status)

                        <span class="badge bg-success">
                            Active
                        </span>

                        @else

                        <span class="badge bg-secondary">
                            Inactive
                        </span>

                        @endif


                    </td>



                    <td>

                        {{ $subscriber->created_at->format('d M Y') }}

                    </td>



                    <td>


                        <form action="{{ route('admin.newsletter-subscribers.destroy',$subscriber->id) }}"
                            method="POST">


                            @csrf

                            @method('DELETE')


                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete subscriber?')">


                                <i class="fa-solid fa-trash"></i>


                            </button>


                        </form>


                    </td>



                </tr>


                @empty


                <tr>

                    <td colspan="5" class="text-center">

                        No subscribers found

                    </td>

                </tr>


                @endforelse


            </tbody>


        </table>


        {{ $subscribers->links() }}


    </div>


</div>


@endsection
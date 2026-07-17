@extends('admin.layouts.app')

@section('title','Reviews')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>Product Reviews</h2>

    </div>

    @if(session('success'))

    <div class="alert alert-success">

        {{ session('success') }}

    </div>

    @endif

    <div class="card shadow-sm">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead>

                    <tr>

                        <th>Customer</th>

                        <th>Product</th>

                        <th>Rating</th>

                        <th>Status</th>

                        <th>Date</th>

                        <th width="250">Actions</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($reviews as $review)

                    <tr>

                        <td>

                            {{ $review->user->name }}

                        </td>

                        <td>

                            {{ $review->product->name }}

                        </td>

                        <td class="text-warning">

                            @for($i=1;$i<=5;$i++) {{ $i <=$review->rating ? '★' : '☆' }}

                                @endfor

                        </td>

                        <td>

                            @if($review->status=='approved')

                            <span class="badge bg-success">

                                Approved

                            </span>

                            @elseif($review->status=='pending')

                            <span class="badge bg-warning text-dark">

                                Pending

                            </span>

                            @else

                            <span class="badge bg-danger">

                                Rejected

                            </span>

                            @endif

                        </td>

                        <td>

                            {{ $review->created_at->format('d M Y') }}

                        </td>

                        <td>

                            @if($review->status!='approved')

                            <form action="{{ route('admin.reviews.approve',$review) }}" method="POST" class="d-inline">

                                @csrf
                                @method('PUT')

                                <button class="btn btn-success btn-sm">

                                    Approve

                                </button>

                            </form>

                            @endif

                            @if($review->status!='rejected')

                            <form action="{{ route('admin.reviews.reject',$review) }}" method="POST" class="d-inline">

                                @csrf
                                @method('PUT')

                                <button class="btn btn-warning btn-sm">

                                    Reject

                                </button>

                            </form>

                            @endif

                            <form action="{{ route('admin.reviews.destroy',$review) }}" method="POST" class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm" onclick="return confirm('Delete review?')">

                                    Delete

                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="6" class="text-center py-5">

                            No reviews found.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="mt-3">

        {{ $reviews->links() }}

    </div>

</div>

@endsection
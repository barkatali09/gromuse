<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;


class ReviewController extends Controller
{


    /**
     * Reviews Listing
     */
    public function index(Request $request)
    {


        $reviews = Cache::remember(

            'admin_reviews_' . md5(
                json_encode($request->all())
            ),

            now()->addMinutes(5),

            function () use ($request) {


                $query = Review::with([


                    'user:id,name,email',


                    'product:id,name,image'


                ])
                    ->select([

                        'id',
                        'user_id',
                        'product_id',
                        'order_id',
                        'rating',
                        'comment',
                        'status',
                        'created_at'

                    ]);





                /*
                |--------------------------------------------------------------------------
                | Filter Status
                |--------------------------------------------------------------------------
                */


                if ($request->filled('status')) {


                    $query->where(
                        'status',
                        $request->status
                    );
                }





                /*
                |--------------------------------------------------------------------------
                | Search
                |--------------------------------------------------------------------------
                */

                if ($request->filled('search')) {


                    $search = $request->search;


                    $query->where(function ($q) use ($search) {


                        $q->where(
                            'comment',
                            'like',
                            "%{$search}%"
                        )

                            ->orWhereHas(
                                'user',
                                function ($user) use ($search) {

                                    $user->where(
                                        'name',
                                        'like',
                                        "%{$search}%"
                                    );
                                }
                            )

                            ->orWhereHas(
                                'product',
                                function ($product) use ($search) {

                                    $product->where(
                                        'name',
                                        'like',
                                        "%{$search}%"
                                    );
                                }
                            );
                    });
                }





                return $query

                    ->latest()

                    ->paginate(15)

                    ->withQueryString();
            }

        );





        return view(

            'admin.reviews.index',

            compact('reviews')

        );
    }





    /**
     * Review Details
     */
    public function show(Review $review)
    {


        $review->load([


            'user:id,name,email',


            'product:id,name,image',


            'order:id,order_number,total'


        ]);




        return view(

            'admin.reviews.show',

            compact('review')

        );
    }





    /**
     * Approve Review
     */
    public function approve(Review $review)
    {


        $review->update([

            'status' => 'approved'

        ]);



        $this->clearCache();



        return back()

            ->with(
                'success',
                'Review approved successfully.'
            );
    }





    /**
     * Reject Review
     */
    public function reject(Review $review)
    {


        $review->update([

            'status' => 'rejected'

        ]);



        $this->clearCache();



        return back()

            ->with(
                'success',
                'Review rejected successfully.'
            );
    }





    /**
     * Delete Review
     */
    public function destroy(Review $review)
    {


        $review->delete();



        $this->clearCache();



        return back()

            ->with(
                'success',
                'Review deleted successfully.'
            );
    }





    /**
     * Clear Review Cache
     */
    private function clearCache()
    {

        Cache::flush();
    }
}

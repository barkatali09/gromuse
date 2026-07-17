<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;


class CustomerController extends Controller
{


    /**
     * Customers Listing
     */
    public function index(Request $request)
    {


        $customers = Cache::remember(

            'admin_customers_page_' . $request->get('page', 1),

            now()->addMinutes(10),

            function () use ($request) {


                $query = User::query()
                    ->select([
                        'id',
                        'name',
                        'email',
                        'created_at'
                    ])
                    ->latest();



                /*
                |--------------------------------------------------------------------------
                | Search Customers
                |--------------------------------------------------------------------------
                */

                if ($request->filled('search')) {


                    $search = $request->search;


                    $query->where(function ($q) use ($search) {


                        $q->where(
                            'name',
                            'like',
                            "%{$search}%"
                        )
                            ->orWhere(
                                'email',
                                'like',
                                "%{$search}%"
                            );
                    });
                }



                return $query
                    ->paginate(10)
                    ->withQueryString();
            }

        );




        return view(

            'admin.customers.index',

            compact('customers')

        );
    }





    /**
     * Customer Details
     */
    public function show(User $customer)
    {


        $customer->load([

            'orders' => function ($query) {


                $query->select([

                    'id',
                    'user_id',
                    'order_number',
                    'status',
                    'total',
                    'created_at'

                ])
                    ->latest();
            }

        ]);




        return view(

            'admin.customers.show',

            compact('customer')

        );
    }
}

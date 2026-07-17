<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;


class CouponController extends Controller
{


    /**
     * Coupon Listing
     */
    public function index(Request $request)
    {

        $coupons = Cache::remember(

            'admin_coupons_page_' . $request->get('page', 1),

            now()->addMinutes(10),

            function () use ($request) {


                $query = Coupon::select([
                    'id',
                    'code',
                    'type',
                    'value',
                    'minimum_amount',
                    'maximum_discount',
                    'usage_limit',
                    'start_date',
                    'end_date',
                    'status',
                    'created_at'
                ])
                    ->latest();



                if ($request->filled('search')) {


                    $search = strtoupper(
                        $request->search
                    );


                    $query->where(
                        'code',
                        'like',
                        "%{$search}%"
                    );
                }



                if ($request->filled('status')) {


                    $query->where(
                        'status',
                        $request->status
                    );
                }



                return $query
                    ->paginate(10)
                    ->withQueryString();
            }

        );



        return view(

            'admin.coupons.index',

            compact('coupons')

        );
    }





    /**
     * Create Form
     */
    public function create()
    {
        return view(
            'admin.coupons.create'
        );
    }





    /**
     * Store Coupon
     */
    public function store(Request $request)
    {


        $validated = $this->validateCoupon(
            $request
        );



        $validated['code'] =
            strtoupper(
                $validated['code']
            );



        DB::transaction(function () use ($validated) {


            Coupon::create($validated);
        });



        Cache::forget(
            'admin_coupons_page_1'
        );



        Cache::forget(
            'active_coupons'
        );




        return redirect()

            ->route(
                'admin.coupons.index'
            )

            ->with(
                'success',
                'Coupon created successfully.'
            );
    }





    /**
     * Edit Coupon
     */
    public function edit(Coupon $coupon)
    {

        return view(
            'admin.coupons.edit',
            compact('coupon')
        );
    }





    /**
     * Update Coupon
     */
    public function update(
        Request $request,
        Coupon $coupon
    ) {


        $validated = $this->validateCoupon(
            $request,
            $coupon
        );



        $validated['code'] =
            strtoupper(
                $validated['code']
            );



        DB::transaction(function () use (
            $coupon,
            $validated
        ) {


            $coupon->update(
                $validated
            );
        });



        Cache::forget(
            'admin_coupons_page_1'
        );


        Cache::forget(
            'active_coupons'
        );




        return redirect()

            ->route(
                'admin.coupons.index'
            )

            ->with(
                'success',
                'Coupon updated successfully.'
            );
    }





    /**
     * Delete Coupon
     */
    public function destroy(Coupon $coupon)
    {


        $coupon->delete();



        Cache::forget(
            'admin_coupons_page_1'
        );


        Cache::forget(
            'active_coupons'
        );



        return redirect()

            ->route(
                'admin.coupons.index'
            )

            ->with(
                'success',
                'Coupon deleted successfully.'
            );
    }





    /**
     * Coupon Validation
     */
    private function validateCoupon(
        Request $request,
        ?Coupon $coupon = null
    ) {


        return $request->validate([


            'code' => [
                'required',
                'string',
                'max:50',
                'unique:coupons,code,' .
                    ($coupon?->id ?? 'NULL')
            ],


            'type' =>
            'required|in:fixed,percentage',



            'value' => [

                'required',
                'numeric',
                'min:0',

            ],



            'minimum_amount' =>
            'nullable|numeric|min:0',



            'maximum_discount' =>
            'nullable|numeric|min:0',



            'usage_limit' =>
            'nullable|integer|min:1',



            'start_date' =>
            'required|date',



            'end_date' =>
            'required|date|after_or_equal:start_date',



            'status' =>
            'required|boolean',


        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromoBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;


class PromoBannerController extends Controller
{


    /**
     * Banner Listing
     */
    public function index()
    {


        $banners = Cache::remember(

            'admin_promo_banners',

            now()->addMinutes(10),

            function () {


                return PromoBanner::select([

                    'id',
                    'title',
                    'description',
                    'discount',
                    'button_text',
                    'button_url',
                    'status',
                    'created_at'

                ])
                    ->latest()
                    ->get();
            }

        );



        return view(

            'admin.promo-banners.index',

            compact('banners')

        );
    }





    /**
     * Create Banner
     */
    public function create()
    {

        return view(
            'admin.promo-banners.create'
        );
    }





    /**
     * Store Banner
     */
    public function store(Request $request)
    {


        $data = $this->validateBanner(
            $request
        );



        PromoBanner::create($data);



        $this->clearCache();



        return redirect()

            ->route(
                'admin.promo-banners.index'
            )

            ->with(
                'success',
                'Promo banner created successfully.'
            );
    }





    /**
     * Edit Banner
     */
    public function edit(PromoBanner $promoBanner)
    {


        return view(

            'admin.promo-banners.edit',

            compact('promoBanner')

        );
    }





    /**
     * Update Banner
     */
    public function update(
        Request $request,
        PromoBanner $promoBanner
    ) {


        $data = $this->validateBanner(
            $request
        );



        $promoBanner->update($data);



        $this->clearCache();



        return redirect()

            ->route(
                'admin.promo-banners.index'
            )

            ->with(
                'success',
                'Promo banner updated successfully.'
            );
    }





    /**
     * Delete Banner
     */
    public function destroy(
        PromoBanner $promoBanner
    ) {


        $promoBanner->delete();



        $this->clearCache();



        return back()

            ->with(
                'success',
                'Promo banner deleted successfully.'
            );
    }





    /**
     * Toggle Status
     */
    public function toggle(
        PromoBanner $promoBanner
    ) {


        $promoBanner->update([

            'status' =>
            !$promoBanner->status

        ]);



        $this->clearCache();



        return back()

            ->with(
                'success',
                'Banner status updated successfully.'
            );
    }





    /**
     * Validation
     */
    private function validateBanner(
        Request $request
    ) {


        return $request->validate([


            'title' => [
                'required',
                'string',
                'max:255'
            ],



            'description' => [
                'nullable',
                'string'
            ],



            'discount' => [
                'nullable',
                'string',
                'max:50'
            ],



            'button_text' => [
                'required',
                'string',
                'max:100'
            ],



            'button_url' => [
                'required',
                'string',
                'max:255'
            ],



            'status' => [
                'nullable',
                'boolean'
            ]


        ]);
    }





    /**
     * Clear Banner Cache
     */
    private function clearCache()
    {


        Cache::forget(
            'admin_promo_banners'
        );


        Cache::forget(
            'frontend_promo_banners'
        );
    }
}

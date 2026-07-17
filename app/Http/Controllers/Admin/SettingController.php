<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;


class SettingController extends Controller
{


    /**
     * Edit Settings
     */
    public function edit()
    {


        $setting = Cache::remember(
            'site_settings',
            now()->addHour(),
            function () {

                return Setting::firstOrCreate([]);
            }
        );



        return view(
            'admin.settings.edit',
            compact('setting')
        );
    }





    /**
     * Update Settings
     */
    public function update(Request $request)
    {


        $setting = Setting::firstOrCreate([]);




        $data = $request->validate([


            /*
            |--------------------------------------------------------------------------
            | General
            |--------------------------------------------------------------------------
            */


            'site_name' =>
            'required|string|max:255',


            'tagline' =>
            'nullable|string|max:255',



            'logo' =>
            'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',



            'favicon' =>
            'nullable|image|mimes:png,ico,svg|max:1024',





            /*
            |--------------------------------------------------------------------------
            | Contact
            |--------------------------------------------------------------------------
            */


            'email' =>
            'nullable|email|max:255',


            'phone' =>
            'nullable|string|max:50',


            'address' =>
            'nullable|string',


            'google_map' =>
            'nullable|string',





            /*
            |--------------------------------------------------------------------------
            | Social
            |--------------------------------------------------------------------------
            */


            'facebook' =>
            'nullable|url',


            'instagram' =>
            'nullable|url',


            'twitter' =>
            'nullable|url',


            'linkedin' =>
            'nullable|url',


            'youtube' =>
            'nullable|url',





            /*
            |--------------------------------------------------------------------------
            | Homepage
            |--------------------------------------------------------------------------
            */


            'hero_title' =>
            'nullable|string|max:255',



            'hero_subtitle' =>
            'nullable|string',

            'hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',


            'hero_button_text' =>
            'nullable|string|max:255',


            'hero_button_url' =>
            'nullable|string|max:255',



            'hero_second_button_text' => 'nullable|string|max:255',

            'hero_second_button_url' => 'nullable|string|max:255',




            /*
            |--------------------------------------------------------------------------
            | Footer
            |--------------------------------------------------------------------------
            */


            'footer_description' =>
            'nullable|string',


            'copyright' =>
            'nullable|string|max:255',





            /*
            |--------------------------------------------------------------------------
            | SEO
            |--------------------------------------------------------------------------
            */


            'meta_title' =>
            'nullable|string|max:255',


            'meta_description' =>
            'nullable|string',


            'meta_keywords' =>
            'nullable|string',


        ]);






        DB::transaction(function () use (
            $request,
            $setting,
            &$data
        ) {



            /*
            |--------------------------------------------------------------------------
            | Remove Logo
            |--------------------------------------------------------------------------
            */


            if ($request->boolean('remove_logo')) {


                $this->deleteFile(
                    $setting->logo
                );


                $data['logo'] = null;
            }





            /*
            |--------------------------------------------------------------------------
            | Upload Logo
            |--------------------------------------------------------------------------
            */


            if ($request->hasFile('logo')) {


                $this->deleteFile(
                    $setting->logo
                );


                $data['logo'] =
                    $request
                    ->file('logo')
                    ->store(
                        'settings',
                        'public'
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | Upload Hero Image
            |--------------------------------------------------------------------------
            */


            if ($request->hasFile('hero_image')) {

                $this->deleteFile($setting->hero_image);

                $data['hero_image'] = $request
                    ->file('hero_image')
                    ->store('settings', 'public');
            }




            /*
            |--------------------------------------------------------------------------
            | Upload Favicon
            |--------------------------------------------------------------------------
            */


            if ($request->hasFile('favicon')) {


                $this->deleteFile(
                    $setting->favicon
                );



                $data['favicon'] =
                    $request
                    ->file('favicon')
                    ->store(
                        'settings',
                        'public'
                    );
            }





            $setting->update($data);
        });





        /*
        |--------------------------------------------------------------------------
        | Clear Cache
        |--------------------------------------------------------------------------
        */


        Cache::forget(
            'site_settings'
        );



        return back()->with(

            'success',

            'Settings updated successfully.'

        );
    }





    /**
     * Delete Stored File
     */
    private function deleteFile($file)
    {


        if (
            $file &&
            Storage::disk('public')
            ->exists($file)
        ) {


            Storage::disk('public')
                ->delete($file);
        }
    }
}

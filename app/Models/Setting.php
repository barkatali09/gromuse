<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Setting extends Model
{


    // protected $fillable = [

    //     'site_name',
    //     'tagline',

    //     'logo',
    //     'favicon',

    //     'email',
    //     'phone',
    //     'address',
    //     'google_map',

    //     'facebook',
    //     'instagram',
    //     'twitter',
    //     'linkedin',
    //     'youtube',

    //     'hero_title',
    //     'hero_subtitle',
    //     'hero_button_text',
    //     'hero_button_url',

    //     'footer_description',
    //     'copyright',

    //     'meta_title',
    //     'meta_description',
    //     'meta_keywords',

    // ];

    protected $fillable = [

    'site_name',
    'tagline',

    'logo',
    'favicon',

    'email',
    'phone',
    'address',
    'google_map',

    'facebook',
    'instagram',
    'twitter',
    'linkedin',
    'youtube',

    'hero_title',
    'hero_subtitle',
    'hero_image',

    'hero_button_text',
    'hero_button_url',

    'hero_second_button_text',
    'hero_second_button_url',

    'footer_description',
    'copyright',

    'meta_title',
    'meta_description',
    'meta_keywords',

];





    protected $casts = [

        // future boolean settings can be added here

    ];






    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */


    public function logoUrl()
    {

        return $this->logo
            ? asset('storage/' . $this->logo)
            : asset('images/default-logo.png');
    }





    public function faviconUrl()
    {

        return $this->favicon
            ? asset('storage/' . $this->favicon)
            : asset('images/favicon.ico');
    }






    /*
    |--------------------------------------------------------------------------
    | Singleton Access
    |--------------------------------------------------------------------------
    */


    public static function current()
    {

        return static::firstOrCreate([]);
    }
}

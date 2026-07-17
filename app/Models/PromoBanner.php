<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class PromoBanner extends Model
{


    protected $fillable = [

        'title',
        'description',
        'discount',
        'button_text',
        'button_url',
        'status'

    ];





    protected $casts = [

        'status' => 'boolean',

    ];






    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */


    public function scopeActive($query)
    {

        return $query->where(
            'status',
            true
        );
    }





    public function scopeLatestActive($query)
    {

        return $query
            ->where(
                'status',
                true
            )
            ->latest();
    }
}

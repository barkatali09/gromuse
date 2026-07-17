<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class Category extends Model
{


    protected $fillable = [

        'name',
        'slug',
        'image',
        'status'

    ];





    protected $casts = [

        'status' => 'boolean',

    ];





    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */


    public function products()
    {

        return $this->hasMany(
            Product::class
        );
    }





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





    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */


    public function imageUrl()
    {

        return $this->image
            ? asset('storage/' . $this->image)
            : asset('images/default-category.png');
    }
}

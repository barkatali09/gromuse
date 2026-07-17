<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;


class Product extends Model
{


    protected $fillable = [

        'category_id',
        'brand_id',

        'name',
        'slug',

        'description',

        'price',
        'sale_price',

        'stock',

        'image',

        'status'

    ];




    protected $casts = [

        'price' =>
        'decimal:2',

        'sale_price' =>
        'decimal:2',

        'status' =>
        'boolean',

        'stock' =>
        'integer',

    ];





    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */


    public function category()
    {

        return $this->belongsTo(
            Category::class
        );
    }





    public function brand()
    {

        return $this->belongsTo(
            Brand::class
        );
    }





    public function wishlists()
    {

        return $this->hasMany(
            Wishlist::class
        );
    }





    public function reviews()
    {

        return $this->hasMany(
            Review::class
        )
            ->where(
                'status',
                'approved'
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





    public function scopeInStock($query)
    {

        return $query->where(
            'stock',
            '>',
            0
        );
    }






    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */


    public function finalPrice(): Attribute
    {

        return Attribute::make(

            get: function () {


                return $this->sale_price
                    ?? $this->price;
            }

        );
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Order extends Model
{


    protected $fillable = [

        'user_id',
        'address_id',

        'order_number',

        'subtotal',
        'discount',
        'total',

        'status',
        'payment_status',
        'latitude',
        'longitude',

    ];





    protected $casts = [

        'subtotal' =>
        'decimal:2',

        'discount' =>
        'decimal:2',

        'total' =>
        'decimal:2',

    ];





    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */


    public function items()
    {

        return $this->hasMany(
            OrderItem::class
        );
    }





    public function reviews()
    {

        return $this->hasMany(
            Review::class
        );
    }





    public function address()
    {

        return $this->belongsTo(
            Address::class
        );
    }





    public function user()
    {

        return $this->belongsTo(
            User::class
        );
    }







    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */


    public function scopePending($query)
    {

        return $query->where(
            'status',
            'pending'
        );
    }





    public function scopeCompleted($query)
    {

        return $query->where(
            'status',
            'completed'
        );
    }





    public function scopeCancelled($query)
    {

        return $query->where(
            'status',
            'cancelled'
        );
    }





    public function scopePaid($query)
    {

        return $query->where(
            'payment_status',
            'paid'
        );
    }







    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */


    public function isCompleted(): bool
    {

        return $this->status === 'completed';
    }





    public function isCancelled(): bool
    {

        return $this->status === 'cancelled';
    }





    public function canBeCancelled(): bool
    {

        return in_array(
            $this->status,
            [
                'pending',
                'processing'
            ]
        );
    }





    public function calculateTotal()
    {

        return $this->subtotal
            -
            $this->discount;
    }
}

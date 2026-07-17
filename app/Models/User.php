<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{

    use HasFactory, Notifiable;



    protected $fillable = [

        'name',
        'email',
        'password',
        'is_admin'

    ];





    protected $hidden = [

        'password',
        'remember_token'

    ];





    protected $casts = [

        'is_admin' => 'boolean',

        'email_verified_at' => 'datetime',

        'password' => 'hashed',

    ];






    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */


    public function cart()
    {

        return $this->hasOne(
            Cart::class
        );
    }





    public function orders()
    {

        return $this->hasMany(
            Order::class
        );
    }





    public function wishlist()
    {

        return $this->hasMany(
            Wishlist::class
        );
    }





    public function reviews()
    {

        return $this->hasMany(
            Review::class
        );
    }





    public function addresses()
    {

        return $this->hasMany(
            Address::class
        );
    }





    public function defaultAddress()
    {

        return $this->hasOne(
            Address::class
        )
            ->where(
                'is_default',
                true
            );
    }








    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */


    public function scopeCustomers($query)
    {

        return $query->where(
            'is_admin',
            false
        );
    }





    public function scopeAdmins($query)
    {

        return $query->where(
            'is_admin',
            true
        );
    }








    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */


    public function isAdmin(): bool
    {

        return $this->is_admin;
    }





    public function totalOrders()
    {

        return $this->orders()
            ->count();
    }





    public function totalSpent()
    {

        return $this->orders()
            ->where(
                'status',
                'completed'
            )
            ->sum('total');
    }
}

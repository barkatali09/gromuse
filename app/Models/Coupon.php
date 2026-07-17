<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [

        'code',

        'type',

        'value',

        'minimum_amount',

        'expires_at',

        'usage_limit',

        'used',

        'is_active'

    ];

    protected $casts = [

        'start_date' => 'date',

        'end_date' => 'date',

        'status' => 'boolean'

    ];
}

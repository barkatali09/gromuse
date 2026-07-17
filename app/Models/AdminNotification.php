<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class AdminNotification extends Model
{

    protected $table = 'admin_notifications';


    protected $fillable = [

        'type',
        'title',
        'message',
        'icon',
        'color',
        'is_read',
        'url',

    ];


    protected $casts = [

        'is_read' => 'boolean',

    ];
}

<?php

namespace App\Services;

use App\Models\AdminNotification;


class NotificationService
{

    public static function send(
        $type,
        $title,
        $message,
        $url = null
    ) {

        AdminNotification::create([

            'type' => $type,

            'title' => $title,

            'message' => $message,

            'icon' => self::icon($type),

            'color' => self::color($type),

            'url' => $url,

        ]);
    }



    private static function icon($type)
    {

        return match ($type) {

            'new_order' => '🛒',

            'order_cancelled' => '❌',

            'new_review' => '⭐',

            'low_stock' => '📦',

            'out_of_stock' => '⚠️',

            'new_user' => '👤',

            'coupon_expiring' => '🎟️',

            'contact' => '✉️',

            default => '🔔'
        };
    }



    private static function color($type)
    {

        return match ($type) {

            'new_order' => 'success',

            'order_cancelled' => 'danger',

            'new_review' => 'warning',

            'low_stock' => 'warning',

            'out_of_stock' => 'danger',

            'new_user' => 'primary',

            'coupon_expiring' => 'purple',

            'contact' => 'info',

            default => 'secondary'
        };
    }
}

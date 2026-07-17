<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AdminNotification;


class AdminNotificationSeeder extends Seeder
{
    public function run(): void
    {

        AdminNotification::create([
            'type' => 'new_order',
            'title' => 'New Order Received',
            'message' => 'Order #1001 has been placed successfully.',
            'icon' => '🛒',
            'color' => 'success',
            'is_read' => false,
            'url' => '/admin/orders',
        ]);


        AdminNotification::create([
            'type' => 'order_cancelled',
            'title' => 'Order Cancelled',
            'message' => 'Order #1002 was cancelled by customer.',
            'icon' => '❌',
            'color' => 'danger',
            'is_read' => false,
            'url' => '/admin/orders',
        ]);


        AdminNotification::create([
            'type' => 'low_stock',
            'title' => 'Low Stock Alert',
            'message' => 'Fresh Apples stock is running low.',
            'icon' => '📦',
            'color' => 'warning',
            'is_read' => false,
            'url' => '/admin/products',
        ]);


        AdminNotification::create([
            'type' => 'new_user',
            'title' => 'New User Registered',
            'message' => 'A new customer registered on Gromuse.',
            'icon' => '👤',
            'color' => 'primary',
            'is_read' => false,
            'url' => '/admin/users',
        ]);


        AdminNotification::create([
            'type' => 'contact',
            'title' => 'New Contact Message',
            'message' => 'You received a new customer message.',
            'icon' => '✉️',
            'color' => 'info',
            'is_read' => false,
            'url' => '/admin/contact',
        ]);
    }
}

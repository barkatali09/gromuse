<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class OrderStatusUpdatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public $order) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'title' => 'Order Status Updated',

            'message' => 'Your order status has been updated.',

            'order_id' => $this->order->id,

            'order_number' => $this->order->order_number,

            'status' => $this->order->status,

            'total' => $this->order->total,
        ];
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;

class NotificationController extends Controller
{
    public function markAsRead($id)
    {
        $notification = AdminNotification::findOrFail($id);


        // Mark notification as read
        $notification->update([
            'is_read' => 1
        ]);


        // Redirect if URL exists
        if ($notification->url) {
            return redirect($notification->url);
        }


        return back();
    }
}

<?php

namespace App\Http\Controllers\Frontend;


use App\Http\Controllers\Controller;
use App\Models\Order;




class OrderController extends Controller
{


    public function index()
    {

        $orders = Order::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);


        return view('frontend.orders.index', compact('orders'));
    }

    public function success()
    {
        return view('frontend.orders.success');
    }

    public function show(Order $order)
    {


        abort_if(
            $order->user_id !== auth()->id(),
            403
        );


        return view(
            'frontend.orders.show',
            compact('order')
        );
    }
}

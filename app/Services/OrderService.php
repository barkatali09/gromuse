<?php

namespace App\Services;


use App\Models\Order;
use App\Models\Address;
use App\Models\User;
use Illuminate\Support\Facades\DB;



class OrderService
{


    public function createOrder(User $user, Address $address)
    {


        return DB::transaction(function () use ($user, $address) {



            $cart = $user->cart
                ->load('items.product');



            $subtotal = 0;



            foreach ($cart->items as $item) {

                $subtotal +=
                    $item->price * $item->quantity;



                // reduce stock

                $item->product->decrement(
                    'stock',
                    $item->quantity
                );
            }




            $order = Order::create([


                'user_id' => $user->id,
                'address_id' => $address->id,


                'order_number' => 'GRM-'
                    . time(),


                'subtotal' => $subtotal,


                'discount' => 0,


                'total' => $subtotal,


                'status' => 'pending',


                'payment_status' => 'unpaid'


            ]);





            foreach ($cart->items as $item) {


                $order->items()->create([


                    'product_id' => $item->product_id,


                    'quantity' => $item->quantity,


                    'price' => $item->price


                ]);
            }





            // clear cart

            $cart->items()->delete();



            return $order;
        });
    }
}

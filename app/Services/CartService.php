<?php

namespace App\Services;


use App\Models\Cart;


class CartService
{


    public function getCart()
    {

        return Cart::firstOrCreate([
            'user_id' => auth()->id()
        ]);
    }



    public function add($product, $qty = 1)
    {

        $cart = $this->getCart();


        $item = $cart->items()
            ->where(
                'product_id',
                $product->id
            )
            ->first();



        if ($item) {

            $item->increment(
                'quantity',
                $qty
            );
        } else {

            $cart->items()->create([

                'product_id' => $product->id,

                'quantity' => $qty,

                'price' => $product->price

            ]);
        }
    }
}

<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\CartItem;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(CartService $cartService)
    {
        $cart = $cartService->getCart();

        $cartItems = CartItem::select(
            'id',
            'cart_id',
            'product_id',
            'quantity',
            'price'
        )
            ->with([
                'product:id,name,slug,price,sale_price,image,stock,status'
            ])
            ->where('cart_id', $cart->id)
            ->get();

        return view(
            'frontend.cart.index',
            compact('cartItems')
        );
    }

    public function add(Product $product, CartService $cartService)
    {
        if (!$product->status) {
            return back()->with(
                'error',
                'This product is unavailable.'
            );
        }

        if ($product->stock <= 0) {
            return back()->with(
                'error',
                'Product is out of stock.'
            );
        }

        $cartService->add($product);

        return back()->with(
            'success',
            'Product added to cart.'
        );
    }

    public function updateQuantity(Request $request, CartItem $cartItem)
    {
        $request->validate([
            'action' => [
                'required',
                'in:increase,decrease'
            ],
        ]);

        $cartItem->loadMissing('cart', 'product');

        abort_if(
            $cartItem->cart->user_id !== auth()->id(),
            403
        );

        if (
            $request->action === 'increase' &&
            $cartItem->quantity < $cartItem->product->stock
        ) {
            $cartItem->increment('quantity');
        }

        if (
            $request->action === 'decrease' &&
            $cartItem->quantity > 1
        ) {
            $cartItem->decrement('quantity');
        }

        return back()->with(
            'success',
            'Cart updated successfully.'
        );
    }

    public function destroy(CartItem $cartItem)
    {
        $cartItem->loadMissing('cart');

        abort_if(
            $cartItem->cart->user_id !== auth()->id(),
            403
        );

        $cartItem->delete();

        return back()->with(
            'success',
            'Item removed from cart.'
        );
    }
}

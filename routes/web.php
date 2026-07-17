<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ProductController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\ShopController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\OrderController;
use App\Http\Controllers\Frontend\WishlistController;
use App\Http\Controllers\Frontend\CouponController;
use App\Http\Controllers\Frontend\ReviewController;
use App\Http\Controllers\Frontend\AddressController;
use App\Http\Controllers\Frontend\ProfileController;
use App\Http\Controllers\Frontend\CategoryController;
use App\Http\Controllers\Frontend\NewsletterController;


Route::get('/', function () {
    return view('welcome');
});



Route::get(
    '/',
    [HomeController::class, 'index']
)
    ->name('home');



Route::get(
    '/login',
    [LoginController::class, 'index']
)
    ->name('login');



Route::post(
    '/login',
    [LoginController::class, 'login']
);



Route::post(
    '/logout',
    [LoginController::class, 'logout']
)
    ->name('logout');



Route::get(
    '/register',
    [RegisterController::class, 'index']
)
    ->name('register');


Route::post(
    '/register',
    [RegisterController::class, 'store']
);





Route::get(
    '/product/{slug}',
    [ProductController::class, 'show']
)
    ->name('product.details');


Route::middleware('auth')
    ->group(function () {

        Route::get(
            '/cart',
            [CartController::class, 'index']
        )
            ->name('cart');


        Route::post(
            '/cart/add/{product}',
            [CartController::class, 'add']
        )
            ->name('cart.add');
        // Route::post(
        //     'cart/remove/{product}',
        //     [CartController::class, 'remove']
        // )
        //     ->name('cart.remove');

        Route::patch('/cart/{cartItem}/quantity', [CartController::class, 'updateQuantity'])
            ->name('cart.quantity');

        Route::delete('/cart/remove/{cartItem}', [CartController::class, 'destroy'])
            ->name('cart.remove');
    });


Route::get(
    '/shop',
    [ShopController::class, 'index']
)
    ->name('shop');

Route::get(
    '/shop/category/{slug}',
    [ProductController::class, 'category']
)
    ->name('shop.category');

Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index');

Route::get(
    '/categories/{category:slug}',
    [CategoryController::class, 'show']
)->name('categories.show');





Route::middleware('auth')
    ->group(function () {


        Route::get(
            '/checkout',
            [CheckoutController::class, 'index']
        )
            ->name('checkout');



        Route::post(
            '/checkout',
            [CheckoutController::class, 'store']
        )
            ->name('checkout.store');
    });





Route::get(
    '/orders',
    [OrderController::class, 'index']
)
    ->middleware('auth')
    ->name('orders.index');




Route::middleware('auth')->group(function () {

    Route::get('/wishlist', [WishlistController::class, 'index'])
        ->name('wishlist');

    Route::post('/wishlist/{product}', [WishlistController::class, 'store'])
        ->name('wishlist.store');

    Route::delete('/wishlist/{product}', [WishlistController::class, 'destroy'])
        ->name('wishlist.destroy');
});




Route::post(
    '/coupon/apply',
    [CouponController::class, 'apply']
)->name('coupon.apply');




Route::middleware('auth')->group(function () {

    Route::post(
        '/products/{product}/reviews',
        [ReviewController::class, 'store']
    )->name('reviews.store');

    Route::get(
        '/reviews/{review}/edit',
        [ReviewController::class, 'edit']
    )->name('reviews.edit');

    Route::put(
        '/reviews/{review}',
        [ReviewController::class, 'update']
    )->name('reviews.update');

    Route::delete(
        '/reviews/{review}',
        [ReviewController::class, 'destroy']
    )->name('reviews.destroy');
});




Route::middleware('auth')->group(function () {

    Route::resource('addresses', AddressController::class)
        ->except('show');

    Route::put(
        'addresses/{address}/default',
        [AddressController::class, 'makeDefault']
    )->name('addresses.default');
});





Route::get('/order/success', [OrderController::class, 'success'])
    ->name('order.success');





Route::middleware('auth')->group(function () {


    Route::get(
        '/my-orders',
        [OrderController::class, 'index']
    )->name('orders.index');



    Route::get(
        '/my-orders/{order}',
        [OrderController::class, 'show']
    )->name('orders.show');
});





Route::middleware('auth')->group(function () {


    Route::get(
        '/profile',
        [ProfileController::class, 'index']
    )->name('profile');


    Route::post(
        '/profile/update',
        [ProfileController::class, 'update']
    )->name('profile.update');


    Route::post(
        '/profile/password',
        [ProfileController::class, 'password']
    )->name('profile.password');
});


// NewsLetter





Route::post(
    '/newsletter/subscribe',
    [NewsletterController::class, 'store']
)->name('newsletter.subscribe');

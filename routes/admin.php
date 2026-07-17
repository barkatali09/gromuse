<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\NotificationController;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\PromoBannerController;
use App\Http\Controllers\Admin\NewsletterSubscriberController;
use App\Http\Controllers\Admin\SettingController;



Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {


        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/dashboard',
            [DashboardController::class, 'index']
        )
            ->name('dashboard');



        /*
        |--------------------------------------------------------------------------
        | Products Management
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'categories',
            CategoryController::class
        );


        Route::resource(
            'brands',
            BrandController::class
        );


        Route::resource(
            'products',
            ProductController::class
        );



        /*
        |--------------------------------------------------------------------------
        | Orders Management
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'orders',
            OrderController::class
        )
            ->only([
                'index'
            ]);


        Route::put(
            'orders/{order}/status',
            [OrderController::class, 'updateStatus']
        )
            ->name('orders.status');



        /*
        |--------------------------------------------------------------------------
        | Coupons Management
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'coupons',
            CouponController::class
        );



        /*
        |--------------------------------------------------------------------------
        | Reviews Management
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'reviews',
            ReviewController::class
        )
            ->only([
                'index',
                'show',
                'destroy'
            ]);


        Route::put(
            'reviews/{review}/approve',
            [ReviewController::class, 'approve']
        )
            ->name('reviews.approve');


        Route::put(
            'reviews/{review}/reject',
            [ReviewController::class, 'reject']
        )
            ->name('reviews.reject');

        Route::get(
            'customers',
            [CustomerController::class, 'index']
        )
            ->name('customers.index');

        Route::get(
            'customers/{customer}',
            [CustomerController::class, 'show']
        )
            ->name('customers.show');

        Route::get(
            '/orders/{order}',
            [OrderController::class, 'show']
        )->name('orders.show');

        Route::put(
            '/orders/{order}/status',
            [OrderController::class, 'updateStatus']
        )->name('orders.status');


        // Settings

        Route::get(
            'settings',
            [SettingController::class, 'edit']
        )->name('settings.edit');

        Route::put(
            'settings',
            [SettingController::class, 'update']
        )->name('settings.update');
    });





Route::get(
    '/admin/notifications/{id}/read',
    [NotificationController::class, 'markAsRead']
)->name('admin.notifications.read');










Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {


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

Route::get('/admin/orders/{order}/invoice', [OrderController::class, 'invoice'])
    ->name('admin.orders.invoice');




// Promo Banner





Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::resource(
        'promo-banners',
        PromoBannerController::class
    );
});


Route::patch(
    '/admin/promo-banners/{promoBanner}/toggle',
    [PromoBannerController::class, 'toggle']
)->name('admin.promo-banners.toggle');




// NewsLetterSubscriber




Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {


        Route::get(
            '/newsletter-subscribers',
            [NewsletterSubscriberController::class, 'index']
        )
            ->name('newsletter-subscribers.index');



        Route::delete(
            '/newsletter-subscribers/{newsletterSubscriber}',
            [NewsletterSubscriberController::class, 'destroy']
        )
            ->name('newsletter-subscribers.destroy');



        Route::get(
            '/newsletter-subscribers-export',
            [NewsletterSubscriberController::class, 'export']
        )
            ->name('newsletter-subscribers.export');
    });

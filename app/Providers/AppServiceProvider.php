<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Pagination\Paginator;

use App\Models\AdminNotification;
use App\Models\PromoBanner;
use App\Models\Setting;


class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        /*
        |--------------------------------------------------------------------------
        | Admin Notifications
        |--------------------------------------------------------------------------
        */
        View::composer('admin.components.navbar', function ($view) {

            $notifications = Cache::remember(
                'admin_notifications',
                now()->addMinutes(5),
                function () {

                    return AdminNotification::latest()
                        ->limit(5)
                        ->get();
                }
            );

            $view->with('notifications', $notifications);
        });

        /*
        |--------------------------------------------------------------------------
        | Frontend Promo Banner
        |--------------------------------------------------------------------------
        */
        View::composer('frontend.sections.promo-banner', function ($view) {

            $banner = Cache::rememberForever(
                'promo_banner',
                function () {

                    return PromoBanner::where('status', true)
                        ->latest()
                        ->first();
                }
            );

            $view->with('banner', $banner);
        });

        /*
        |--------------------------------------------------------------------------
        | Global Settings
        |--------------------------------------------------------------------------
        */
        View::composer('*', function ($view) {

            $setting = Cache::rememberForever(
                'settings',
                function () {

                    return Setting::first();
                }
            );

            $view->with('setting', $setting);
        });
    }
}

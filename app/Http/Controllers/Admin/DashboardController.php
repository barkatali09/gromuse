<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\NewsletterSubscriber;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Dashboard Statistics (Cached)
        |--------------------------------------------------------------------------
        */

        $stats = Cache::remember(
            'dashboard_stats',
            now()->addMinutes(10),
            function () {

                return [

                    'products' => Product::count(),

                    'categories' => Category::count(),

                    'orders' => Order::count(),

                    'customers' => User::where('is_admin', false)->count(),

                    'revenue' => Order::where('status', 'completed')->sum('total'),

                    'pending_orders' => Order::where('status', 'pending')->count(),

                    'low_stock' => Product::where('stock', '<=', 10)->count(),

                    'subscribers' => NewsletterSubscriber::count(),

                ];
            }
        );

        /*
        |--------------------------------------------------------------------------
        | Recent Orders
        |--------------------------------------------------------------------------
        */

        $recentOrders = Cache::remember(
            'dashboard_recent_orders',
            now()->addMinutes(5),
            function () {

                return Order::select(
                    'id',
                    'user_id',
                    'status',
                    'total',
                    'created_at'
                )
                    ->with('user:id,name')
                    ->latest()
                    ->take(5)
                    ->get();
            }
        );

        /*
        |--------------------------------------------------------------------------
        | Monthly Revenue (1 Query)
        |--------------------------------------------------------------------------
        */

        $monthlyRevenue = Cache::remember(
            'dashboard_monthly_revenue',
            now()->addMinutes(30),
            function () {

                $data = Order::selectRaw('
                        MONTH(created_at) as month,
                        SUM(total) as revenue
                    ')
                    ->where('status', 'completed')
                    ->whereYear('created_at', now()->year)
                    ->groupBy('month')
                    ->pluck('revenue', 'month');

                return collect(range(1, 12))
                    ->map(fn($month) => (float) ($data[$month] ?? 0))
                    ->values();
            }
        );

        /*
        |--------------------------------------------------------------------------
        | Weekly Orders (1 Query)
        |--------------------------------------------------------------------------
        */

        $weeklyData = Cache::remember(
            'dashboard_weekly_orders',
            now()->addMinutes(10),
            function () {

                return Order::selectRaw("
                        DATE(created_at) as order_date,
                        COUNT(*) as total
                    ")
                    ->whereDate(
                        'created_at',
                        '>=',
                        now()->subDays(6)
                    )
                    ->groupBy('order_date')
                    ->pluck('total', 'order_date');
            }
        );

        $weeklyLabels = [];
        $weeklyOrders = [];

        foreach (range(6, 0) as $day) {

            $date = now()->subDays($day);

            $weeklyLabels[] = $date->format('D');

            $weeklyOrders[] = (int) ($weeklyData[$date->toDateString()] ?? 0);
        }

        return view(
            'admin.dashboard',
            compact(
                'stats',
                'recentOrders',
                'monthlyRevenue',
                'weeklyLabels',
                'weeklyOrders'
            )
        );
    }
}

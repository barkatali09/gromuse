<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Notifications\OrderStatusUpdatedNotification;


class OrderController extends Controller
{


    /**
     * Orders Listing
     */
    public function index(Request $request)
    {

        $query = Order::with([
            'user:id,name,email',
            'items.product:id,name,stock'
        ])
            ->latest();



        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request->search;


            $query->where(function ($q) use ($search) {


                $q->where(
                    'order_number',
                    'like',
                    "%{$search}%"
                )

                    ->orWhereHas(
                        'user',
                        function ($user) use ($search) {

                            $user->where(
                                'name',
                                'like',
                                "%{$search}%"
                            );
                        }
                    );
            });
        }




        /*
        |--------------------------------------------------------------------------
        | Filter Status
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {

            $query->where(
                'status',
                $request->status
            );
        }




        $orders = $query
            ->paginate(10)
            ->withQueryString();





        /*
        |--------------------------------------------------------------------------
        | Cached Statistics
        |--------------------------------------------------------------------------
        */

        $stats = Cache::remember(
            'admin_order_stats',
            now()->addMinutes(5),
            function () {


                return [

                    'total' =>
                    Order::count(),


                    'pending' =>
                    Order::where(
                        'status',
                        'pending'
                    )->count(),


                    'completed' =>
                    Order::where(
                        'status',
                        'completed'
                    )->count(),


                    'revenue' =>
                    Order::where(
                        'status',
                        'completed'
                    )
                        ->sum('total'),

                ];
            }
        );




        return view(
            'admin.orders.index',
            compact(
                'orders',
                'stats'
            )
        );
    }





    /**
     * Update Order Status
     */
    public function updateStatus(
        Request $request,
        Order $order
    ) {


        $request->validate([

            'status' =>
            'required|in:pending,processing,completed,cancelled'

        ]);



        $order->load(
            'items.product'
        );



        $oldStatus = $order->status;

        $newStatus = $request->status;



        if ($oldStatus === $newStatus) {


            return back()
                ->with(
                    'info',
                    "Order is already {$newStatus}."
                );
        }




        DB::transaction(function () use (
            $order,
            $oldStatus,
            $newStatus
        ) {



            /*
            |--------------------------------------------------------------------------
            | Reduce Stock
            |--------------------------------------------------------------------------
            */

            if (
                $oldStatus !== 'completed'
                &&
                $newStatus === 'completed'
            ) {


                foreach ($order->items as $item) {


                    $product = $item->product;



                    if (
                        $product->stock <
                        $item->quantity
                    ) {


                        throw new \Exception(
                            "Insufficient stock for {$product->name}"
                        );
                    }



                    $product->decrement(
                        'stock',
                        $item->quantity
                    );
                }
            }





            /*
            |--------------------------------------------------------------------------
            | Restore Stock
            |--------------------------------------------------------------------------
            */

            if (
                $oldStatus === 'completed'
                &&
                $newStatus === 'cancelled'
            ) {


                foreach ($order->items as $item) {


                    $item->product
                        ->increment(
                            'stock',
                            $item->quantity
                        );
                }
            }





            $order->update([

                'status' => $newStatus

            ]);
        });





        /*
        |--------------------------------------------------------------------------
        | Clear Cache
        |--------------------------------------------------------------------------
        */

        Cache::forget(
            'admin_order_stats'
        );





        /*
        |--------------------------------------------------------------------------
        | Notify Customer
        |--------------------------------------------------------------------------
        */

        $order->user->notify(
            new OrderStatusUpdatedNotification($order)
        );




        return back()
            ->with(
                'success',
                'Order status updated successfully.'
            );
    }





    /**
     * Order Details
     */
    public function show(Order $order)
    {


        $order->load([

            'user',
            'address',
            'items.product'

        ]);



        return view(
            'admin.orders.show',
            compact('order')
        );
    }





    /**
     * Download Invoice
     */
    public function invoice(Order $order)
    {


        $order->load([

            'user',
            'address',
            'items.product'

        ]);



        $pdf = Pdf::loadView(

            'admin.orders.invoice-pdf',

            compact('order')

        );



        return $pdf->download(

            'Invoice-' . $order->id . '.pdf'

        );
    }
}

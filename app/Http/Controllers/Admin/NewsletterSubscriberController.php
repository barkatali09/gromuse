<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\StreamedResponse;


class NewsletterSubscriberController extends Controller
{


    /**
     * Subscribers Listing
     */
    public function index(Request $request)
    {


        $subscribers = Cache::remember(

            'admin_newsletter_subscribers_' .
                $request->get('page', 1),

            now()->addMinutes(10),

            function () use ($request) {


                $query = NewsletterSubscriber::select([

                    'id',
                    'email',
                    'status',
                    'created_at'

                ])
                    ->latest();




                /*
                |--------------------------------------------------------------------------
                | Search
                |--------------------------------------------------------------------------
                */

                if ($request->filled('search')) {


                    $query->where(
                        'email',
                        'like',
                        '%' .
                            $request->search .
                            '%'
                    );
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




                return $query

                    ->paginate(10)

                    ->withQueryString();
            }

        );




        return view(

            'admin.newsletter-subscribers.index',

            compact('subscribers')

        );
    }





    /**
     * Delete Subscriber
     */
    public function destroy(
        NewsletterSubscriber $newsletterSubscriber
    ) {


        $newsletterSubscriber->delete();



        Cache::forget(
            'admin_newsletter_subscribers_1'
        );



        return back()

            ->with(
                'success',
                'Subscriber deleted successfully.'
            );
    }





    /**
     * Export Subscribers CSV
     */
    public function export(): StreamedResponse
    {


        $filename =
            'newsletter-subscribers-' .
            now()->format('Y-m-d') .
            '.csv';




        return response()->streamDownload(

            function () {


                $handle = fopen(
                    'php://output',
                    'w'
                );



                fputcsv($handle, [

                    'ID',
                    'Email',
                    'Status',
                    'Subscribed Date'

                ]);





                NewsletterSubscriber::select([

                    'id',
                    'email',
                    'status',
                    'created_at'

                ])
                    ->chunkById(
                        500,
                        function ($subscribers) use ($handle) {



                            foreach ($subscribers as $subscriber) {


                                fputcsv($handle, [


                                    $subscriber->id,


                                    $subscriber->email,


                                    $subscriber->status
                                        ? 'Active'
                                        : 'Inactive',


                                    $subscriber->created_at
                                        ->format('Y-m-d')


                                ]);
                            }
                        }
                    );




                fclose($handle);
            },

            $filename

        );
    }
}

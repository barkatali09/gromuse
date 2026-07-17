<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Store a new review.
     */
    public function store(Request $request, Product $product)
    {
        // User must be logged in
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Validation
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title'  => 'required|string|max:255',
            'review' => 'required|string|max:1000',
        ]);

        // Verify customer purchased this product
        $orderItem = OrderItem::where('product_id', $product->id)
            ->whereHas('order', function ($query) {
                $query->where('user_id', auth()->id())
                    ->where('status', 'completed');
            })
            ->first();

        if (!$orderItem) {
            return back()->with(
                'error',
                'Only customers who purchased this product can leave a review.'
            );
        }

        // Prevent duplicate review
        $alreadyReviewed = Review::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->exists();

        if ($alreadyReviewed) {
            return back()->with(
                'error',
                'You have already reviewed this product.'
            );
        }

        // Save review
        Review::create([
            'user_id'    => auth()->id(),
            'product_id' => $product->id,
            'order_id'   => $orderItem->order_id,
            'rating'     => $validated['rating'],
            'title'      => $validated['title'],
            'review'     => $validated['review'],
            'status'     => 'pending',
        ]);

        return back()->with(
            'success',
            'Thank you! Your review has been submitted and is awaiting approval.'
        );
    }

    /**
     * Edit review form.
     */
    public function edit(Review $review)
    {
        abort_if($review->user_id !== auth()->id(), 403);

        return view('frontend.reviews.edit', compact('review'));
    }

    /**
     * Update review.
     */
    public function update(Request $request, Review $review)
    {
        abort_if($review->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title'  => 'required|string|max:255',
            'review' => 'required|string|max:1000',
        ]);

        $review->update([
            'rating' => $validated['rating'],
            'title' => $validated['title'],
            'review' => $validated['review'],

            // Require approval again after editing
            'status' => 'pending',
        ]);

        return redirect()
            ->route('product.details', $review->product->slug)
            ->with(
                'success',
                'Review updated successfully. It is awaiting approval.'
            );
    }

    /**
     * Delete review.
     */
    public function destroy(Review $review)
    {
        abort_if($review->user_id !== auth()->id(), 403);

        $review->delete();

        return back()->with(
            'success',
            'Review deleted successfully.'
        );
    }
}

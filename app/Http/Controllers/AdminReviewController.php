<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class AdminReviewController extends Controller
{
    /**
     * Display all reviews
     */
    public function index()
    {
        $reviews = Review::with(['user', 'product'])
                    ->latest()
                    ->get();

        $totalReviews = $reviews->count();
        $productsWithReviews = $reviews->groupBy('product_id')->count();
        $averageRating = $reviews->avg('rating');

        return view('Admin.adminreview', compact('reviews', 'totalReviews', 'productsWithReviews', 'averageRating'));
    }

    /**
     * Delete a review
     */
    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();

        return redirect()->back()->with('success', 'Review deleted successfully');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Product;
use App\Models\Order;
use Auth;

class ReviewController extends Controller
{
    // Show review page
    public function index($productId = null)
    {
        $userOrders = [];
        $product = null;
        $reviews = [];

        // Get user's completed orders if authenticated
        if (Auth::check()) {
            $userOrders = Order::where('user_id', Auth::id())
                        ->where('status', 'completed')
                        ->with('product')
                        ->latest()
                        ->get();
        }

        // If product ID is provided, get the product and its reviews
        if ($productId) {
            $product = Product::findOrFail($productId);
            $reviews = Review::with('user')
                        ->where('product_id', $productId)
                        ->latest()
                        ->get();
        }

        return view('rating', compact('userOrders', 'product', 'reviews'));
    }

    // Store review
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string'
        ]);

        // Prevent duplicate review for the same product by the same user
        $existing = Review::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->first();
        if ($existing) {
            return redirect()->back()->with('success', 'You have already rated this product.');
        }

        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
            'rating' => $request->rating,
            'review' => $request->review,
        ]);

        return redirect()->route('viewproduct', ['id' => $request->product_id])->with('success', 'Thank you for your review!');
    }
}
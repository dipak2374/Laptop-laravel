<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Add product to wishlist
     */
    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        // User must be logged in
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to add to wishlist'
            ], 401);
        }

        $userId = Auth::id();

        // Prevent duplicate wishlist entry
        Wishlist::firstOrCreate([
            'user_id' => $userId,
            'product_id' => $validated['product_id'],
        ]);

        $count = Wishlist::where('user_id', $userId)->count();

        return response()->json([
            'success' => true,
            'message' => 'Product added to wishlist',
            'wishlist_count' => $count
        ], 200);

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);
        $product = Product::findOrFail($validated['product_id']);

        // Check if product is in stock
        if ($product->stock < $validated['quantity']) {
            return response()->json(['message' => 'Not enough stock available'], 400);
        }

        if (Auth::check()) {
            $userId = Auth::id();
            $item = CartItem::where('user_id', $userId)->where('product_id', $product->id)->first();

            if ($item) {
                $newQty = $item->quantity + $validated['quantity'];
                if ($newQty > $product->stock) {
                    return response()->json(['message' => 'Cannot add more than available stock'], 400);
                }
                $item->quantity = $newQty;
                $item->save();
            } else {
                CartItem::create([
                    'user_id' => $userId,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'image' => $product->image,
                    'price' => $product->price,
                    'quantity' => $validated['quantity']
                ]);
            }

            $cartItems = CartItem::where('user_id', $userId)->get();
            $cart = [];
            foreach ($cartItems as $ci) {
                $cart[$ci->product_id] = [
                    'product_id' => $ci->product_id,
                    'name' => $ci->product_name,
                    'price' => (float)$ci->price,
                    'quantity' => $ci->quantity,
                    'image' => $ci->image
                ];
            }

            return response()->json(['message' => 'Product added to cart successfully', 'cart_count' => count($cart), 'cart' => $cart], 200);
        }
    }

    /**
     * View wishlist
     */
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $wishlist = Wishlist::with('product')
            ->where('user_id', Auth::id())
            ->get();

        return view('wishlist', compact('wishlist'));
    }

    /**
     * Remove product from wishlist
     */
    public function remove($productId)
    {
        if (Auth::check()) {
            $userId = Auth::id();
            Wishlist::where('user_id', $userId)->where('product_id', $productId)->delete();
            $items = Wishlist::where('user_id', $userId)->get();
            $wishlist = [];
            foreach ($items as $ci) {
                $wishlist[$ci->product_id] = ['product_id' => $ci->product_id, 'name' => $ci->product_name, 'price' => (float)$ci->price, 'image' => $ci->image];
            }

            return response()->json(['message' => 'Product removed from wishlist', 'wishlist' => $wishlist]);
        }

        $wishlist = session()->get('wishlist', []);
        unset($wishlist[$productId]);
        session()->put('wishlist', $wishlist);

        return response()->json(['message' => 'Product removed from wishlist', 'wishlist' => $wishlist]);
    }

    /*
      Clear wishlist
    */
    public function clear()
    {
        if (Auth::check()) {
            Wishlist::where('user_id', Auth::id())->delete();
            return response()->json(['message' => 'Wishlist cleared']);
        }

        session()->forget('wishlist');
        return response()->json(['message' => 'Wishlist cleared']);
    }
    
}
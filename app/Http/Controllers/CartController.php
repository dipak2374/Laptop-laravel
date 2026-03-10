<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Add item to cart
     */
    public function add(Request $request)
    {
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

        // Guest session fallback
        $productId = $product->id;
        $cart = session()->get('cart', []);
        if (isset($cart[$productId])) {
            $newQty = $cart[$productId]['quantity'] + $validated['quantity'];
            if ($newQty > $product->stock) {
                return response()->json(['message' => 'Cannot add more than available stock'], 400);
            }
            $cart[$productId]['quantity'] = $newQty;
        } else {
            $cart[$productId] = ['product_id' => $product->id, 'name' => $product->name, 'price' => $product->price, 'quantity' => $validated['quantity'], 'image' => $product->image];
        }
        session()->put('cart', $cart);

        return response()->json(['message' => 'Product added to cart successfully', 'cart_count' => count($cart), 'cart' => $cart], 200);
    }

    /**
     * View cart
     */
    public function view()
    {
        if (Auth::check()) {
            $userId = Auth::id();
            $items = CartItem::where('user_id', $userId)->get();
            $cart = [];
            foreach ($items as $ci) {
                $cart[$ci->product_id] = ['product_id' => $ci->product_id, 'name' => $ci->product_name, 'price' => (float)$ci->price, 'quantity' => $ci->quantity, 'image' => $ci->image];
            }
        } else {
            $cart = session()->get('cart', []);
        }

        return view('cart', compact('cart'));
    }

    /**
     * Remove item from cart
     */
    public function remove($productId)
    {
        if (Auth::check()) {
            $userId = Auth::id();
            CartItem::where('user_id', $userId)->where('product_id', $productId)->delete();
            $items = CartItem::where('user_id', $userId)->get();
            $cart = [];
            foreach ($items as $ci) {
                $cart[$ci->product_id] = ['product_id' => $ci->product_id, 'name' => $ci->product_name, 'price' => (float)$ci->price, 'quantity' => $ci->quantity, 'image' => $ci->image];
            }

            return response()->json(['message' => 'Product removed from cart', 'cart' => $cart]);
        }

        $cart = session()->get('cart', []);
        unset($cart[$productId]);
        session()->put('cart', $cart);

        return response()->json(['message' => 'Product removed from cart', 'cart' => $cart]);
    }

    /**
     * Update item quantity in cart
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);
        $product = Product::findOrFail($validated['product_id']);

        if ($product->stock < $validated['quantity']) {
            return response()->json(['message' => 'Not enough stock available', 'success' => false], 400);
        }

        if (Auth::check()) {
            $userId = Auth::id();
            $item = CartItem::where('user_id', $userId)->where('product_id', $validated['product_id'])->first();
            if (!$item) {
                return response()->json(['message' => 'Product not in cart', 'success' => false], 404);
            }
            $item->quantity = $validated['quantity'];
            $item->save();

            $items = CartItem::where('user_id', $userId)->get();
            $cart = [];
            foreach ($items as $ci) {
                $cart[$ci->product_id] = ['product_id' => $ci->product_id, 'name' => $ci->product_name, 'price' => (float)$ci->price, 'quantity' => $ci->quantity, 'image' => $ci->image];
            }

            return response()->json(['message' => 'Quantity updated', 'success' => true, 'cart' => $cart], 200);
        }

        $cart = session()->get('cart', []);
        if (!isset($cart[$validated['product_id']])) {
            return response()->json(['message' => 'Product not in cart', 'success' => false], 404);
        }
        $cart[$validated['product_id']]['quantity'] = $validated['quantity'];
        session()->put('cart', $cart);

        return response()->json(['message' => 'Quantity updated', 'success' => true, 'cart' => $cart], 200);
    }

    /**
     * Clear entire cart
     */
    public function clear()
    {
        if (Auth::check()) {
            CartItem::where('user_id', Auth::id())->delete();
            return response()->json(['message' => 'Cart cleared']);
        }

        session()->forget('cart');
        return response()->json(['message' => 'Cart cleared']);
    }
}

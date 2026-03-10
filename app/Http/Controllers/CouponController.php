<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coupon;
use App\Models\CartItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CouponController extends Controller
{
    public function apply(Request $request)
    {
        try {
            $validated = $request->validate([
                'code' => 'required|string'
            ]);
            $code = $validated['code'];

        $coupon = Coupon::where('code', $code)->first();
        if (! $coupon) {
            return response()->json(['success' => false, 'message' => 'Coupon not found'], 404);
        }

        if (! $coupon->active) {
            return response()->json(['success' => false, 'message' => 'Coupon is inactive'], 422);
        }

        if ($coupon->expires_at && Carbon::now()->greaterThan($coupon->expires_at)) {
            return response()->json(['success' => false, 'message' => 'Coupon has expired'], 422);
        }

        if (! is_null($coupon->usage_limit) && $coupon->used >= $coupon->usage_limit) {
            return response()->json(['success' => false, 'message' => 'Coupon usage limit reached'], 422);
        }

        // Build cart (match checkout/cart logic)
        $cart = [];
        if (auth()->check()) {
            $items = CartItem::where('user_id', auth()->id())->get();
            foreach ($items as $ci) {
                $cart[$ci->product_id] = [
                    'product_id' => $ci->product_id,
                    'name' => $ci->product_name,
                    'price' => (float)$ci->price,
                    'quantity' => $ci->quantity,
                    'image' => $ci->image,
                ];
            }
        } else {
            $cart = session('cart', []);
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += ((float)$item['price']) * $item['quantity'];
        }

        if ($total <= 0) {
            return response()->json(['success' => false, 'message' => 'Cart is empty'], 422);
        }

        // Calculate discount
        $discount = 0;
        if ($coupon->type === 'percent') {
            $discount = round($total * ($coupon->value / 100), 2);
        } else {
            $discount = round(min($coupon->value, $total), 2);
        }

        // Store coupon in session
        session(['coupon' => [
            'code' => $coupon->code,
            'type' => $coupon->type,
            'value' => (float)$coupon->value,
            'discount' => $discount,
        ]]);

        $newTotal = round($total - $discount, 2);

        return response()->json([
            'success' => true,
            'message' => 'Coupon applied',
            'coupon' => session('coupon'),
            'discount' => $discount,
            'total' => $newTotal,
            'cart' => $cart,
        ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Coupon apply error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    public function remove(Request $request)
    {
        session()->forget('coupon');

        // Rebuild cart total
        $cart = [];
        if (auth()->check()) {
            $items = CartItem::where('user_id', auth()->id())->get();
            foreach ($items as $ci) {
                $cart[$ci->product_id] = [
                    'product_id' => $ci->product_id,
                    'name' => $ci->product_name,
                    'price' => (float)$ci->price,
                    'quantity' => $ci->quantity,
                    'image' => $ci->image,
                ];
            }
        } else {
            $cart = session('cart', []);
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += ((float)$item['price']) * $item['quantity'];
        }

        return response()->json([
            'success' => true,
            'message' => 'Coupon removed',
            'total' => round($total, 2),
            'cart' => $cart,
        ]);
    }
}

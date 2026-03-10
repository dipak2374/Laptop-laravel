<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;

class OrderController extends Controller
{
    private $api;

    public function __construct()
    {
        try {
            $this->api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
        } catch (\Exception $e) {
            Log::error('Razorpay API init failed: ' . $e->getMessage());
        }
    }

    /**
     * Create Razorpay order for payment
     */
    public function createPaymentOrder(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'address' => 'required|string|max:1000',
                'mobile' => 'required|string|max:10',
                'amount' => 'required|numeric|min:1',
            ]);

            $amountInPaise = (int)($validated['amount'] * 100); // Convert to paise

            Log::info('Creating Razorpay order', [
                'amount_paise' => $amountInPaise,
                'user_id' => Auth::id(),
            ]);

            $order = $this->api->order->create([
                'amount' => $amountInPaise,
                'currency' => 'INR',
                'receipt' => 'receipt#' . Auth::id() . '-' . time(),
            ]);

            Log::info('Razorpay order created', ['order_id' => $order['id']]);

            // Store payment intent in session
            session([
                'payment_intent' => [
                    'order_id' => $order['id'],
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'address' => $validated['address'],
                    'mobile' => $validated['mobile'],
                    'amount' => $validated['amount'],
                ]
            ]);

            return response()->json([
                'success' => true,
                'order_id' => $order['id'],
                'amount' => $amountInPaise, // Return paise
            ]);
        } catch (\Exception $e) {
            Log::error('Payment creation failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Payment creation failed: ' . $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Verify Razorpay payment and place order
     */
    public function verifyPayment(Request $request)
    {
        $validated = $request->validate([
            'razorpay_payment_id' => 'required|string',
            'razorpay_order_id' => 'required|string',
            'razorpay_signature' => 'required|string',
        ]);

        try {
            // Verify signature
            $this->api->utility->verifyPaymentSignature([
                'razorpay_order_id' => $validated['razorpay_order_id'],
                'razorpay_payment_id' => $validated['razorpay_payment_id'],
                'razorpay_signature' => $validated['razorpay_signature'],
            ]);

            // Payment verified, create orders
            $paymentIntent = session('payment_intent');
            if (!$paymentIntent) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment session expired',
                ], 400);
            }

            $userId = Auth::id();
            $cartItems = CartItem::where('user_id', $userId)->get();

            if ($cartItems->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cart is empty',
                ], 400);
            }

            // Calculate total cart subtotal (before discount)
            $cartSubtotal = $cartItems->sum(function($item) {
                return $item->price * $item->quantity;
            });
            
            // Get final paid amount (after discount) from payment intent
            $finalPaidAmount = (float)($paymentIntent['amount'] ?? $cartSubtotal);
            
            // Get coupon code from session if applied
            $coupon = session('coupon', null);
            $couponCode = $coupon ? ($coupon['code'] ?? null) : null;
            
            // Create order records and decrement stock
            foreach ($cartItems as $item) {
                $itemSubtotal = $item->price * $item->quantity;
                
                // Calculate proportional final amount for this item (after discount)
                $itemFinalAmount = 0;
                if ($cartSubtotal > 0) {
                    $itemFinalAmount = round(($itemSubtotal / $cartSubtotal) * $finalPaidAmount, 2);
                } else {
                    $itemFinalAmount = $itemSubtotal;
                }
                
                Order::create([
                    'user_id' => $userId,
                    'product_id' => $item->product_id,
                    'email' => $paymentIntent['email'],
                    'product_name' => $item->product_name,
                    'image' => $item->image,
                    'address' => $paymentIntent['address'],
                    'quantity' => $item->quantity,
                    'total_amount' => $itemFinalAmount,
                    'coupon_code' => $couponCode,
                    'status' => 'pending',
                ]);

                // Decrement product stock
                $product = \App\Models\Product::find($item->product_id);
                if ($product && $product->stock >= $item->quantity) {
                    $product->stock -= $item->quantity;
                    $product->save();
                    Log::info('Product stock decremented', [
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'new_stock' => $product->stock,
                    ]);
                }
            }

            // Clear cart
            CartItem::where('user_id', $userId)->delete();
            session()->forget('payment_intent');

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Payment verification failed: ' . $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Place an order without payment (legacy)
     */
    public function placeOrder(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'address' => 'required|string|max:1000',
            'mobile' => 'required|string|max:30',
        ]);

        $userId = Auth::id();
        $cartItems = CartItem::where('user_id', $userId)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->back()->with('error', 'Your cart is empty');
        }

        // Calculate total cart subtotal (before discount)
        $cartSubtotal = $cartItems->sum(function($item) {
            return $item->price * $item->quantity;
        });
        
        // Get coupon discount if applied
        $coupon = session('coupon', null);
        $totalDiscount = 0;
        $couponCode = null;
        if ($coupon) {
            $totalDiscount = (float)($coupon['discount'] ?? 0);
            $couponCode = $coupon['code'] ?? null;
        }
        
        // Calculate final paid amount (after discount)
        $finalPaidAmount = max(0, $cartSubtotal - $totalDiscount);

        // Create order records for each cart item and decrement stock
        foreach ($cartItems as $item) {
            $itemSubtotal = $item->price * $item->quantity;
            
            // Calculate proportional final amount for this item (after discount)
            $itemFinalAmount = 0;
            if ($cartSubtotal > 0) {
                $itemFinalAmount = round(($itemSubtotal / $cartSubtotal) * $finalPaidAmount, 2);
            } else {
                $itemFinalAmount = $itemSubtotal;
            }
            
            Order::create([
                'user_id' => $userId,
                'product_id' => $item->product_id,
                'email' => $validated['email'],
                'product_name' => $item->product_name,
                'image' => $item->image,
                'address' => $validated['address'],
                'quantity' => $item->quantity,
                'total_amount' => $itemFinalAmount,
                'coupon_code' => $couponCode,
                'status' => 'pending',
            ]);

            // Decrement product stock
            $product = \App\Models\Product::find($item->product_id);
            if ($product && $product->stock >= $item->quantity) {
                $product->stock -= $item->quantity;
                $product->save();
                Log::info('Product stock decremented', [
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'new_stock' => $product->stock,
                ]);
            }
        }

        // Clear persisted cart after order placement
        CartItem::where('user_id', $userId)->delete();

        return redirect()->route('order')->with('success', 'Order placed successfully');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\CartItem;
use App\Models\Product;

class LoginController extends Controller
{
    public function show()
    {
        return view('Auth.login');
    }

    public function authenticate(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ], [
            'email.required' => 'Email is required',
            'email.email' => 'Invalid email format',
            'password.required' => 'Password is required',
            'password.min' => 'Password must be at least 6 characters',
        ]);

        // Fetch user by email
        $user = User::where('email', $validated['email'])->first();

        // Check if user exists and password is correct
        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return back()->withErrors([
                'email' => 'Invalid email or password',
            ])->withInput($request->only('email'));
        }

        // Prevent inactive users from logging in
        if (isset($user->status) && $user->status !== 'active') {
            return back()->withErrors([
                'email' => 'Your account is inactive. Please contact the administrator.'
            ])->withInput($request->only('email'));
        }

        // Login the user
        Auth::login($user);
        $request->session()->regenerate();

        // Merge any session cart into persistent DB cart for this user
        $sessionCart = $request->session()->get('cart', []);
        if (!empty($sessionCart)) {
            foreach ($sessionCart as $productId => $item) {
                $product = Product::find($productId);
                if (!$product) continue;

                $qty = max(1, (int)($item['quantity'] ?? 1));
                $existing = CartItem::where('user_id', $user->id)->where('product_id', $productId)->first();
                if ($existing) {
                    $newQty = $existing->quantity + $qty;
                    $existing->quantity = min($newQty, $product->stock);
                    $existing->save();
                } else {
                    CartItem::create([
                        'user_id' => $user->id,
                        'product_id' => $productId,
                        'product_name' => $product->name,
                        'image' => $product->image,
                        'price' => $product->price,
                        'quantity' => min($qty, $product->stock),
                    ]);
                }
            }

            // remove session cart after merging
            $request->session()->forget('cart');
        }

        // Check if user is admin and redirect to dashboard
        if ($user->role === 'admin') {
            return redirect()->route('Admin.dashboard')->with('success', 'Logged in successfully!');
        }

        return redirect()->route('home')->with('success', 'Logged in successfully!');
    }

    public function logout(Request $request)
    {
        // Do not clear persisted cart on logout; keep DB cart for the user
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully!');
    }
}

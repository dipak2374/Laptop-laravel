<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminCouponController;
use App\Http\Controllers\AdminReviewController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\dashboardController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;



// Route::get('/', function () {
//     return view('welcome');
// });


//                                                         Normal User

Route::get('/', function () {
    return view('index');
})->name('index');

Route::get('/shope', function () {
    $search = request()->query('search', '');
    $brands = [];
    if (\Illuminate\Support\Facades\Schema::hasColumn('products', 'brand')) {
        $brands = \App\Models\Product::whereNotNull('brand')
            ->where('brand', '!='  , '')
            ->distinct()
            ->pluck('brand');
    }
    $products = [];
    return view('shope', compact('products', 'search', 'brands'));
})->name('shope');

Route::get('/cart', function () {
    return view('cart');
})->name('cart');

Route::get('/wishlist', function () {
    return view('wishlist');
})->name('wishlist');

Route::get('/order', function () {
    return view('order');
})->name('order');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contect', function () {
    return view('contect');
})->name('contect');

Route::get('/rating', [ReviewController::class, 'index'])->name('rating');
Route::get('/rating/{productId}', [ReviewController::class, 'index'])->name('rating.show');



Route::get('/', function () {
    $products = \App\Models\Product::where('status', 'active')
        ->where('stock', '>', 0) // Only show products with stock > 0
        ->orderBy('created_at', 'desc')
        ->take(3) // Show only 3 products on home page
        ->get();
    return view('home', compact('products'));
})->name('home');

Route::get('/shope', function () {
    $search = request()->query('search', '');
    $brands = [];
    if (\Illuminate\Support\Facades\Schema::hasColumn('products', 'brand')) {
        $brands = \App\Models\Product::whereNotNull('brand')
            ->where('brand', '!=', '')
            ->distinct()    
            ->pluck('brand');
    }
    $products = \App\Models\Product::where('status', 'active')
        ->when($search, function ($query) use ($search) {
            return $query->where('name', 'like', '%' . $search . '%')
                ->orWhere('description', 'like', '%' . $search . '%');
        })
        ->orderBy('created_at', 'desc')
        ->get();
    return view('shope', compact('products', 'search', 'brands'));
})->name('shope');



Route::get('/shop', [ShopController::class, 'index'])->middleware('auth')->name('shope.index');

Route::get('/contect', function () {
    return view('contect');
})->name('contect');

Route::post('/contect', [ContactController::class, 'store'])->name('contact.store');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/porfile', function () {
    return view('profile');
})->middleware('auth')->name('porfile');

// Correctly spelled profile route (GET) to avoid MethodNotAllowed for '/profile'
Route::get('/profile', function () {
    return view('profile');
})->middleware('auth')->name('profile');

Route::get('/cart', [CartController::class, 'view'])->middleware('auth')->name('cart');

// Cart Routes
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/view', [CartController::class, 'view'])->middleware('auth')->name('cart.view');
Route::post('/cart/remove/{productId}', [CartController::class, 'remove'])->middleware('auth')->name('cart.remove');
Route::post('/cart/update', [CartController::class, 'update'])->middleware('auth')->name('cart.update');
Route::post('/cart/clear', [CartController::class, 'clear'])->middleware('auth')->name('cart.clear');

Route::get('/wishlist', [wishlistController::class, 'view'])->middleware('auth')->name('wishlist');

// wishlist Routes
// Route::post('/wishlist/add', [WishlistController::class, 'add'])->middleware('auth')->name('wishlist.add');
// Route::get('/wishlist/view', [wishlistController::class, 'view'])->middleware('auth')->name('wishlist.view');
// Route::post('/wishlist/remove/{productId}', [WishlistController::class, 'remove'])->middleware('auth')->name('wishlist.remove');
// Route::post('/wishlist/update', [wishlistController::class, 'update'])->middleware('auth')->name('wishlist.update');
// Route::post('/wishlist/clear', [wishlistController::class, 'clear'])->middleware('auth')->name('wishlist.clear');

Route::get('/wishlist', [WishlistController::class, 'index'])->middleware('auth')->name('wishlist');
Route::post('/wishlist/add', [WishlistController::class, 'add'])->middleware('auth')->name('wishlist.add');
Route::post('/wishlist/remove/{productId}', [WishlistController::class, 'remove'])->middleware('auth')->name('wishlist.remove');
Route::post('/wishlist/clear', [WishlistController::class, 'clear'])->middleware('auth')->name('wishlist.clear');

Route::post('/wishlist/update', [WishlistController::class, 'update'])->middleware('auth')->name('wishlist.update');

// Route::get('/cart/add/{productId}', [CartController::class, 'add'])->name('cart.add');
Route::post('/wishlist/remove', [WishlistController::class, 'remove']);
// Coupon Routes
Route::post('/coupon/apply', [\App\Http\Controllers\CouponController::class, 'apply'])->middleware('auth')->name('coupon.apply');
Route::post('/coupon/remove', [\App\Http\Controllers\CouponController::class, 'remove'])->middleware('auth')->name('coupon.remove');

Route::get('/checkout', function () {
    // Build cart for view: use persisted cart for authenticated users, session for guests
    $cart = [];
    if (auth()->check()) {
        $items = \App\Models\CartItem::where('user_id', auth()->id())->get();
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

    return view('checkout', compact('cart'));
})->middleware('auth')->name('checkout');

// Handle checkout form submission
Route::post('/checkout', [OrderController::class, 'placeOrder'])->middleware('auth')->name('checkout.submit');

// Razorpay Payment Routes
Route::post('/payment/create', [OrderController::class, 'createPaymentOrder'])->middleware('auth')->name('payment.create');
Route::post('/payment/verify', [OrderController::class, 'verifyPayment'])->middleware('auth')->name('payment.verify');

Route::get('/viewproduct', function () {
    $productId = request()->query('id');
    if (!$productId) {
        return redirect()->route('shope');
    }
    $product = \App\Models\Product::findOrFail($productId);
    $reviews = \App\Models\Review::where('product_id', $productId)
                    ->with('user')
                    ->latest()
                    ->limit(5)
                    ->get();
    return view('viewproduct', compact('product', 'reviews'));
})->name('viewproduct');

Route::get('/editprofile', function () {
    return view('editprofile');
})->middleware('auth')->name('editprofile');

Route::get('/order', function () {
    $orders = \App\Models\Order::where('user_id', auth()->id())
        ->orderBy('created_at', 'desc')
        ->get();
    return view('order', compact('orders'));
})->middleware('auth')->name('order');


Route::get('/product/{id}/reviews', [ReviewController::class, 'index'])->name('reviews.index');
Route::post('/review/store', [ReviewController::class, 'store'])->name('review.store')->middleware('auth');


//                                                        login & register routes


Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Password Reset Routes
Route::get('/forgot-password', [PasswordResetController::class, 'showForgotPassword'])->name('forgot.password');
Route::post('/send-otp', [PasswordResetController::class, 'sendOTP'])->name('send.otp');
Route::get('/verify-otp', [PasswordResetController::class, 'showVerifyOTP'])->name('verify.otp');
Route::post('/verify-otp', [PasswordResetController::class, 'verifyOTP'])->name('verify.otp.submit');
Route::get('/reset-password', [PasswordResetController::class, 'showResetPassword'])->name('reset.password');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('reset.password.submit');



Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

Route::post('/profile', action: [ProfileController::class, 'updateProfile'])->middleware('auth')->name('profile.update');




//                             admin Dashboard

Route::get('/dashboard', function () {
    $users = \App\Models\User::all();
    $totalUsers = $users->count();
    $orders = \App\Models\Order::all();
    $totalOrders = $orders->count();
    $products = \App\Models\Product::all();
    $totalProducts = $products->count();
    return view('Admin.dashboard', compact('totalUsers', 'users', 'totalOrders', 'orders', 'totalProducts', 'products'));
})->middleware(['auth', \App\Http\Middleware\IsAdmin::class])->name('Admin.dashboard');

// Admin users resource routes
Route::middleware(['auth', \App\Http\Middleware\IsAdmin::class])->group(function () {
    Route::get('/user', [AdminUserController::class, 'index'])->name('Admin.user');
    Route::get('/user/create', [AdminUserController::class, 'create'])->name('Admin.user.create');
    Route::post('/user', [AdminUserController::class, 'store'])->name('Admin.user.store');
    Route::get('/user/{user}', [AdminUserController::class, 'show'])->name('Admin.user.show');
    Route::get('/user/{user}/edit', [AdminUserController::class, 'edit'])->name('Admin.user.edit');
    Route::put('/user/{user}', [AdminUserController::class, 'update'])->name('Admin.user.update');
    Route::delete('/user/{user}', [AdminUserController::class, 'destroy'])->name('Admin.user.destroy');

    // Product Routes
    Route::get('/adminproduct', [AdminProductController::class, 'index'])->name('Admin.adminproduct');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('Admin.product.create');
    Route::post('/products', [AdminProductController::class, 'store'])->name('Admin.product.store');
    Route::get('/products/{product}', [AdminProductController::class, 'show'])->name('Admin.product.show');
    Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])->name('Admin.product.edit');
    Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('Admin.product.update');
    Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('Admin.product.destroy');



    // Order Routes
    Route::get('/adminorder', [AdminOrderController::class, 'index'])->name('Admin.adminorder');
    Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('Admin.order.updateStatus');

    // Contact Routes
    Route::get('/admincontact', [ContactController::class, 'index'])->name('Admin.admincontact');

    // Coupon Routes
    Route::get('/admincoupon', [AdminCouponController::class, 'index'])->name('admin.coupons');
    Route::get('/coupons/create', [AdminCouponController::class, 'create'])->name('admin.coupons.create');
    Route::post('/coupons', [AdminCouponController::class, 'store'])->name('admin.coupons.store');
    Route::get('/coupons/{coupon}/edit', [AdminCouponController::class, 'edit'])->name('admin.coupons.edit');
    Route::put('/coupons/{coupon}', [AdminCouponController::class, 'update'])->name('admin.coupons.update');
    Route::delete('/coupons/{coupon}', [AdminCouponController::class, 'destroy'])->name('admin.coupons.destroy');

    // Review Routes
    Route::get('/admin/reviews', [AdminReviewController::class, 'index'])->name('admin.reviews');
    Route::delete('/admin/review/{id}', [AdminReviewController::class, 'destroy'])->name('admin.review.delete');
});

Route::get('/adminprofile', function () {
    return view('Admin.adminprofile');
})->middleware(['auth', \App\Http\Middleware\IsAdmin::class])->name('Admin.adminprofile');

Route::get('/admin-edit-profile', function () {
    return view('Admin.editadminprofile');
})->middleware(['auth', \App\Http\Middleware\IsAdmin::class])->name('admin.edit.profile');

Route::post('/admin-profile-update', [ProfileController::class, 'updateAdminProfile'])->middleware(['auth', \App\Http\Middleware\IsAdmin::class])->name('admin.profile.update');


// private policy
Route::get('/private', function () {
    return view('private');
})->name('private');

Route::get('/terms', function () {
    return view('terms');
})->name('terms');
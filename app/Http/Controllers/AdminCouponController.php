<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coupon;
use Carbon\Carbon;

class AdminCouponController extends Controller
{
    public function index(Request $request)
    {
        // Get per page value from request or use default (10 coupons per page)
        $perPage = $request->get('per_page', 10);

        // Ensure per_page is within valid range (1-100)
        $perPage = max(1, min(100, (int)$perPage));

        // Get coupons with pagination
        $coupons = Coupon::orderBy('created_at', 'desc')->paginate($perPage)->withQueryString();

        // Calculate statistics
        $totalCoupons = Coupon::count();
        $activeCoupons = Coupon::where('active', true)->count();
        $inactiveCoupons = Coupon::where('active', false)->count();
        $expiredCoupons = Coupon::where('expires_at', '<', Carbon::now())->count();

        return view('Admin.admincoupon', compact('coupons', 'totalCoupons', 'activeCoupons', 'inactiveCoupons', 'expiredCoupons'));
    }

    public function create()
    {
        return view('Admin.admincoupon-create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:coupons|max:10',
            'type' => 'required|in:percent,fixed',
            'value' => 'required|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:0',
            'expires_at' => 'nullable|date|after:today',
            'active' => 'boolean',
        ]);

        $validated['active'] = $request->has('active');
        $validated['used'] = 1;

        Coupon::create($validated);

        return redirect()->route('admin.coupons')->with('success', 'Coupon created successfully!');
    }

    public function edit($id)
    {
        $coupon = Coupon::findOrFail($id);
        return view('Admin.admincoupon-edit', compact('coupon'));
    }

    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);

        $validated = $request->validate([
            'code' => 'required|string|unique:coupons,code,' . $id . '|max:50',
            'type' => 'required|in:percent,fixed',
            'value' => 'required|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date',
            'active' => 'boolean',
        ]);

        $validated['active'] = $request->has('active');

        $coupon->update($validated);

        return redirect()->route('admin.coupons')->with('success', 'Coupon updated successfully!');
    }

    public function destroy($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->delete();

        return redirect()->route('admin.coupons')->with('success', 'Coupon deleted successfully!');
    }
}


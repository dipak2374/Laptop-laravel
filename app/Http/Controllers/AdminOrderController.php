<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        // Get per page value from request or use default (5 orders per page)
        $perPage = $request->get('per_page', 5);
        
        // Ensure per_page is within valid range (1-100)
        $perPage = max(1, min(100, (int)$perPage));
        
        // Get orders with pagination
        $orders = Order::orderBy('created_at', 'desc')->paginate($perPage)->withQueryString();
        
        // Calculate statistics
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();
        $completedOrders = Order::where('status', 'completed')->count();
        
        return view('Admin.Adminorder', compact('orders', 'totalOrders', 'completedOrders', 'pendingOrders', 'cancelledOrders'));
    
    }
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,cancelled,completed',
        ]);

        $order->update([
            'status' => $request->status,
        ]);

        // Refresh the order to get updated status
        $order->refresh();

        // Always return JSON response for AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Order status updated successfully',
                'status' => $order->status,
            ]);
        }

        return redirect()->route('Admin.adminorder')->with('success', 'Order status updated successfully');
    }
}


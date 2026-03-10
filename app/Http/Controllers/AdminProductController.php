<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        // Get per page value from request or use default (5 products per page)
        $perPage = $request->get('per_page', 5);
        
        // Ensure per_page is within valid range (1-100)
        $perPage = max(1, min(100, (int)$perPage));
        
        // Get products with pagination
        $products = Product::orderBy('id', 'desc')->paginate($perPage)->withQueryString();
        
        // Calculate statistics
        $totalProducts = Product::count();
        $activeProducts = Product::where('status', 'active')->count();
        $inactiveProducts = Product::where('status', 'inactive')->count();
        $outOfStock = Product::where('stock', '<=', 0)->count();
        
        return view('Admin.adminproduct', compact('products', 'totalProducts', 'activeProducts', 'inactiveProducts', 'outOfStock'));
    }

    public function create()
    {
        return view('Admin.create_product');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'nullable|in:active,inactive',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        // Default status
        if (empty($data['status'])) {
            $data['status'] = 'active';
        }

        Product::create($data);

        return redirect()->route('Admin.adminproduct')->with('success', 'Product created successfully');
    }

    public function show(Product $product)
    {
        return view('Admin.show_product', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('Admin.edit_product', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'nullable|in:active,inactive',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image replacement
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // Ensure status is set
        if (!array_key_exists('status', $data) || empty($data['status'])) {
            $data['status'] = $product->status ?? 'active';
        }

        $product->update($data);

        return redirect()->route('Admin.adminproduct')->with('success', 'Product updated successfully');
    }

    public function destroy(Product $product)
    {
        // Remove image file
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect()->route('Admin.adminproduct')->with('success', 'Product deleted successfully');
    }
}


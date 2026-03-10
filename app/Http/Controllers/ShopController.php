<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();
        $search = $request->query('search', '');

        // Search filter
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
        }

        // Brand filter
        $brands = Product::whereNotNull('brand')
            ->where('brand', '!=', '')
            ->distinct()
            ->pluck('brand');

        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
        }

        // Price filter
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $products = $query->get();
      return view('shope', compact('products', 'search', 'brands'));

    }
}

// namespace App\Http\Controllers;

// use App\Models\Product;
// use Illuminate\Http\Request;

// class ShopController extends Controller
// {
//     public function index(Request $request)
//     {
//         $query = Product::query();

//         // Brand filter
//         if ($request->filled('brand')) {
//             $query->where('brand', $request->brand);
//         }

//         // Price filter
//         if ($request->filled('min_price')) {
//             $query->where('price', '>=', $request->min_price);
//         }

//         if ($request->filled('max_price')) {
//             $query->where('price', '<=', $request->max_price);
//         }

//         $products = $query->get();

//         return view('shope.index', compact('products'));
//     }
// }

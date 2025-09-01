<?php

namespace App\Http\Controllers;

use App\Models\{Product, Category};
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function welcome()
    {
        $featured = Product::where('is_active', true)->latest()->take(8)->get();
        return view('shop.welcome', compact('featured'));
    }

    public function index(Request $request)
    {
        $query = Product::where('is_active', true)->with('category');
        if ($request->filled('categoria')) {
            $query->where('category_id', $request->categoria);
        }
        $products = $query->paginate(12);
        $categories = Category::orderBy('name')->get();
        return view('shop.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);
        return view('shop.product-show', compact('product'));
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $products = Product::query()
            ->where('is_active', true)
            ->when($q, fn($query) => $query->where('name', 'like', "%{$q}%"))
            ->latest()
            ->paginate(12);

        return view('shop.index', compact('products', 'q'));
    }

    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('shop.show', compact('product'));
    }
}

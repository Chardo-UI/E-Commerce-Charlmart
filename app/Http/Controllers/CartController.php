<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $productIds = array_keys($cart);

        $products = $productIds
            ? Product::whereIn('id', $productIds)->get()
            : collect();

        $items = $products->map(function ($p) use ($cart) {
            $qty = (int) ($cart[$p->id] ?? 0);
            $lineTotal = $qty * (int) $p->sell_price;

            return [
                'product' => $p,
                'qty' => $qty,
                'line_total' => $lineTotal,
            ];
        });

        $subtotal = $items->sum('line_total');

        return view('cart.index', compact('items', 'subtotal'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate([
            'qty' => ['nullable', 'integer', 'min:1'],
        ]);

        $qty = (int) ($request->input('qty', 1));

        $cart = $request->session()->get('cart', []);
        $current = (int) ($cart[$product->id] ?? 0);
        $newQty = $current + $qty;

        if ($newQty > (int) $product->stock) {
            return back()->with('error', 'Qty melebihi stok. Stok tersedia: '.$product->stock);
        }

        $cart[$product->id] = $newQty;
        $request->session()->put('cart', $cart);

        return back()->with('success', 'Produk ditambahkan ke cart.');
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'qty' => ['required', 'integer', 'min:0'],
        ]);

        $qty = (int) $request->qty;

        $cart = $request->session()->get('cart', []);

        if ($qty === 0) {
            unset($cart[$product->id]);
            $request->session()->put('cart', $cart);
            return back()->with('success', 'Item dihapus dari cart.');
        }

        if ($qty > (int) $product->stock) {
            return back()->with('error', 'Qty melebihi stok. Stok tersedia: '.$product->stock);
        }

        $cart[$product->id] = $qty;
        $request->session()->put('cart', $cart);

        return back()->with('success', 'Cart diperbarui.');
    }

    public function remove(Request $request, Product $product)
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$product->id]);
        $request->session()->put('cart', $cart);

        return back()->with('success', 'Item dihapus.');
    }

    public function clear(Request $request)
    {
        $request->session()->forget('cart');
        return back()->with('success', 'Cart dikosongkan.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();

        $cart = session('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Cart masih kosong.');
        }

        // Validasi qty basic sebelum transaksi
        foreach ($cart as $productId => $qty) {
            $qty = (int) $qty;
            if ($qty < 1) {
                return back()->with('error', 'Qty tidak valid.');
            }
            $cart[$productId] = $qty;
        }

        try {
            return DB::transaction(function () use ($cart, $user) {

                $productIds = array_keys($cart);

                // Lock row produk supaya stok aman
                $products = Product::whereIn('id', $productIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $subtotal = 0;
                $profit   = 0;

                foreach ($cart as $productId => $qty) {
                    $product = $products->get($productId);
                    if (!$product) {
                        throw new \Exception("Produk tidak ditemukan: {$productId}");
                    }

                    if ((int) $product->stock < $qty) {
                        throw new \Exception("Stok {$product->name} tidak cukup.");
                    }

                    $cost = (int) $product->buy_price;
                    $sell = (int) $product->sell_price;

                    if ($sell <= 0) {
                        throw new \Exception("Harga jual produk {$product->name} belum valid.");
                    }

                    $lineTotal  = $sell * $qty;


                    $lineProfit = $lineTotal - ($qty * $cost);

                    $subtotal += $lineTotal;
                    $profit   += $lineProfit;
                }

                $order = Order::create([
                    'user_id'  => $user->id,
                    'order_no' => 'ORD-' . now()->format('YmdHis') . '-' . random_int(100, 999),
                    'status'   => 'PENDING',
                    'subtotal' => $subtotal,
                    'profit'   => $profit,
                    'paid_at'  => null,
                ]);

                foreach ($cart as $productId => $qty) {
                    $product = $products->get($productId);

                    $cost = (int) $product->buy_price;
                    $sell = (int) $product->sell_price;

                    $lineTotal  = $sell * $qty;
                    $lineProfit = $lineTotal - ($qty * $cost);

                    OrderItem::create([
                        'order_id'    => $order->id,
                        'product_id'  => $product->id,
                        'qty'         => $qty,
                        'cost_price'  => $cost,
                        'sell_price'  => $sell,
                        'line_total'  => $lineTotal,
                        'line_profit' => $lineProfit,
                    ]);

                }

                session()->forget('cart');

                return redirect()->route('orders.show', $order)
                    ->with('success', 'Order berhasil dibuat.');
            });

        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function index()
    {
        $orders = \App\Models\Order::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(\App\Models\Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        $order->load('items.product');
        return view('orders.show', compact('order'));
    }
}

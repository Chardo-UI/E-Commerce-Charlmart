<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
  public function store(Request $request)
  {
    $cart = session('cart', []); 
    if (empty($cart)) return back()->with('error', 'Keranjang kosong.');

    try {
      return DB::transaction(function () use ($cart, $request) {


        $products = Product::whereIn('id', array_keys($cart))
          ->lockForUpdate()
          ->get()
          ->keyBy('id');


        foreach ($cart as $pid => $qty) {
          $p = $products[$pid] ?? null;
          if (!$p || !$p->is_active) {
            throw new \RuntimeException("Produk tidak valid.");
          }
          if ($qty > $p->stock) {

            $order = Order::create([
              'user_id' => $request->user()->id,
              'order_no' => 'NM-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
              'status' => 'CANCELLED',
              'subtotal' => 0,
              'profit' => 0,
            ]);

            OrderItem::create([
              'order_id' => $order->id,
              'product_id' => $p->id,
              'qty' => $qty,
              'cost_price' => $p->cost_price,
              'sell_price' => $p->sell_price,
              'line_total' => $qty * $p->sell_price,
              'line_profit' => $qty * max(0, ($p->sell_price - $p->cost_price)),
            ]);

            session()->forget('cart');
            return redirect()->route('orders.show', $order)
              ->with('error', "Pembelian melebihi stok untuk produk: {$p->name}. Order otomatis dibatalkan.");
          }
        }

        $order = Order::create([
          'user_id' => $request->user()->id,
          'order_no' => 'NM-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
          'status' => 'PENDING',
        ]);

        $subtotal = 0;
        $profit = 0;

        foreach ($cart as $pid => $qty) {
          $p = $products[$pid];
          $lineTotal = $qty * $p->sell_price;
          $lineProfit = $qty * max(0, ($p->sell_price - $p->cost_price));

          OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $p->id,
            'qty' => $qty,
            'cost_price' => $p->cost_price,
            'sell_price' => $p->sell_price,
            'line_total' => $lineTotal,
            'line_profit' => $lineProfit,
          ]);

          $p->decrement('stock', $qty);

          $subtotal += $lineTotal;
          $profit += $lineProfit;
        }

        $order->update([
          'subtotal' => $subtotal,
          'profit' => $profit,
        ]);

        $order->update([
          'status' => 'PAID',
          'paid_at' => now(),
        ]);

        session()->forget('cart');
        return redirect()->route('orders.show', $order)->with('success', 'Transaksi berhasil & pembayaran tercatat.');
      });

    } catch (\Throwable $e) {
      return back()->with('error', 'Gagal checkout: ' . $e->getMessage());
    }
  }
}

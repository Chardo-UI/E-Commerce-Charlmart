<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = strtoupper($request->query('status', 'PENDING')); // default pending
        $q = trim((string) $request->query('q'));

        $orders = Order::query()
            ->when($status, fn($query) => $query->where('status', $status))
            ->when($q !== '', function ($query) use ($q) {
                $query->where('order_no', 'like', "%{$q}%")
                      ->orWhere('id', $q);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'status', 'q'));
    }

    public function show(Order $order)
    {

        return view('admin.orders.show', compact('order'));
    }

    public function confirm(\App\Models\Order $order)
    {
        if (strtolower($order->status) !== 'pending') {
            return back()->with('error', 'Order sudah diproses sebelumnya.');
        }

        \DB::transaction(function () use ($order) {

            $order->load('items.product');

            foreach ($order->items as $item) {
                $product = $item->product;

                if (!$product) {
                    throw new \Exception("Produk tidak ditemukan.");
                }

                if ($product->stock < $item->qty) {
                    throw new \Exception("Stok {$product->name} tidak mencukupi.");
                }

                $product->decrement('stock', $item->qty);
            }

            $order->update([
                'status' => 'CONFIRMED',
            ]);
        });

        return back()->with('success', 'Order berhasil dikonfirmasi & stok diperbarui.');
    }


    public function cancel(Order $order)
    {
        if ($order->status === 'cancelled') {
            return back()->with('error', 'Order sudah dibatalkan.');
        }

        $order->update([
            'status' => 'cancelled',
        ]);

        return back()->with('success', 'Order berhasil dibatalkan.');
    }
}

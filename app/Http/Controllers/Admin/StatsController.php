<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\OrderItem;
use Carbon\Carbon;

class StatsController extends Controller
{
    public function index(Request $request)
    {
        $start = $request->query('start')
            ? Carbon::parse($request->query('start'))->startOfDay()
            : now()->subDays(30)->startOfDay();

        $end = $request->query('end')
            ? Carbon::parse($request->query('end'))->endOfDay()
            : now()->endOfDay();

        $categoryId = $request->query('category_id');

        $categories = Category::orderBy('name')->get(['id', 'name']);

        $base = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->whereBetween('orders.created_at', [$start, $end])
            ->where('orders.status', 'CONFIRMED');

        if (!empty($categoryId)) {
            $base->where('products.category_id', $categoryId);
        }

        $summary = (clone $base)->selectRaw('
                COALESCE(SUM(order_items.line_total),0)  as omzet,
                COALESCE(SUM(order_items.line_profit),0) as profit,
                COALESCE(SUM(order_items.qty),0)         as qty
            ')->first();

        $perDay = (clone $base)
            ->selectRaw("
                DATE(orders.created_at) as label,
                SUM(order_items.line_total) as omzet,
                SUM(order_items.line_profit) as profit,
                SUM(order_items.qty) as qty
            ")
            ->groupBy('label')
            ->orderBy('label')
            ->get();

        $perMonth = (clone $base)
            ->selectRaw("
                DATE_FORMAT(orders.created_at, '%Y-%m') as label,
                SUM(order_items.line_total) as omzet,
                SUM(order_items.line_profit) as profit,
                SUM(order_items.qty) as qty
            ")
            ->groupBy('label')
            ->orderBy('label')
            ->get();

        $perYear = (clone $base)
            ->selectRaw("
                YEAR(orders.created_at) as label,
                SUM(order_items.line_total) as omzet,
                SUM(order_items.line_profit) as profit,
                SUM(order_items.qty) as qty
            ")
            ->groupBy('label')
            ->orderBy('label')
            ->get();

        // Produk terlaris (top 10)
        $topProducts = (clone $base)
            ->selectRaw('products.id, products.name, SUM(order_items.qty) as qty, SUM(order_items.line_total) as omzet')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('qty')
            ->limit(10)
            ->get();

        return view('admin.stats.index', [
            'start' => $start->toDateString(),
            'end' => $end->toDateString(),
            'categoryId' => $categoryId,
            'categories' => $categories,

            'omzet' => (int) $summary->omzet,
            'profit' => (int) $summary->profit,
            'qty' => (int) $summary->qty,

            'perDay' => $perDay,
            'perMonth' => $perMonth,
            'perYear' => $perYear,
            'topProducts' => $topProducts,
        ]);
    }
}
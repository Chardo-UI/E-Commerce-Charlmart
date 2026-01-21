<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <a href="{{ route('orders.index') }}" class="text-blue-600 text-sm">&larr; Kembali</a>

        <div class="bg-white rounded-2xl shadow p-6 mt-4">
            <div class="flex justify-between">
                <div>
                    <h1 class="text-xl font-semibold">{{ $order->order_no }}</h1>
                    <div class="text-sm text-gray-500">{{ $order->created_at->format('d M Y H:i') }}</div>
                </div>
                <div class="text-right">
                    <div class="text-sm">Status: <span class="font-semibold">{{ $order->status }}</span></div>
                    <div class="font-bold text-lg">Rp {{ number_format($order->subtotal,0,',','.') }}</div>
                </div>
            </div>

            <div class="mt-5 border-t pt-4">
                <div class="font-semibold mb-2">Item</div>
                <div class="space-y-2">
                    @foreach($order->items as $it)
                        <div class="flex justify-between bg-gray-50 rounded-xl p-3">
                            <div>
                                <div class="font-semibold">{{ $it->product->name ?? 'Produk' }}</div>
                                <div class="text-sm text-gray-500">Qty: {{ $it->qty }}</div>
                            </div>
                            <div class="font-semibold">
                                Rp {{ number_format($it->line_total,0,',','.') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <h1 class="text-2xl font-semibold mb-4">Pesanan Saya</h1>

        <div class="bg-white rounded-2xl shadow divide-y">
            @forelse($orders as $o)
                <a class="block p-4 hover:bg-gray-50"
                   href="{{ route('orders.show', $o) }}">
                    <div class="flex justify-between">
                        <div>
                            <div class="font-semibold">{{ $o->order_no }}</div>
                            <div class="text-sm text-gray-500">{{ $o->created_at->format('d M Y H:i') }}</div>
                        </div>
                        <div class="text-right">
                            <div class="font-bold">Rp {{ number_format($o->subtotal,0,',','.') }}</div>
                            <div class="text-sm">{{ $o->status }}</div>
                        </div>
                    </div>
                </a>
            @empty
                <div class="p-4 text-gray-500">Belum ada pesanan.</div>
            @endforelse
        </div>

        <div class="mt-4">{{ $orders->links() }}</div>
    </div>
</x-app-layout>

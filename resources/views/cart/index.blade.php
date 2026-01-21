<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-semibold">Cart</h1>

            <form method="POST" action="{{ route('cart.clear') }}">
                @csrf
                @method('DELETE')
                <button class="px-4 py-2 rounded-xl border bg-white hover:bg-gray-50 text-sm">
                    Kosongkan
                </button>
            </form>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 rounded-xl bg-green-50 text-green-700 border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-3 rounded-xl bg-red-50 text-red-700 border border-red-200">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow divide-y">
            @forelse($items as $it)
                @php($p = $it['product'])
                <div class="p-4 flex items-center justify-between gap-4">
                    <div class="min-w-0">
                        <div class="font-semibold truncate">{{ $p->name }}</div>
                        <div class="text-sm text-gray-500">
                            Harga: Rp {{ number_format($p->sell_price,0,',','.') }} • Stok: {{ $p->stock }}
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <form method="POST" action="{{ route('cart.update', $p) }}" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="qty" min="0" value="{{ $it['qty'] }}"
                                   class="w-20 border rounded-xl px-3 py-2 text-sm">
                            <button class="px-3 py-2 rounded-xl bg-slate-900 text-white text-sm hover:bg-slate-800">
                                Update
                            </button>
                        </form>

                        <form method="POST" action="{{ route('cart.remove', $p) }}">
                            @csrf
                            @method('DELETE')
                            <button class="px-3 py-2 rounded-xl border bg-white hover:bg-gray-50 text-sm">
                                Hapus
                            </button>
                        </form>
                        <form method="POST" action="{{ route('orders.store') }}">
                            @csrf
                            <button class="px-4 py-2 rounded bg-gray-900 text-white">
                                Checkout
                            </button>
                        </form>
                    </div>

                    <div class="font-bold whitespace-nowrap">
                        Rp {{ number_format($it['line_total'],0,',','.') }}
                    </div>
                </div>
            @empty
                <div class="p-6 text-gray-500">Cart masih kosong.</div>
            @endforelse
        </div>

        <div class="mt-4 flex items-center justify-between">
            <div class="text-lg font-semibold">
                Subtotal: Rp {{ number_format($subtotal,0,',','.') }}
            </div>

            <a href="{{ route('shop.index') }}" class="px-4 py-2 rounded-xl border bg-white hover:bg-gray-50 text-sm">
                Lanjut Belanja
            </a>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <div class="max-w-6xl mx-auto p-6">
        <div class="flex items-center justify-between gap-3 mb-5">
            <h1 class="text-2xl font-semibold">CharlMart</h1>

            <form class="flex gap-2">
                <input name="q" value="{{ $q }}" placeholder="Cari produk..."
                       class="border rounded-xl px-3 py-2 w-64">
                <button class="bg-slate-900 text-white rounded-xl px-4">Cari</button>
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($products as $p)
                <a href="{{ route('shop.show', $p->slug) }}"
                   class="bg-white rounded-2xl shadow hover:shadow-lg transition p-4">
                    <div class="aspect-square rounded-xl bg-gray-100 overflow-hidden mb-3">
                        @if($p->image)
                            <img src="{{ asset('storage/'.$p->image) }}" class="w-full h-full object-cover" />
                        @endif
                    </div>
                    <div class="font-semibold line-clamp-1">{{ $p->name }}</div>
                    <div class="text-sm text-gray-500">Stok: {{ $p->stock }}</div>
                    <div class="mt-2 font-bold">Rp {{ number_format($p->sell_price,0,',','.') }}</div>
                </a>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $products->links() }}
        </div>
    </div>
</x-app-layout>

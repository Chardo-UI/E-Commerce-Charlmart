<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <a href="{{ route('shop.index') }}" class="text-sm text-blue-600">&larr; Kembali</a>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
            <div class="bg-white rounded-2xl shadow p-4">
                <div class="aspect-square rounded-xl bg-gray-100 overflow-hidden">
                    @if($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}" class="w-full h-full object-cover" />
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow p-6">
                <h1 class="text-2xl font-semibold">{{ $product->name }}</h1>
                <p class="text-gray-600 mt-2">{{ $product->description }}</p>

                <div class="mt-4 flex items-center justify-between">
                    <div>
                        <div class="text-sm text-gray-500">Harga</div>
                        <div class="text-2xl font-bold">Rp {{ number_format($product->sell_price,0,',','.') }}</div>
                    </div>
                    <div class="text-sm text-gray-500">Stok: {{ $product->stock }}</div>
                </div>

                @auth
                    <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-5 flex gap-2">
                        @csrf
                        <button class="bg-slate-900 text-white rounded-xl px-5 py-2">
                            + Keranjang
                        </button>
                        <a href="{{ route('cart.index') }}" class="border rounded-xl px-5 py-2">
                            Lihat Keranjang
                        </a>
                    </form>
                @else
                    <div class="mt-5 text-sm">
                        <a class="text-blue-600" href="{{ route('login') }}">Login</a> untuk beli.
                    </div>
                @endauth
            </div>
        </div>
    </div>
</x-app-layout>

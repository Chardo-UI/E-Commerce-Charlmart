@extends('layouts.admin')

@section('content')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-semibold">📦 Master Produk</h1>
    <a href="{{ route('admin.products.create') }}"
       class="px-4 py-2 rounded-lg bg-slate-900 text-white hover:bg-slate-800">
        + Tambah Produk
    </a>
</div>

<div class="bg-white rounded-xl border overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50">
            <tr class="text-left">
                <th class="p-3">Nama</th>
                <th class="p-3">Kategori</th>
                <th class="p-3">Stok</th>
                <th class="p-3">Harga Beli</th>
                <th class="p-3">Harga Jual</th>
                <th class="p-3 w-40">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $p)
                <tr class="border-t">
                    <td class="p-3 font-medium">{{ $p->name }}</td>
                    <td class="p-3">{{ $p->category?->name ?? '-' }}</td>
                    <td class="p-3">{{ $p->stock }}</td>
                    <td class="p-3">Rp {{ number_format($p->buy_price ?? 0,0,',','.') }}</td>
                    <td class="p-3">Rp {{ number_format($p->sell_price ?? 0,0,',','.') }}</td>
                    <td class="p-3">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.products.edit', $p) }}"
                               class="px-3 py-2 rounded-lg border bg-white hover:bg-gray-50">
                                Edit
                            </a>

                            <form method="POST" action="{{ route('admin.products.destroy', $p) }}"
                                  onsubmit="return confirm('Hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="px-3 py-2 rounded-lg border bg-white hover:bg-gray-50">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr class="border-t">
                    <td class="p-6 text-gray-500" colspan="6">Belum ada produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $products->links() }}
</div>
@endsection

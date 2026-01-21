@extends('layouts.admin')

@section('content')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-semibold">✏️ Edit Produk</h1>
    <a href="{{ route('admin.products.index') }}"
       class="px-4 py-2 rounded-lg border bg-white hover:bg-gray-50">
        ← Kembali
    </a>
</div>

@if ($errors->any())
    <div class="mb-4 p-3 rounded-lg bg-red-50 text-red-700 border border-red-200">
        <div class="font-semibold mb-1">Terjadi kesalahan:</div>
        <ul class="list-disc ms-5">
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data"
      class="bg-white rounded-xl border p-5 space-y-4">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="text-sm font-medium">Nama Produk</label>
            <input name="name" value="{{ old('name', $product->name) }}"
                   class="mt-1 w-full border rounded-xl px-3 py-2" required>
        </div>

        <div>
            <label class="text-sm font-medium">Kategori</label>
            <select name="category_id" class="mt-1 w-full border rounded-xl px-3 py-2" required>
                <option value="">-- Pilih kategori --</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}"
                        @selected(old('category_id', $product->category_id) == $c->id)>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="text-sm font-medium">Slug (opsional)</label>
            <input name="slug" value="{{ old('slug', $product->slug) }}"
                   class="mt-1 w-full border rounded-xl px-3 py-2">
        </div>

        <div>
            <label class="text-sm font-medium">Gambar (opsional)</label>
            <input type="file" name="image" class="mt-1 w-full border rounded-xl px-3 py-2">
            @if($product->image)
                <div class="mt-2">
                    <img src="{{ asset('storage/'.$product->image) }}"
                         class="h-20 w-20 rounded-lg object-cover border" alt="product image">
                </div>
            @endif
        </div>

        <div>
            <label class="text-sm font-medium">Harga Beli</label>
            <input type="number" name="buy_price" value="{{ old('buy_price', $product->buy_price) }}"
                   class="mt-1 w-full border rounded-xl px-3 py-2" min="0" required>
        </div>

        <div>
            <label class="text-sm font-medium">Harga Jual</label>
            <input type="number" name="sell_price" value="{{ old('sell_price', $product->sell_price) }}"
                   class="mt-1 w-full border rounded-xl px-3 py-2" min="0" required>
        </div>

        <div>
            <label class="text-sm font-medium">Stok</label>
            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
                   class="mt-1 w-full border rounded-xl px-3 py-2" min="0" required>
        </div>

        <div>
            <label class="text-sm font-medium">Status</label>
            <select name="is_active" class="mt-1 w-full border rounded-xl px-3 py-2">
                <option value="1" @selected(old('is_active', $product->is_active) == 1)>Aktif</option>
                <option value="0" @selected(old('is_active', $product->is_active) == 0)>Nonaktif</option>
            </select>
        </div>
    </div>

    <div>
        <label class="text-sm font-medium">Deskripsi (opsional)</label>
        <textarea name="description" rows="4"
                  class="mt-1 w-full border rounded-xl px-3 py-2">{{ old('description', $product->description) }}</textarea>
    </div>

    <div class="flex items-center justify-end gap-2">
        <a href="{{ route('admin.products.index') }}"
           class="px-4 py-2 rounded-xl border bg-white hover:bg-gray-50">
            Batal
        </a>
        <button class="px-4 py-2 rounded-xl bg-slate-900 text-white hover:bg-slate-800">
            Update Produk
        </button>
    </div>
</form>
@endsection

@extends('layouts.admin')

@section('content')
<div class="flex items-center justify-between mb-4">
    <div>
        <h2 class="text-xl font-semibold">Master Kategori</h2>
        <p class="text-sm text-gray-500">Kelola kategori produk</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="px-4 py-2 rounded bg-gray-900 text-white">
        + Tambah Kategori
    </a>
</div>

@if (session('success'))
    <div class="mb-4 p-3 rounded bg-green-50 text-green-700">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="mb-4 p-3 rounded bg-red-50 text-red-700">{{ session('error') }}</div>
@endif

<form method="GET" class="mb-4 flex gap-2">
    <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Cari kategori..."
        class="w-full max-w-md border rounded px-3 py-2">
    <button class="border rounded px-4 py-2">Search</button>
    @if(!empty($q))
        <a href="{{ route('admin.categories.index') }}" class="border rounded px-4 py-2">Reset</a>
    @endif
</form>

<div class="bg-white rounded border overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="text-left p-3">Nama</th>
                <th class="text-left p-3">Slug</th>
                <th class="text-right p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($categories as $category)
            <tr class="border-t">
                <td class="p-3">{{ $category->name }}</td>
                <td class="p-3 text-gray-500">{{ $category->slug }}</td>
                <td class="p-3">
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('admin.categories.edit', $category) }}"
                           class="px-3 py-1 border rounded">Edit</a>

                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                              onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="px-3 py-1 border rounded">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="p-6 text-center text-gray-500">Data kategori belum ada.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $categories->links() }}
</div>
@endsection

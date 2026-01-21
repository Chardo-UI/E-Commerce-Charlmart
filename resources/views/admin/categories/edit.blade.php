@extends('layouts.admin')

@section('content')
<h2 class="text-xl font-semibold mb-4">Edit Kategori</h2>

<form method="POST" action="{{ route('admin.categories.update', $category) }}" class="max-w-lg">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="block mb-1">Nama</label>
        <input name="name" value="{{ old('name', $category->name) }}" class="w-full border rounded px-3 py-2" required>
        @error('name') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
    </div>

    <div class="flex gap-2">
        <button class="px-4 py-2 rounded bg-gray-900 text-white">Update</button>
        <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 border rounded">Batal</a>
    </div>
</form>
@endsection

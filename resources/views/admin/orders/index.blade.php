@extends('layouts.admin')

@section('content')
<div class="flex items-center justify-between mb-4">
    <div>
        <h2 class="text-xl font-semibold">Orders</h2>
        <p class="text-sm text-gray-500">Kelola order user (pending/confirmed/cancelled)</p>
    </div>
</div>

@if (session('success'))
    <div class="mb-4 p-3 rounded bg-green-50 text-green-700">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="mb-4 p-3 rounded bg-red-50 text-red-700">{{ session('error') }}</div>
@endif

<div class="flex flex-wrap gap-2 mb-4">
    <a class="border rounded px-3 py-2 {{ $status==='pending' ? 'bg-gray-100' : '' }}"
       href="{{ route('admin.orders.index', ['status'=>'pending']) }}">Pending</a>
    <a class="border rounded px-3 py-2 {{ $status==='confirmed' ? 'bg-gray-100' : '' }}"
       href="{{ route('admin.orders.index', ['status'=>'confirmed']) }}">Confirmed</a>
    <a class="border rounded px-3 py-2 {{ $status==='cancelled' ? 'bg-gray-100' : '' }}"
       href="{{ route('admin.orders.index', ['status'=>'cancelled']) }}">Cancelled</a>
</div>

<form method="GET" class="mb-4 flex gap-2">
    <input type="hidden" name="status" value="{{ $status }}">
    <input class="w-full max-w-md border rounded px-3 py-2" name="q" value="{{ $q }}" placeholder="Cari order_no / id...">
    <button class="border rounded px-4 py-2">Search</button>
    @if(!empty($q))
        <a class="border rounded px-4 py-2" href="{{ route('admin.orders.index', ['status'=>$status]) }}">Reset</a>
    @endif
</form>

<div class="bg-white rounded border overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="text-left p-3">Order</th>
                <th class="text-left p-3">User</th>
                <th class="text-left p-3">Status</th>
                <th class="text-right p-3">Subtotal</th>
                <th class="text-right p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($orders as $order)
            <tr class="border-t">
                <td class="p-3">
                    <div class="font-semibold">{{ $order->order_no ?? ('#'.$order->id) }}</div>
                    <div class="text-xs text-gray-500">{{ $order->created_at }}</div>
                </td>
                <td class="p-3">{{ $order->user_id }}</td>
                <td class="p-3">{{ $order->status }}</td>
                <td class="p-3 text-right">{{ $order->subtotal }}</td>
                <td class="p-3 text-right">
                    <a class="px-3 py-1 border rounded" href="{{ route('admin.orders.show', $order) }}">Detail</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="p-6 text-center text-gray-500">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $orders->links() }}
</div>
@endsection

@extends('layouts.admin')

@section('content')
<h2 class="text-xl font-semibold mb-2">Detail Order</h2>

@if (session('success'))
    <div class="mb-4 p-3 rounded bg-green-50 text-green-700">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="mb-4 p-3 rounded bg-red-50 text-red-700">{{ session('error') }}</div>
@endif

<div class="bg-white border rounded p-4 mb-4">
    <div><b>Order:</b> {{ $order->order_no ?? ('#'.$order->id) }}</div>
    <div><b>Status:</b> {{ $order->status }}</div>
    <div><b>Subtotal:</b> {{ $order->subtotal }}</div>
    <div><b>Profit:</b> {{ $order->profit }}</div>
</div>

<div class="flex gap-2">
    @if(strtolower($order->status) === 'pending')
        <form method="POST" action="{{ route('admin.orders.confirm', $order) }}">
            @csrf
            @method('PATCH')
            <button class="px-4 py-2 rounded bg-gray-900 text-white"
                    onclick="return confirm('Konfirmasi order ini?')">
                Konfirmasi
            </button>
        </form>

        <form method="POST" action="{{ route('admin.orders.cancel', $order) }}">
            @csrf
            @method('PATCH')
            <button class="px-4 py-2 rounded border"
                    onclick="return confirm('Batalkan order ini?')">
                Cancel
            </button>
        </form>
    @endif

    <a class="px-4 py-2 rounded border" href="{{ route('admin.orders.index') }}">Kembali</a>
</div>
@endsection

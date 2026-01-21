@extends('layouts.admin')

@section('content')

<h1 class="text-xl font-semibold mb-4">📊 Statistik Penjualan</h1>

<!-- FILTER -->
<form class="flex gap-2 mb-4" method="GET">
    <input type="date" name="start" value="{{ $start }}" class="border rounded p-2">
    <input type="date" name="end" value="{{ $end }}" class="border rounded p-2">

    <!-- FILTER KATEGORI -->
    <select name="category_id" class="border rounded p-2">
        <option value="">-- Semua Kategori --</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}"
                {{ (string)$categoryId === (string)$cat->id ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>

    <button class="bg-blue-600 text-white px-4 rounded">
        Filter
    </button>
</form>


<!-- SUMMARY -->
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded shadow p-4">
        <div class="text-sm text-gray-500">Omzet</div>
        <div class="text-xl font-bold">
            Rp {{ number_format($omzet, 0, ',', '.') }}
        </div>
    </div>
    <div class="bg-white rounded shadow p-4">
        <div class="text-sm text-gray-500">Profit</div>
        <div class="text-xl font-bold">
            Rp {{ number_format($profit, 0, ',', '.') }}
        </div>
    </div>
    <div class="bg-white rounded shadow p-4">
        <div class="text-sm text-gray-500">Qty</div>
        <div class="text-xl font-bold">
            {{ number_format($qty, 0, ',', '.') }}
        </div>
    </div>
</div>

<!-- CHART -->
<div class="grid grid-cols-2 gap-4">
    <div class="bg-white p-4 rounded shadow">
        <h2 class="font-semibold mb-2">Omzet Harian</h2>
        <canvas id="lineChart"></canvas>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <h2 class="font-semibold mb-2">Produk Terlaris</h2>

        <div class="relative" style="height:260px;">
            <div class="flex justify-center h-full">
                <canvas id="pieChart" style="transform: scale(0.6); transform-origin: top;"></canvas>
            </div>
        </div>
    </div>

</div>

<h3 class="text-lg font-semibold mt-6 mb-2">Penjualan per Hari</h3>
<div class="bg-white rounded border overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
        <tr>
            <th class="text-left p-3">Tanggal</th>
            <th class="text-right p-3">Qty</th>
            <th class="text-right p-3">Omzet</th>
            <th class="text-right p-3">Profit</th>
        </tr>
        </thead>
        <tbody>
        @forelse($perDay as $row)
            <tr class="border-t">
                <td class="p-3">{{ $row->label }}</td>
                <td class="p-3 text-right">{{ $row->qty }}</td>
                <td class="p-3 text-right">Rp {{ number_format($row->omzet, 0, ',', '.') }}</td>
                <td class="p-3 text-right">Rp {{ number_format($row->profit, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="p-6 text-center text-gray-500">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<h3 class="text-lg font-semibold mt-6 mb-2">Penjualan per Bulan</h3>
<div class="bg-white rounded border overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
        <tr>
            <th class="text-left p-3">Bulan</th>
            <th class="text-right p-3">Qty</th>
            <th class="text-right p-3">Omzet</th>
            <th class="text-right p-3">Profit</th>
        </tr>
        </thead>
        <tbody>
        @forelse($perMonth as $row)
            <tr class="border-t">
                <td class="p-3">{{ $row->label }}</td>
                <td class="p-3 text-right">{{ $row->qty }}</td>
                <td class="p-3 text-right">Rp {{ number_format($row->omzet, 0, ',', '.') }}</td>
                <td class="p-3 text-right">Rp {{ number_format($row->profit, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="p-6 text-center text-gray-500">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<h3 class="text-lg font-semibold mt-6 mb-2">Penjualan per Tahun</h3>
<div class="bg-white rounded border overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
        <tr>
            <th class="text-left p-3">Tahun</th>
            <th class="text-right p-3">Qty</th>
            <th class="text-right p-3">Omzet</th>
            <th class="text-right p-3">Profit</th>
        </tr>
        </thead>
        <tbody>
        @forelse($perYear as $row)
            <tr class="border-t">
                <td class="p-3">{{ $row->label }}</td>
                <td class="p-3 text-right">{{ $row->qty }}</td>
                <td class="p-3 text-right">Rp {{ number_format($row->omzet, 0, ',', '.') }}</td>
                <td class="p-3 text-right">Rp {{ number_format($row->profit, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="p-6 text-center text-gray-500">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<h3 class="text-lg font-semibold mt-6 mb-2">Produk Terlaris</h3>
<div class="bg-white rounded border overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
        <tr>
            <th class="text-left p-3">Produk</th>
            <th class="text-right p-3">Qty</th>
            <th class="text-right p-3">Omzet</th>
        </tr>
        </thead>
        <tbody>
        @forelse($topProducts as $p)
            <tr class="border-t">
                <td class="p-3">{{ $p->name }}</td>
                <td class="p-3 text-right">{{ $p->qty }}</td>
                <td class="p-3 text-right">Rp {{ number_format($p->omzet, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="3" class="p-6 text-center text-gray-500">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<script>
  window.__stats_labels = @json($perDay->pluck('label'));
  window.__stats_omzet  = @json($perDay->pluck('omzet'));
  window.__stats_profit = @json($perDay->pluck('profit'));

  window.__stats_pie_labels = @json($topProducts->pluck('name'));
  window.__stats_pie_data   = @json($topProducts->pluck('qty'));
</script>

@vite(['resources/js/admin-stats.js'])


@endsection

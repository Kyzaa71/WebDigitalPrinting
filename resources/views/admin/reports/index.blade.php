@extends('layouts.admin')
@section('title', 'Laporan')
@section('page-title', 'Laporan')
@section('page-subtitle', 'Statistik penjualan dan ekspor data')

@section('content')

{{-- Filter Periode --}}
<form method="GET" action="{{ route('admin.reports.index') }}"
      class="bg-white border border-gray-200 p-4 mb-5 flex flex-wrap gap-3 items-end rounded">
    <div>
        <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Dari Tanggal</label>
        <input type="date" name="from" value="{{ $from }}"
               class="border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:border-gray-900 rounded">
    </div>
    <div>
        <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Sampai Tanggal</label>
        <input type="date" name="to" value="{{ $to }}"
               class="border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:border-gray-900 rounded">
    </div>
    <div class="flex gap-2">
        <button type="submit"
                class="bg-gray-900 text-white px-4 py-2 text-sm font-medium hover:bg-gray-700 transition-colors rounded">
            Tampilkan
        </button>
        <a href="{{ route('admin.reports.export', ['from' => $from, 'to' => $to]) }}"
           class="border border-gray-200 text-gray-600 px-4 py-2 text-sm hover:bg-gray-50 transition-colors rounded">
            Export PDF
        </a>
    </div>
    <div class="text-xs text-gray-400 self-center">
        Periode: {{ \Carbon\Carbon::parse($from)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($to)->format('d M Y') }}
    </div>
</form>

{{-- Flash error (misal DomPDF belum install) --}}
@if(session('error'))
    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded flex items-center gap-2">
        <span>&#10005;</span> {{ session('error') }}
    </div>
@endif

{{-- Stat Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">

    <div class="bg-white border border-gray-200 p-4 rounded border-l-4 border-l-gray-900">
        <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">Total Pesanan</div>
        <div class="text-2xl font-bold text-gray-900">{{ $report['total_orders'] }}</div>
        <div class="text-xs text-gray-400 mt-0.5">Periode ini</div>
    </div>

    <div class="bg-white border border-gray-200 p-4 rounded border-l-4 border-l-green-500">
        <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">Pesanan Selesai</div>
        <div class="text-2xl font-bold text-green-600">{{ $report['completed_orders'] }}</div>
        <div class="text-xs text-gray-400 mt-0.5">
            @if($report['total_orders'] > 0)
                {{ round($report['completed_orders'] / $report['total_orders'] * 100) }}% dari total
            @else
                0% dari total
            @endif
        </div>
    </div>

    <div class="bg-white border border-gray-200 p-4 rounded border-l-4 border-l-orange-500">
        <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">Total Pendapatan</div>
        <div class="text-xl font-bold text-orange-500">Rp {{ number_format($report['total_revenue'], 0, ',', '.') }}</div>
        <div class="text-xs text-gray-400 mt-0.5">Pembayaran terverifikasi</div>
    </div>

    <div class="bg-white border border-gray-200 p-4 rounded border-l-4 border-l-blue-500">
        <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">Rata-rata per Pesanan</div>
        <div class="text-xl font-bold text-blue-600">Rp {{ number_format($report['avg_order_value'], 0, ',', '.') }}</div>
        <div class="text-xs text-gray-400 mt-0.5">Rata-rata nilai order</div>
    </div>

</div>

{{-- Charts Row --}}
<div class="grid lg:grid-cols-2 gap-4 mb-5">

    {{-- Pesanan per Status --}}
    <div class="bg-white border border-gray-200 p-5 rounded">
        <h2 class="font-bold text-sm text-gray-900 mb-4 pb-3 border-b border-gray-100">Pesanan per Status</h2>
        @if($report['orders_by_status']->isEmpty())
            <p class="text-sm text-gray-400 text-center py-4">Tidak ada data pada periode ini.</p>
        @else
        <div class="space-y-3">
            @foreach($report['orders_by_status'] as $row)
            @php
                $pct = $report['total_orders'] > 0 ? round($row->count / $report['total_orders'] * 100) : 0;
                $color = match($row->status) {
                    'pending'    => 'bg-yellow-400',
                    'confirmed'  => 'bg-blue-400',
                    'processing' => 'bg-indigo-400',
                    'printed'    => 'bg-purple-400',
                    'shipped'    => 'bg-cyan-400',
                    'completed'  => 'bg-green-500',
                    'cancelled'  => 'bg-red-400',
                    default      => 'bg-gray-400',
                };
                $label = match($row->status) {
                    'pending'    => 'Menunggu Bayar',
                    'confirmed'  => 'Dikonfirmasi',
                    'processing' => 'Diproses',
                    'printed'    => 'Selesai Cetak',
                    'shipped'    => 'Dikirim',
                    'completed'  => 'Selesai',
                    'cancelled'  => 'Dibatalkan',
                    default      => ucfirst($row->status),
                };
            @endphp
            <div class="flex items-center gap-3">
                <div class="text-xs text-gray-600 w-32 shrink-0">{{ $label }}</div>
                <div class="flex-1 bg-gray-100 h-2.5 rounded-full overflow-hidden">
                    <div class="{{ $color }} h-2.5 rounded-full transition-all" style="width: {{ $pct }}%"></div>
                </div>
                <div class="text-xs font-bold text-gray-900 w-8 text-right shrink-0">{{ $row->count }}</div>
                <div class="text-xs text-gray-400 w-8 shrink-0">{{ $pct }}%</div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Produk Terlaris --}}
    <div class="bg-white border border-gray-200 p-5 rounded">
        <h2 class="font-bold text-sm text-gray-900 mb-4 pb-3 border-b border-gray-100">Produk Terlaris</h2>
        @if($report['top_products']->isEmpty())
            <p class="text-sm text-gray-400 text-center py-4">Tidak ada data pada periode ini.</p>
        @else
        <div class="space-y-3">
            @foreach($report['top_products'] as $idx => $item)
            <div class="flex items-center gap-3">
                <span class="text-lg font-bold text-gray-200 w-6 shrink-0 text-center">{{ $idx + 1 }}</span>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-medium text-gray-900 truncate">{{ $item->product_name }}</div>
                    <div class="text-xs text-gray-400">{{ number_format($item->total_qty) }} item terjual</div>
                </div>
                <div class="text-sm font-bold text-gray-900 shrink-0 text-right">
                    Rp {{ number_format($item->total_revenue, 0, ',', '.') }}
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

</div>

{{-- Bar Chart Pesanan Harian --}}
<div class="bg-white border border-gray-200 p-5 rounded mb-5">
    <h2 class="font-bold text-sm text-gray-900 mb-4 pb-3 border-b border-gray-100">Grafik Pesanan Harian</h2>
    @if($report['daily_orders']->isEmpty())
        <p class="text-sm text-gray-400 text-center py-8">Tidak ada data pada periode ini.</p>
    @else
    @php $maxCount = $report['daily_orders']->max('count') ?: 1; @endphp
    <div class="flex items-end gap-1 h-36 overflow-x-auto pb-2">
        @foreach($report['daily_orders'] as $day)
        @php $barHeight = max(6, round($day->count / $maxCount * 120)); @endphp
        <div class="flex flex-col items-center gap-1 min-w-[32px] flex-1"
             title="{{ $day->date }}: {{ $day->count }} pesanan">
            <div class="text-xs text-gray-400 font-medium">{{ $day->count > 0 ? $day->count : '' }}</div>
            <div class="w-full bg-gray-900 rounded-sm hover:bg-orange-500 transition-colors cursor-default"
                 style="height: {{ $barHeight }}px"></div>
            <div class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($day->date)->format('d') }}</div>
        </div>
        @endforeach
    </div>
    @endif
</div>

{{-- Tabel Daftar Pesanan --}}
<div class="bg-white border border-gray-200 rounded">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <h2 class="font-bold text-sm text-gray-900">Daftar Pesanan Periode Ini</h2>
        <span class="text-xs text-gray-400">{{ $report['total_orders'] }} pesanan</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100 bg-gray-50">
                    <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wide px-4 py-3">No. Pesanan</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wide px-4 py-3">Customer</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wide px-4 py-3">Status</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wide px-4 py-3">Pembayaran</th>
                    <th class="text-right text-xs font-medium text-gray-500 uppercase tracking-wide px-4 py-3">Total</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wide px-4 py-3">Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($report['orders_list'] as $order)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.orders.show', $order) }}"
                           class="font-mono text-xs font-medium text-orange-500 hover:underline">
                            {{ $order->order_number }}
                        </a>
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-medium text-gray-900">{{ $order->customer_name }}</div>
                        <div class="text-xs text-gray-400">{{ $order->customer_phone }}</div>
                    </td>
                    <td class="px-4 py-3">
                        @php
                            $sc = match($order->status) {
                                'pending'    => 'bg-yellow-100 text-yellow-700',
                                'confirmed'  => 'bg-blue-100 text-blue-700',
                                'processing' => 'bg-indigo-100 text-indigo-700',
                                'printed'    => 'bg-purple-100 text-purple-700',
                                'shipped'    => 'bg-cyan-100 text-cyan-700',
                                'completed'  => 'bg-green-100 text-green-700',
                                'cancelled'  => 'bg-red-100 text-red-700',
                                default      => 'bg-gray-100 text-gray-700',
                            };
                            $sl = match($order->status) {
                                'pending'    => 'Menunggu Bayar',
                                'confirmed'  => 'Dikonfirmasi',
                                'processing' => 'Diproses',
                                'printed'    => 'Selesai Cetak',
                                'shipped'    => 'Dikirim',
                                'completed'  => 'Selesai',
                                'cancelled'  => 'Dibatalkan',
                                default      => ucfirst($order->status),
                            };
                        @endphp
                        <span class="text-xs px-2 py-0.5 font-medium rounded {{ $sc }}">{{ $sl }}</span>
                    </td>
                    <td class="px-4 py-3">
                        @if($order->payment)
                        @php
                            $pc = match($order->payment->status) {
                                'verified' => 'text-green-600',
                                'pending'  => 'text-yellow-600',
                                'failed'   => 'text-red-600',
                                default    => 'text-gray-500',
                            };
                            $pl = match($order->payment->status) {
                                'unpaid'   => 'Belum Bayar',
                                'pending'  => 'Menunggu Verif.',
                                'verified' => 'Lunas',
                                'failed'   => 'Ditolak',
                                default    => ucfirst($order->payment->status),
                            };
                        @endphp
                        <span class="text-xs font-medium {{ $pc }}">{{ $pl }}</span>
                        @else
                        <span class="text-xs text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right font-medium text-gray-900">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-400">
                        {{ $order->created_at->format('d M Y') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-10 text-center text-gray-400 text-sm">
                        Tidak ada pesanan pada periode ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
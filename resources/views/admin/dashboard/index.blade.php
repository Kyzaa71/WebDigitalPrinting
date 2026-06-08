@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan aktivitas hari ini')

@section('content')

{{-- ── Stat Cards ────────────────────────────────────────────── --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @foreach([
        ['label' => 'Total Pesanan',     'value' => $stats['total_orders'],    'sub' => 'Semua waktu',          'color' => 'border-l-ink-900',  'icon' => '◈'],
        ['label' => 'Menunggu Bayar',    'value' => $stats['pending_orders'],  'sub' => 'Perlu tindakan',       'color' => 'border-l-yellow-400','icon' => '○'],
        ['label' => 'Sedang Diproses',   'value' => $stats['active_orders'],   'sub' => 'Sedang dikerjakan',    'color' => 'border-l-blue-400',  'icon' => '◎'],
        ['label' => 'Pendapatan Bulan',  'value' => 'Rp '.number_format($stats['monthly_revenue'],0,',','.'), 'sub' => now()->format('F Y'), 'color' => 'border-l-press', 'icon' => '◉'],
    ] as $card)
    <div class="bg-white border border-ink-100 border-l-4 {{ $card['color'] }} p-4 fade-up">
        <div class="flex items-start justify-between">
            <div>
                <div class="text-xs text-ink-400 uppercase tracking-wide mb-1">{{ $card['label'] }}</div>
                <div class="font-display font-700 text-xl text-ink-900">{{ $card['value'] }}</div>
                <div class="text-xs text-ink-400 mt-0.5">{{ $card['sub'] }}</div>
            </div>
            <span class="text-2xl text-ink-200">{{ $card['icon'] }}</span>
        </div>
    </div>
    @endforeach
</div>

<div class="grid lg:grid-cols-3 gap-4">

    {{-- ── Recent Orders ─────────────────────────────────────── --}}
    <div class="lg:col-span-2 bg-white border border-ink-100 fade-up fade-up-1">
        <div class="flex items-center justify-between px-5 py-4 border-b border-ink-100">
            <h2 class="font-display font-600 text-ink-900 text-sm">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-ink-400 hover:text-press underline underline-offset-2">Lihat semua →</a>
        </div>
        <div class="divide-y divide-ink-50">
            @forelse($recentOrders as $order)
            <div class="px-5 py-3 flex items-center gap-3 hover:bg-ink-50 transition-colors">
                <div class="w-8 h-8 bg-ink-100 flex items-center justify-center text-xs font-display font-700 text-ink-600 shrink-0">
                    {{ strtoupper(substr($order->customer_name, 0, 2)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-medium text-ink-900 truncate">{{ $order->customer_name }}</div>
                    <div class="text-xs text-ink-400">{{ $order->order_number }} · {{ $order->created_at->diffForHumans() }}</div>
                </div>
                <div class="text-right shrink-0">
                    <div class="text-xs font-medium text-ink-900">Rp {{ number_format($order->total_price,0,',','.') }}</div>
                    <x-status-badge :status="$order->status" />
                </div>
                <a href="{{ route('admin.orders.show', $order) }}" class="text-ink-300 hover:text-ink-900 ml-1 text-sm">→</a>
            </div>
            @empty
            <div class="px-5 py-8 text-center text-ink-400 text-sm">Belum ada pesanan.</div>
            @endforelse
        </div>
    </div>

    {{-- ── Sidebar Cards ─────────────────────────────────────── --}}
    <div class="space-y-4">

        {{-- Pending Payments --}}
        <div class="bg-white border border-ink-100 fade-up fade-up-2">
            <div class="flex items-center justify-between px-5 py-4 border-b border-ink-100">
                <h2 class="font-display font-600 text-ink-900 text-sm">Perlu Verifikasi Bayar</h2>
                @if($pendingPayments->count())
                    <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-0.5">{{ $pendingPayments->count() }}</span>
                @endif
            </div>
            <div class="divide-y divide-ink-50">
                @forelse($pendingPayments as $payment)
                <div class="px-5 py-3">
                    <div class="text-sm font-medium text-ink-900">{{ $payment->order->customer_name }}</div>
                    <div class="text-xs text-ink-400">{{ $payment->order->order_number }}</div>
                    <div class="flex items-center justify-between mt-1">
                        <span class="text-xs font-medium text-ink-700">Rp {{ number_format($payment->amount,0,',','.') }}</span>
                        <a href="{{ route('admin.payments.show', $payment) }}" class="text-xs text-press hover:underline">Verifikasi →</a>
                    </div>
                </div>
                @empty
                <div class="px-5 py-4 text-xs text-ink-400 text-center">Tidak ada pembayaran pending.</div>
                @endforelse
            </div>
        </div>

        {{-- Design Review Needed --}}
        <div class="bg-white border border-ink-100 fade-up fade-up-3">
            <div class="flex items-center justify-between px-5 py-4 border-b border-ink-100">
                <h2 class="font-display font-600 text-ink-900 text-sm">File Desain Perlu Review</h2>
                @if($pendingFiles->count())
                    <span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5">{{ $pendingFiles->count() }}</span>
                @endif
            </div>
            <div class="divide-y divide-ink-50">
                @forelse($pendingFiles as $file)
                <div class="px-5 py-3">
                    <div class="text-sm font-medium text-ink-900 truncate">{{ $file->original_name }}</div>
                    <div class="text-xs text-ink-400">{{ $file->order->order_number }} · {{ $file->order->customer_name }}</div>
                    <div class="mt-1">
                        <a href="{{ route('admin.orders.show', $file->order_id) }}" class="text-xs text-press hover:underline">Review →</a>
                    </div>
                </div>
                @empty
                <div class="px-5 py-4 text-xs text-ink-400 text-center">Semua file sudah direview.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection
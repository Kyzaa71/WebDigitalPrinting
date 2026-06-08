@extends('layouts.admin')
@section('title', 'Manajemen Pesanan')
@section('page-title', 'Pesanan')
@section('page-subtitle', 'Kelola semua pesanan masuk')

@section('content')

{{-- ── Filter Bar ────────────────────────────────────────────── --}}
<form method="GET" action="{{ route('admin.orders.index') }}"
      class="bg-white border border-ink-100 p-4 mb-4 flex flex-wrap gap-3 items-end fade-up">

    <div class="flex-1 min-w-40">
        <label class="block text-xs text-ink-500 uppercase tracking-wide mb-1">Cari</label>
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Nama, no. pesanan, telepon..."
               class="w-full border border-ink-200 px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
    </div>

    <div>
        <label class="block text-xs text-ink-500 uppercase tracking-wide mb-1">Status</label>
        <select name="status" class="border border-ink-200 px-3 py-2 text-sm focus:outline-none focus:border-ink-900 bg-white">
            <option value="">Semua Status</option>
            @foreach(['pending','confirmed','processing','printed','shipped','completed','cancelled'] as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                    {{ ucfirst($s) }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-xs text-ink-500 uppercase tracking-wide mb-1">Pengiriman</label>
        <select name="delivery_type" class="border border-ink-200 px-3 py-2 text-sm focus:outline-none focus:border-ink-900 bg-white">
            <option value="">Semua</option>
            <option value="pickup"   {{ request('delivery_type') === 'pickup'   ? 'selected' : '' }}>Pickup</option>
            <option value="delivery" {{ request('delivery_type') === 'delivery' ? 'selected' : '' }}>Delivery</option>
        </select>
    </div>

    <div class="flex gap-2">
        <button type="submit" class="bg-ink-900 text-white px-4 py-2 text-sm font-medium hover:bg-ink-800 transition-colors">
            Filter
        </button>
        <a href="{{ route('admin.orders.index') }}" class="border border-ink-200 px-4 py-2 text-sm text-ink-600 hover:bg-ink-50 transition-colors">
            Reset
        </a>
    </div>
</form>

{{-- ── Table ─────────────────────────────────────────────────── --}}
<div class="bg-white border border-ink-100 fade-up fade-up-1">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-ink-100 bg-ink-50">
                    <th class="text-left text-xs font-medium text-ink-500 uppercase tracking-wide px-4 py-3">No. Pesanan</th>
                    <th class="text-left text-xs font-medium text-ink-500 uppercase tracking-wide px-4 py-3">Customer</th>
                    <th class="text-left text-xs font-medium text-ink-500 uppercase tracking-wide px-4 py-3">Status</th>
                    <th class="text-left text-xs font-medium text-ink-500 uppercase tracking-wide px-4 py-3">Total</th>
                    <th class="text-left text-xs font-medium text-ink-500 uppercase tracking-wide px-4 py-3">Pengiriman</th>
                    <th class="text-left text-xs font-medium text-ink-500 uppercase tracking-wide px-4 py-3">Deadline</th>
                    <th class="text-left text-xs font-medium text-ink-500 uppercase tracking-wide px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ink-50">
                @forelse($orders as $order)
                <tr class="hover:bg-ink-50 transition-colors">
                    <td class="px-4 py-3">
                        <span class="font-mono text-xs font-medium text-ink-900">{{ $order->order_number }}</span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-medium text-ink-900">{{ $order->customer_name }}</div>
                        <div class="text-xs text-ink-400">{{ $order->customer_phone }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <x-status-badge :status="$order->status" />
                    </td>
                    <td class="px-4 py-3 font-medium text-ink-900">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-3">
                        <span class="text-xs {{ $order->delivery_type === 'delivery' ? 'text-blue-600' : 'text-ink-500' }}">
                            {{ $order->delivery_type === 'delivery' ? '📦 Delivery' : '🏪 Pickup' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-xs text-ink-500">
                        @if($order->deadline)
                            <span class="{{ $order->deadline->isPast() && !in_array($order->status,['completed','cancelled']) ? 'text-red-500 font-medium' : '' }}">
                                {{ $order->deadline->format('d M Y') }}
                            </span>
                        @else
                            <span class="text-ink-300">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-xs text-ink-400">
                        {{ $order->created_at->format('d M Y') }}
                    </td>
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.orders.show', $order) }}"
                           class="text-xs text-press hover:underline font-medium">Detail →</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-12 text-center text-ink-400 text-sm">
                        Tidak ada pesanan yang sesuai filter.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($orders->hasPages())
    <div class="px-4 py-3 border-t border-ink-100 flex items-center justify-between">
        <div class="text-xs text-ink-400">
            Menampilkan {{ $orders->firstItem() }}–{{ $orders->lastItem() }} dari {{ $orders->total() }} pesanan
        </div>
        <div>{{ $orders->withQueryString()->links() }}</div>
    </div>
    @endif
</div>

@endsection
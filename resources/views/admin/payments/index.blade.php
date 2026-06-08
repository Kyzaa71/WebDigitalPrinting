@extends('layouts.admin')
@section('title', 'Pembayaran')
@section('page-title', 'Pembayaran')
@section('page-subtitle', 'Verifikasi dan kelola semua pembayaran')

@section('content')

{{-- Filter --}}
<form method="GET" action="{{ route('admin.payments.index') }}"
      class="bg-white border border-ink-100 p-4 mb-4 flex flex-wrap gap-3 items-end fade-up">
    <div class="flex-1 min-w-40">
        <label class="block text-xs text-ink-500 uppercase tracking-wide mb-1">Cari</label>
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Nama customer, nomor pesanan..."
               class="w-full border border-ink-200 px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
    </div>
    <div>
        <label class="block text-xs text-ink-500 uppercase tracking-wide mb-1">Status</label>
        <select name="status" class="border border-ink-200 px-3 py-2 text-sm focus:outline-none focus:border-ink-900 bg-white">
            <option value="">Semua Status</option>
            @foreach(['unpaid','pending','verified','failed','refunded'] as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                    {{ ucfirst($s) }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="flex gap-2">
        <button type="submit" class="bg-ink-900 text-white px-4 py-2 text-sm font-medium">Filter</button>
        <a href="{{ route('admin.payments.index') }}" class="border border-ink-200 px-4 py-2 text-sm text-ink-600 hover:bg-ink-50">Reset</a>
    </div>
</form>

{{-- Tabel --}}
<div class="bg-white border border-ink-100 fade-up fade-up-1">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-ink-100 bg-ink-50">
                    <th class="text-left text-xs font-medium text-ink-500 uppercase tracking-wide px-4 py-3">No. Pesanan</th>
                    <th class="text-left text-xs font-medium text-ink-500 uppercase tracking-wide px-4 py-3">Customer</th>
                    <th class="text-left text-xs font-medium text-ink-500 uppercase tracking-wide px-4 py-3">Metode</th>
                    <th class="text-left text-xs font-medium text-ink-500 uppercase tracking-wide px-4 py-3">Jumlah</th>
                    <th class="text-left text-xs font-medium text-ink-500 uppercase tracking-wide px-4 py-3">Status</th>
                    <th class="text-left text-xs font-medium text-ink-500 uppercase tracking-wide px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ink-50">
                @forelse($payments as $payment)
                <tr class="hover:bg-ink-50 transition-colors">
                    <td class="px-4 py-3">
                        <span class="font-mono text-xs font-medium">{{ $payment->order->order_number }}</span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-medium text-ink-900">{{ $payment->order->customer_name }}</div>
                        <div class="text-xs text-ink-400">{{ $payment->order->customer_phone }}</div>
                    </td>
                    <td class="px-4 py-3 text-xs text-ink-600">
                        {{ match($payment->payment_method) {
                            'midtrans'      => 'Midtrans',
                            'bank_transfer' => 'Transfer Bank',
                            'cash'          => 'Tunai',
                            default         => ucfirst($payment->payment_method)
                        } }}
                    </td>
                    <td class="px-4 py-3 font-medium text-ink-900">
                        Rp {{ number_format($payment->amount, 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-3">
                        <span class="text-xs px-2 py-0.5 font-medium
                            {{ match($payment->status) {
                                'verified' => 'bg-green-100 text-green-700',
                                'pending'  => 'bg-yellow-100 text-yellow-700',
                                'failed'   => 'bg-red-100 text-red-700',
                                'refunded' => 'bg-purple-100 text-purple-700',
                                default    => 'bg-gray-100 text-gray-700',
                            } }}">
                            {{ match($payment->status) {
                                'unpaid'   => 'Belum Bayar',
                                'pending'  => 'Menunggu Verifikasi',
                                'verified' => 'Lunas',
                                'failed'   => 'Ditolak',
                                'refunded' => 'Dikembalikan',
                                default    => ucfirst($payment->status),
                            } }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-xs text-ink-400">
                        {{ $payment->created_at->format('d M Y') }}
                    </td>
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.payments.show', $payment) }}"
                           class="text-xs text-press hover:underline font-medium">Detail →</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-12 text-center text-ink-400 text-sm">
                        Tidak ada data pembayaran.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($payments->hasPages())
    <div class="px-4 py-3 border-t border-ink-100 flex items-center justify-between">
        <div class="text-xs text-ink-400">
            Menampilkan {{ $payments->firstItem() }}-{{ $payments->lastItem() }} dari {{ $payments->total() }}
        </div>
        {{ $payments->withQueryString()->links() }}
    </div>
    @endif
</div>

@endsection

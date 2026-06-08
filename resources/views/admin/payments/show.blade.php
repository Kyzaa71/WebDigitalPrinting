@extends('layouts.admin')
@section('title', 'Detail Pembayaran')
@section('page-title', 'Detail Pembayaran')
@section('page-subtitle', $payment->order->order_number)

@section('content')
<div class="grid lg:grid-cols-3 gap-4">

    {{-- Kiri: Info Pembayaran --}}
    <div class="lg:col-span-2 space-y-4">

        {{-- Info Order --}}
        <div class="bg-white border border-ink-100 p-5 fade-up">
            <h2 class="font-display font-600 text-sm text-ink-900 mb-4 pb-3 border-b border-ink-100">Informasi Pesanan</h2>
            <div class="grid sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <div class="text-xs text-ink-400 mb-0.5">Nomor Pesanan</div>
                    <div class="font-mono font-medium text-ink-900">{{ $payment->order->order_number }}</div>
                </div>
                <div>
                    <div class="text-xs text-ink-400 mb-0.5">Customer</div>
                    <div class="font-medium text-ink-900">{{ $payment->order->customer_name }}</div>
                    <div class="text-xs text-ink-400">{{ $payment->order->customer_phone }}</div>
                </div>
                <div>
                    <div class="text-xs text-ink-400 mb-0.5">Total Pesanan</div>
                    <div class="font-display font-700 text-ink-900">Rp {{ number_format($payment->amount, 0, ',', '.') }}</div>
                </div>
                <div>
                    <div class="text-xs text-ink-400 mb-0.5">Status Pesanan</div>
                    <x-status-badge :status="$payment->order->status" />
                </div>
            </div>
        </div>

        {{-- Info Pembayaran --}}
        <div class="bg-white border border-ink-100 p-5 fade-up fade-up-1">
            <h2 class="font-display font-600 text-sm text-ink-900 mb-4 pb-3 border-b border-ink-100">Detail Pembayaran</h2>
            <div class="grid sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <div class="text-xs text-ink-400 mb-0.5">Metode</div>
                    <div class="font-medium text-ink-900">
                        {{ match($payment->payment_method) {
                            'midtrans'      => 'Midtrans (Online)',
                            'bank_transfer' => 'Transfer Bank ' . $payment->bank_name,
                            'cash'          => 'Tunai di Toko',
                            default         => ucfirst($payment->payment_method)
                        } }}
                    </div>
                </div>
                <div>
                    <div class="text-xs text-ink-400 mb-0.5">Status</div>
                    <span class="text-xs px-2 py-1 font-medium
                        {{ match($payment->status) {
                            'verified' => 'bg-green-100 text-green-700',
                            'pending'  => 'bg-yellow-100 text-yellow-700',
                            'failed'   => 'bg-red-100 text-red-700',
                            default    => 'bg-gray-100 text-gray-700',
                        } }}">
                        {{ $payment->status_label }}
                    </span>
                </div>
                <div>
                    <div class="text-xs text-ink-400 mb-0.5">Jumlah Tagihan</div>
                    <div class="font-medium text-ink-900">Rp {{ number_format($payment->amount, 0, ',', '.') }}</div>
                </div>
                @if($payment->amount_paid)
                <div>
                    <div class="text-xs text-ink-400 mb-0.5">Jumlah Dibayar</div>
                    <div class="font-medium text-green-700">Rp {{ number_format($payment->amount_paid, 0, ',', '.') }}</div>
                </div>
                @endif
                @if($payment->verified_at)
                <div>
                    <div class="text-xs text-ink-400 mb-0.5">Diverifikasi Pada</div>
                    <div class="font-medium text-ink-900">{{ $payment->verified_at->format('d M Y, H:i') }}</div>
                </div>
                @endif
                @if($payment->verifiedBy)
                <div>
                    <div class="text-xs text-ink-400 mb-0.5">Diverifikasi Oleh</div>
                    <div class="font-medium text-ink-900">{{ $payment->verifiedBy->name }}</div>
                </div>
                @endif
                @if($payment->midtrans_order_id)
                <div class="sm:col-span-2">
                    <div class="text-xs text-ink-400 mb-0.5">Midtrans Order ID</div>
                    <div class="font-mono text-xs text-ink-700">{{ $payment->midtrans_order_id }}</div>
                </div>
                @endif
                @if($payment->notes)
                <div class="sm:col-span-2">
                    <div class="text-xs text-ink-400 mb-0.5">Catatan</div>
                    <div class="text-ink-700 bg-ink-50 px-3 py-2 text-sm">{{ $payment->notes }}</div>
                </div>
                @endif
            </div>
        </div>

        {{-- Bukti Transfer --}}
        @if($payment->proof_path)
        <div class="bg-white border border-ink-100 p-5 fade-up fade-up-2">
            <h2 class="font-display font-600 text-sm text-ink-900 mb-4 pb-3 border-b border-ink-100">Bukti Transfer</h2>
            <img src="{{ Storage::url($payment->proof_path) }}"
                 alt="Bukti Transfer"
                 class="max-w-sm border border-ink-100">
            <a href="{{ Storage::url($payment->proof_path) }}" target="_blank"
               class="block mt-2 text-xs text-press hover:underline">
                Buka gambar penuh →
            </a>
        </div>
        @endif

        {{-- Item Pesanan --}}
        <div class="bg-white border border-ink-100 p-5 fade-up fade-up-2">
            <h2 class="font-display font-600 text-sm text-ink-900 mb-4 pb-3 border-b border-ink-100">Item Pesanan</h2>
            <div class="space-y-2">
                @foreach($payment->order->items as $item)
                <div class="flex justify-between text-sm py-2 border-b border-ink-50 last:border-0">
                    <div>
                        <div class="font-medium text-ink-900">{{ $item->product_name }}</div>
                        <div class="text-xs text-ink-400">{{ $item->quantity }}x @ Rp {{ number_format($item->unit_price, 0, ',', '.') }}</div>
                    </div>
                    <div class="font-medium text-ink-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Kanan: Aksi --}}
    <div class="space-y-4">

        {{-- Verifikasi --}}
        @if($payment->status === 'pending')
        <div class="bg-white border border-ink-100 p-5 fade-up">
            <h3 class="font-display font-600 text-sm text-ink-900 mb-4">Verifikasi Pembayaran</h3>
            <form action="{{ route('admin.payments.verify', $payment) }}" method="POST" class="space-y-3">
                @csrf @method('PATCH')
                <textarea name="notes" rows="2" placeholder="Catatan (opsional)"
                          class="w-full border border-ink-200 px-3 py-2 text-sm focus:outline-none focus:border-ink-900"></textarea>
                <div class="grid grid-cols-2 gap-2">
                    <button name="status" value="verified"
                            class="bg-green-600 text-white text-sm font-medium py-2 hover:bg-green-700 transition-colors">
                        Verifikasi
                    </button>
                    <button name="status" value="failed"
                            class="bg-red-600 text-white text-sm font-medium py-2 hover:bg-red-700 transition-colors">
                        Tolak
                    </button>
                </div>
            </form>
        </div>
        @endif

        {{-- Link ke Pesanan --}}
        <div class="bg-white border border-ink-100 p-5 fade-up fade-up-1">
            <a href="{{ route('admin.orders.show', $payment->order) }}"
               class="block w-full text-center border border-ink-200 text-sm py-2 hover:bg-ink-50 transition-colors">
                Lihat Detail Pesanan →
            </a>
        </div>

        <a href="{{ route('admin.payments.index') }}"
           class="block text-center text-xs text-ink-400 hover:text-ink-700 py-2">
            Kembali ke Daftar Pembayaran
        </a>
    </div>
</div>
@endsection

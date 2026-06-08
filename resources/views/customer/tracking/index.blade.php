@extends('layouts.app')
@section('title', isset($order) ? 'Status Pesanan ' . $order->order_number : 'Lacak Pesanan')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 py-10">

    {{-- Header --}}
    <div class="text-center mb-10 fade-up">
        <div class="text-press text-xs font-medium uppercase tracking-widest mb-2">Tracking</div>
        <h1 class="font-display text-3xl font-700 text-ink-900">Lacak Pesanan</h1>
        <p class="text-ink-500 text-sm mt-2">Masukkan nomor pesanan untuk melihat status terkini.</p>
    </div>

    {{-- ── Search Form ───────────────────────────────────────── --}}
    <form action="{{ route('tracking.search') }}" method="GET"
          class="bg-white border border-ink-100 p-6 mb-8 fade-up fade-up-1">
        <label class="block text-xs font-medium text-ink-700 uppercase tracking-wide mb-2">
            Nomor Pesanan
        </label>
        <div class="flex gap-2">
            <input type="text" name="order_number"
                   value="{{ request('order_number', isset($order) ? $order->order_number : '') }}"
                   placeholder="cth: DP-2025-0001"
                   class="flex-1 border border-ink-200 px-3 py-2.5 text-sm focus:outline-none focus:border-ink-900 font-mono uppercase tracking-widest"
                   required>
            <button type="submit"
                    class="btn-press bg-ink-900 text-white px-5 py-2.5 text-sm font-medium shadow-[3px_3px_0px_#f97316] hover:shadow-[1px_1px_0px_#f97316] transition-all">
                Cari →
            </button>
        </div>
        <p class="text-xs text-ink-400 mt-2">
            Nomor pesanan diberikan saat kamu berhasil melakukan pemesanan, atau bisa ditanyakan ke kami via WhatsApp.
        </p>
    </form>

    {{-- ── Result ────────────────────────────────────────────── --}}
    @if(isset($order))

    <div class="fade-up fade-up-2 space-y-4">

        {{-- Order Header --}}
        <div class="bg-ink-900 text-white p-6">
            <div class="flex items-start justify-between gap-4 mb-4">
                <div>
                    <div class="text-ink-400 text-xs uppercase tracking-widest mb-1">Nomor Pesanan</div>
                    <div class="font-display font-700 text-xl">{{ $order->order_number }}</div>
                </div>
                <x-status-badge :status="$order->status" />
            </div>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <div class="text-ink-400 text-xs mb-0.5">Nama</div>
                    <div class="text-white">{{ $order->customer_name }}</div>
                </div>
                <div>
                    <div class="text-ink-400 text-xs mb-0.5">Tanggal Pesan</div>
                    <div class="text-white">{{ $order->created_at->format('d M Y') }}</div>
                </div>
                <div>
                    <div class="text-ink-400 text-xs mb-0.5">Pengiriman</div>
                    <div class="text-white">{{ $order->delivery_type === 'pickup' ? 'Ambil di Toko' : 'Dikirim ke Alamat' }}</div>
                </div>
                <div>
                    <div class="text-ink-400 text-xs mb-0.5">Total</div>
                    <div class="text-white font-medium">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                </div>
            </div>
            @if($order->delivery_address)
            <div class="mt-3 pt-3 border-t border-ink-700">
                <div class="text-ink-400 text-xs mb-0.5">Alamat Pengiriman</div>
                <div class="text-white text-sm">{{ $order->delivery_address }}</div>
            </div>
            @endif
        </div>

        {{-- Status Timeline --}}
        <div class="bg-white border border-ink-100 p-6">
            <h3 class="font-display font-600 text-ink-900 mb-5">Riwayat Status</h3>

            @php
            $allStatuses = ['pending','confirmed','processing','printed','shipped','completed'];
            $currentIdx  = array_search($order->status, $allStatuses);
            if ($order->status === 'cancelled') $currentIdx = -1;
            @endphp

            @if($order->status === 'cancelled')
            <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 p-4 text-sm">
                <span class="text-xl">✕</span>
                <div>
                    <div class="font-medium">Pesanan Dibatalkan</div>
                    @if($order->cancelled_reason)
                        <div class="text-xs mt-0.5 text-red-600">{{ $order->cancelled_reason }}</div>
                    @endif
                </div>
            </div>
            @else
            <div class="space-y-0">
                @foreach($allStatuses as $idx => $status)
                @php
                $isDone    = $idx <= $currentIdx;
                $isCurrent = $idx === $currentIdx;
                $labels = [
                    'pending'    => ['Pesanan Diterima',    'Pesanan masuk, menunggu konfirmasi pembayaran'],
                    'confirmed'  => ['Pembayaran Dikonfirmasi', 'Pembayaran telah diverifikasi, siap diproses'],
                    'processing' => ['Sedang Diproses',     'Tim kami sedang mengerjakan pesanan Anda'],
                    'printed'    => ['Selesai Dicetak',     'Pesanan selesai dicetak'],
                    'shipped'    => ['Dalam Pengiriman',    'Pesanan sedang dalam perjalanan'],
                    'completed'  => ['Selesai',             'Pesanan telah diterima'],
                ];
                $history = $order->statusHistories->firstWhere('to_status', $status);
                @endphp
                <div class="flex gap-4 {{ !$loop->last ? 'pb-4' : '' }}">
                    {{-- Timeline dot --}}
                    <div class="flex flex-col items-center">
                        <div class="w-7 h-7 flex items-center justify-center shrink-0
                            {{ $isCurrent ? 'bg-press' : ($isDone ? 'bg-ink-900' : 'bg-ink-100') }}">
                            @if($isDone)
                                <span class="text-white text-xs">✓</span>
                            @else
                                <span class="text-ink-300 text-xs">○</span>
                            @endif
                        </div>
                        @if(!$loop->last)
                            <div class="w-0.5 flex-1 mt-1 {{ $isDone ? 'bg-ink-900' : 'bg-ink-100' }}"></div>
                        @endif
                    </div>
                    {{-- Content --}}
                    <div class="pb-4 flex-1">
                        <div class="font-medium text-sm {{ $isDone ? 'text-ink-900' : 'text-ink-300' }}">
                            {{ $labels[$status][0] }}
                            @if($isCurrent)
                                <span class="ml-2 text-xs bg-press text-white px-1.5 py-0.5">Sekarang</span>
                            @endif
                        </div>
                        <div class="text-xs text-ink-400 mt-0.5">{{ $labels[$status][1] }}</div>
                        @if($history)
                            <div class="text-xs text-ink-400 mt-1">
                                {{ $history->created_at->format('d M Y, H:i') }}
                                @if($history->notes)
                                    — {{ $history->notes }}
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Order Items --}}
        <div class="bg-white border border-ink-100 p-6">
            <h3 class="font-display font-600 text-ink-900 mb-4">Detail Pesanan</h3>
            <div class="space-y-3">
                @foreach($order->items as $item)
                <div class="flex items-center justify-between py-2 border-b border-ink-50 last:border-0">
                    <div>
                        <div class="text-sm font-medium text-ink-900">{{ $item->product_name }}</div>
                        <div class="text-xs text-ink-400">
                            {{ $item->quantity }}× @
                            Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                            @if($item->finishing !== 'tanpa_laminasi')
                                · {{ str_replace('_', ' ', $item->finishing) }}
                            @endif
                        </div>
                    </div>
                    <div class="text-sm font-medium text-ink-900">
                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                    </div>
                </div>
                @endforeach
                <div class="flex items-center justify-between pt-2">
                    <span class="font-display font-600 text-ink-900">Total</span>
                    <span class="font-display font-700 text-ink-900 text-lg">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Payment Status --}}
        @if($order->payment)
        <div class="bg-white border border-ink-100 p-6">
            <h3 class="font-display font-600 text-ink-900 mb-4">Status Pembayaran</h3>
            <div class="flex items-center justify-between">
                <div class="text-sm text-ink-600">
                    {{ match($order->payment->payment_method) {
                        'bank_transfer' => 'Transfer Bank ' . $order->payment->bank_name,
                        'cash'          => 'Tunai di Toko',
                        default         => ucfirst($order->payment->payment_method)
                    } }}
                </div>
                <span class="text-xs px-2 py-1 font-medium
                    {{ $order->payment->status === 'verified' ? 'bg-green-100 text-green-800' :
                       ($order->payment->status === 'pending'  ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                    {{ match($order->payment->status) {
                        'unpaid'   => 'Belum Dibayar',
                        'pending'  => 'Menunggu Verifikasi',
                        'verified' => '✓ Lunas',
                        'failed'   => 'Ditolak',
                        default    => ucfirst($order->payment->status),
                    } }}
                </span>
            </div>
            @if($order->payment->status === 'unpaid')
            <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 text-sm text-yellow-800">
                <div class="font-medium mb-1">Segera lakukan pembayaran:</div>
                <div>Bank: <strong>{{ $order->payment->bank_name }}</strong></div>
                <div>No. Rekening: <strong>{{ $order->payment->account_number }}</strong></div>
                <div>A/N: {{ $order->payment->account_name }}</div>
                <div class="mt-2">Jumlah: <strong>Rp {{ number_format($order->payment->amount, 0, ',', '.') }}</strong></div>
                <div class="text-xs mt-2">Setelah transfer, hubungi kami via WhatsApp dengan foto bukti transfer.</div>
            </div>
            @endif
        </div>
        @endif

        {{-- WhatsApp Contact --}}
        <div class="bg-green-50 border border-green-200 p-4 text-sm text-green-800 flex items-center justify-between gap-4">
            <div>
                <div class="font-medium">Ada pertanyaan tentang pesanan?</div>
                <div class="text-xs text-green-600 mt-0.5">Hubungi kami langsung via WhatsApp</div>
            </div>
            <a href="https://wa.me/6281234567890?text=Halo, saya ingin tanya tentang pesanan {{ $order->order_number }}"
               target="_blank"
               class="shrink-0 bg-green-600 text-white text-xs font-medium px-4 py-2 hover:bg-green-700 transition-colors">
                Chat WA →
            </a>
        </div>
    </div>

    @elseif(request()->has('order_number'))
    {{-- Not Found --}}
    <div class="bg-red-50 border border-red-200 p-6 text-center fade-up fade-up-2">
        <div class="text-3xl mb-2">🔍</div>
        <div class="font-display font-600 text-red-800 mb-1">Pesanan Tidak Ditemukan</div>
        <p class="text-red-600 text-sm">Nomor pesanan <strong>{{ request('order_number') }}</strong> tidak ada di sistem kami.</p>
        <p class="text-red-500 text-xs mt-2">Pastikan nomor pesanan sudah benar, atau hubungi kami via WhatsApp.</p>
    </div>
    @endif
</div>
@endsection

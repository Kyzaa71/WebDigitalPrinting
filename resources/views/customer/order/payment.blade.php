@extends('layouts.app')
@section('title', 'Pembayaran — ' . $order->order_number)

@push('styles')
<style>
    @keyframes pulse-ring {
        0%   { transform: scale(1);   opacity: 0.6; }
        100% { transform: scale(1.4); opacity: 0; }
    }
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    .pay-btn { transition: all 0.2s ease; }
    .pay-btn:hover { transform: translateY(-2px); }
    .pay-btn:active { transform: translateY(1px); }
    .pay-btn:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }
    .spinner { animation: spin 0.8s linear infinite; }
    .pulse-ring {
        position: absolute; inset: 0;
        border: 2px solid #f97316;
        border-radius: 0;
        animation: pulse-ring 1.5s ease-out infinite;
    }
    .status-checking { animation: pulse-ring 2s ease-out infinite; }
    .method-card {
        border: 1.5px solid #e8e8e8;
        padding: 12px;
        cursor: default;
        transition: border-color 0.2s;
    }
    .method-card:hover { border-color: #0f0f0f; }
</style>
@endpush

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 py-10">

    {{-- Header --}}
    <div class="mb-8 fade-up">
        <div class="text-press text-xs font-medium uppercase tracking-widest mb-1">Pembayaran</div>
        <h1 class="font-display text-3xl font-700 text-ink-900">Selesaikan Pembayaran</h1>
        <p class="text-ink-500 text-sm mt-1">
            Pesanan <span class="font-mono font-medium text-ink-900">{{ $order->order_number }}</span>
            menunggu pembayaran.
        </p>
    </div>

    {{-- Flash Messages --}}
    @if(session('error'))
        <div class="mb-4 flex items-center gap-2 bg-red-50 border border-red-200 text-red-800 text-sm px-4 py-3">
            <span class="font-bold">✕</span> {{ session('error') }}
        </div>
    @endif

    {{-- ── Order Summary ─────────────────────────────────────── --}}
    <div class="bg-white border border-ink-100 p-5 mb-4 fade-up">
        <h2 class="font-display font-600 text-sm text-ink-900 mb-4 pb-3 border-b border-ink-50">Ringkasan Pesanan</h2>
        <div class="space-y-2 mb-4">
            @foreach($order->items as $item)
            <div class="flex justify-between text-sm">
                <span class="text-ink-600">
                    {{ $item->product_name }}
                    <span class="text-ink-400">×{{ $item->quantity }}</span>
                </span>
                <span class="font-medium text-ink-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>
        <div class="flex justify-between border-t border-ink-100 pt-3">
            <span class="font-display font-600 text-ink-900">Total Pembayaran</span>
            <span class="font-display font-700 text-xl text-ink-900">
                Rp {{ number_format($order->payment->amount, 0, ',', '.') }}
            </span>
        </div>
    </div>

    {{-- ── Payment Methods Info ──────────────────────────────── --}}
    <div class="bg-ink-50 border border-ink-100 p-5 mb-4 fade-up fade-up-1">
        <h2 class="font-display font-600 text-sm text-ink-900 mb-3">Metode Pembayaran Tersedia</h2>
        <div class="grid grid-cols-3 gap-2 text-xs text-ink-500 text-center">
            @foreach([
                ['💳', 'Kartu Kredit/Debit', 'Visa, Mastercard'],
                ['🏧', 'Transfer Bank', 'BCA, BNI, BRI, Mandiri'],
                ['📱', 'E-Wallet', 'GoPay, OVO, DANA, ShopeePay'],
                ['🏪', 'Minimarket', 'Indomaret, Alfamart'],
                ['💰', 'QRIS', 'Scan QR semua bank'],
                ['🔗', 'Virtual Account', 'Semua bank'],
            ] as $method)
            <div class="method-card text-center">
                <div class="text-xl mb-1">{{ $method[0] }}</div>
                <div class="font-medium text-ink-700 text-xs">{{ $method[1] }}</div>
                <div class="text-ink-400" style="font-size:10px">{{ $method[2] }}</div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- ── PAY BUTTON ────────────────────────────────────────── --}}
    <div class="bg-ink-900 p-6 fade-up fade-up-2">
        <p class="text-ink-300 text-xs mb-4 text-center">
            Pembayaran diproses secara aman oleh <strong class="text-white">Midtrans</strong>.
            Data kartu dan rekening Anda tidak disimpan oleh kami.
        </p>

        {{-- Tombol utama pay --}}
        <div class="relative">
            <div class="pulse-ring hidden" id="pulse-ring"></div>
            <button id="pay-button"
                    onclick="handlePayClick()"
                    class="pay-btn w-full bg-press text-white font-display font-600 py-4 text-base
                           shadow-[6px_6px_0px_#c2410c] hover:shadow-[3px_3px_0px_#c2410c] transition-all
                           flex items-center justify-center gap-3">
                <span id="btn-icon">🔒</span>
                <span id="btn-text">Bayar Sekarang — Rp {{ number_format($order->payment->amount, 0, ',', '.') }}</span>
            </button>
        </div>

        <p class="text-ink-500 text-xs mt-3 text-center">
            Klik tombol di atas untuk membuka jendela pembayaran Midtrans.
        </p>
    </div>

    {{-- ── Status Realtime ───────────────────────────────────── --}}
    <div id="status-box" class="hidden mt-4 bg-white border border-ink-100 p-5 fade-up">
        <div class="flex items-center gap-3">
            <div id="status-icon" class="text-2xl">⏳</div>
            <div>
                <div id="status-title" class="font-display font-600 text-ink-900">Menunggu konfirmasi...</div>
                <div id="status-desc"  class="text-xs text-ink-400 mt-0.5">Sistem sedang memverifikasi pembayaran Anda.</div>
            </div>
        </div>
        {{-- Progress bar --}}
        <div class="mt-3 h-1 bg-ink-100 overflow-hidden">
            <div id="progress-bar" class="h-1 bg-press transition-all duration-1000" style="width: 0%"></div>
        </div>
    </div>

    {{-- ── Info & FAQ ────────────────────────────────────────── --}}
    <div class="mt-6 space-y-3 text-xs text-ink-400 fade-up fade-up-3">
        <div class="flex gap-2">
            <span class="shrink-0">ℹ</span>
            <span>Setelah pembayaran berhasil, status pesanan akan diperbarui otomatis dalam 1–5 menit.</span>
        </div>
        <div class="flex gap-2">
            <span class="shrink-0">ℹ</span>
            <span>Jika popup tidak muncul, pastikan browser tidak memblokir pop-up dari situs ini.</span>
        </div>
        <div class="flex gap-2">
            <span class="shrink-0">ℹ</span>
            <span>
                Butuh bantuan?
                <a href="https://wa.me/{{ config('printing.shop_wa') }}?text=Halo, saya butuh bantuan pembayaran pesanan {{ $order->order_number }}"
                   target="_blank" class="text-press hover:underline">
                    Hubungi kami via WhatsApp →
                </a>
            </span>
        </div>
    </div>

    {{-- Lacak pesanan --}}
    <div class="mt-6 text-center">
        <a href="{{ route('tracking.search', ['order_number' => $order->order_number]) }}"
           class="text-xs text-ink-400 hover:text-ink-700 underline underline-offset-2">
            Lacak status pesanan tanpa bayar dulu →
        </a>
    </div>
</div>
@endsection

@push('scripts')
{{-- Load Snap.js dari Midtrans --}}
<script src="{{ config('midtrans.snap_url') }}"
        data-client-key="{{ $snapData['client_key'] }}">
</script>

<script>
    const SNAP_TOKEN     = @json($snapData['snap_token']);
    const ORDER_NUMBER   = @json($order->order_number);
    const FINISH_URL     = @json(route('orders.payment.finish',  $order->order_number));
    const TRACKING_URL   = @json(route('tracking.search', ['order_number' => $order->order_number]));
    const TOKEN_AJAX_URL = @json(route('orders.payment.token', $order->order_number));
    const CSRF_TOKEN     = document.querySelector('meta[name="csrf-token"]').content;

    let paymentDone = false;

    // ── Buka popup Midtrans Snap ─────────────────────────────
    function handlePayClick() {
        setButtonLoading(true);

        snap.pay(SNAP_TOKEN, {
            onSuccess: function(result) {
                paymentDone = true;
                showStatus('success',
                    'Pembayaran Berhasil!',
                    'Terima kasih. Status pesanan Anda sedang diperbarui...'
                );
                animateProgress();
                setTimeout(() => window.location.href = TRACKING_URL, 3000);
            },
            onPending: function(result) {
                paymentDone = true;
                showStatus('pending',
                    'Menunggu Pembayaran',
                    'Selesaikan pembayaran sesuai instruksi yang diberikan.'
                );
                setTimeout(() => window.location.href = TRACKING_URL, 4000);
            },
            onError: function(result) {
                setButtonLoading(false);
                showStatus('error',
                    'Pembayaran Gagal',
                    'Terjadi kesalahan. Silakan coba lagi.'
                );
                setTimeout(() => document.getElementById('status-box').classList.add('hidden'), 4000);
            },
            onClose: function() {
                if (!paymentDone) {
                    setButtonLoading(false);
                    document.getElementById('status-box').classList.add('hidden');
                }
            }
        });
    }

    // ── UI Helpers ───────────────────────────────────────────
    function setButtonLoading(loading) {
        const btn  = document.getElementById('pay-button');
        const icon = document.getElementById('btn-icon');
        const text = document.getElementById('btn-text');

        if (loading) {
            btn.disabled = true;
            icon.innerHTML = '<svg class="spinner w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>';
            text.textContent = 'Membuka jendela pembayaran...';
        } else {
            btn.disabled = false;
            icon.textContent = '🔒';
            text.textContent = 'Bayar Sekarang — Rp {{ number_format($order->payment->amount, 0, ',', '.') }}';
        }
    }

    function showStatus(type, title, desc) {
        const box   = document.getElementById('status-box');
        const icon  = document.getElementById('status-icon');
        const ttl   = document.getElementById('status-title');
        const dsc   = document.getElementById('status-desc');

        const icons = { success: '✅', pending: '⏳', error: '❌' };
        icon.textContent  = icons[type] || '⏳';
        ttl.textContent   = title;
        dsc.textContent   = desc;
        box.classList.remove('hidden');
        box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function animateProgress() {
        const bar = document.getElementById('progress-bar');
        let pct = 0;
        const iv = setInterval(() => {
            pct = Math.min(pct + 3, 95);
            bar.style.width = pct + '%';
            if (pct >= 95) clearInterval(iv);
        }, 80);
    }
</script>
@endpush
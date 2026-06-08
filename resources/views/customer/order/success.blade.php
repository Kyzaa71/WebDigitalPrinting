@extends('layouts.app')
@section('title', 'Pesanan Berhasil - ' . $order->order_number)

@section('content')
<div class="max-w-xl mx-auto px-4 sm:px-6 py-14 text-center">

    {{-- Check mark --}}
    <div class="w-16 h-16 bg-ink-900 flex items-center justify-center mx-auto mb-6 fade-up">
        <span class="text-press text-3xl font-display font-800">&#10003;</span>
    </div>

    <h1 class="font-display text-3xl font-700 text-ink-900 mb-2 fade-up fade-up-1">
        Pesanan Berhasil Dibuat!
    </h1>
    <p class="text-ink-500 text-sm mb-8 fade-up fade-up-1">
        Simpan nomor pesanan Anda untuk melacak status kapanpun.
    </p>

    {{-- Nomor Pesanan --}}
    <div class="bg-ink-900 text-white p-6 mb-6 fade-up fade-up-2">
        <div class="text-ink-400 text-xs uppercase tracking-widest mb-2">Nomor Pesanan Anda</div>
        <div class="font-display font-800 text-3xl tracking-wider text-press">
            {{ $order->order_number }}
        </div>
        <button onclick="copyOrderNumber()"
                class="mt-3 text-xs text-ink-300 hover:text-white border border-ink-700 px-3 py-1 transition-colors"
                id="copy-btn">
            Salin Nomor
        </button>
    </div>

    {{-- Order details --}}
    <div class="bg-white border border-ink-100 p-5 text-left mb-6 fade-up fade-up-2">
        <div class="grid grid-cols-2 gap-3 text-sm">
            <div>
                <div class="text-xs text-ink-400 mb-0.5">Nama</div>
                <div class="font-medium text-ink-900">{{ $order->customer_name }}</div>
            </div>
            <div>
                <div class="text-xs text-ink-400 mb-0.5">Total</div>
                <div class="font-medium text-ink-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
            </div>
            <div>
                <div class="text-xs text-ink-400 mb-0.5">Pengiriman</div>
                <div class="font-medium text-ink-900">
                    {{ $order->delivery_type === 'pickup' ? 'Ambil di Toko' : 'Dikirim ke Alamat' }}
                </div>
            </div>
            <div>
                <div class="text-xs text-ink-400 mb-0.5">Status</div>
                <x-status-badge :status="$order->status" />
            </div>
        </div>
    </div>

    {{-- CTA Buttons --}}
    <div class="space-y-3 fade-up fade-up-3">
        {{-- Bayar via Midtrans --}}
        <a href="{{ route('orders.payment.show', $order->order_number) }}"
           class="btn-press flex items-center justify-center gap-2 w-full bg-press text-white font-display font-600 py-3.5
                  shadow-[4px_4px_0px_#c2410c] hover:shadow-[2px_2px_0px_#c2410c] transition-all">
            Bayar Sekarang
        </a>

        {{-- Download Invoice --}}
        <button onclick="downloadInvoice()"
                id="download-btn"
                class="btn-press flex items-center justify-center gap-2 w-full bg-ink-900 text-white font-medium py-3
                       hover:bg-ink-800 transition-all text-sm">
            <span id="download-icon">&#8659;</span>
            <span id="download-text">Download Invoice</span>
        </button>

        {{-- Lacak pesanan --}}
        <a href="{{ route('tracking.search', ['order_number' => $order->order_number]) }}"
           class="btn-press flex items-center justify-center w-full border border-ink-200 text-ink-700 font-medium py-3 hover:bg-ink-50 transition-colors text-sm">
            Lacak Status Pesanan
        </a>

        <a href="{{ url('/') }}" class="block text-xs text-ink-400 hover:text-ink-700 py-2">
            Kembali ke Beranda
        </a>
    </div>

    {{-- Info pembayaran --}}
    <div class="mt-6 bg-yellow-50 border border-yellow-200 p-4 text-left text-xs text-yellow-800 fade-up fade-up-3">
        <div class="font-medium mb-1">Selesaikan pembayaran sebelum pesanan diproses</div>
        <div>Pesanan akan otomatis diproses setelah pembayaran dikonfirmasi oleh sistem Midtrans.</div>
    </div>
</div>

{{-- ================================================================
     INVOICE ELEMENT (tersembunyi, hanya untuk di-capture html2canvas)
     ================================================================ --}}
<div id="invoice-card"
     style="position:fixed; left:-9999px; top:0; width:600px; background:#fff; font-family:Arial,sans-serif;">

    {{-- Header --}}
    <div style="background:#0f0f0f; padding:28px 32px; display:flex; align-items:center; justify-content:space-between;">
        <div style="display:flex; align-items:center; gap:12px;">
            <div style="width:44px; height:44px; background:#f97316; display:flex; align-items:center;
                        justify-content:center; color:#fff; font-size:16px; font-weight:800;">DP</div>
            <div>
                <div style="color:#fff; font-size:16px; font-weight:700;">{{ config('printing.shop_name', 'Digital Printing') }}</div>
                <div style="color:#a3a3a3; font-size:11px;">{{ config('printing.shop_address', '') }}</div>
            </div>
        </div>
        <div style="text-align:right;">
            <div style="color:#f97316; font-size:20px; font-weight:800; letter-spacing:2px;">INVOICE</div>
            <div style="color:#737373; font-size:10px; margin-top:2px;">{{ now()->format('d M Y') }}</div>
        </div>
    </div>

    {{-- Order Number Banner --}}
    <div style="background:#f97316; padding:12px 32px; display:flex; align-items:center; justify-content:space-between;">
        <div style="color:#fff; font-size:18px; font-weight :600 text-transform:uppercase; letter-spacing:1px;">Nomor Pesanan : {{ $order->order_number }}</div>
    </div>

    {{-- Customer Info --}}
    <div style="padding:24px 32px; border-bottom:1px solid #e8e8e8;">
        <div style="font-size:10px; color:#737373; text-transform:uppercase; letter-spacing:1px; margin-bottom:12px;">
            Informasi Pemesan
        </div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
            <div>
                <div style="font-size:10px; color:#a3a3a3; margin-bottom:2px;">Nama</div>
                <div style="font-size:13px; font-weight:600; color:#0f0f0f;">{{ $order->customer_name }}</div>
            </div>
            <div>
                <div style="font-size:10px; color:#a3a3a3; margin-bottom:2px;">No. WhatsApp</div>
                <div style="font-size:13px; font-weight:600; color:#0f0f0f;">{{ $order->customer_phone }}</div>
            </div>
            <div>
                <div style="font-size:10px; color:#a3a3a3; margin-bottom:2px;">Tanggal Pesan</div>
                <div style="font-size:13px; font-weight:600; color:#0f0f0f;">{{ $order->created_at->format('d M Y, H:i') }}</div>
            </div>
            <div>
                <div style="font-size:10px; color:#a3a3a3; margin-bottom:2px;">Metode Pengambilan</div>
                <div style="font-size:13px; font-weight:600; color:#0f0f0f;">
                    {{ $order->delivery_type === 'pickup' ? 'Ambil di Toko' : 'Delivery' }}
                </div>
            </div>
            @if($order->delivery_address)
            <div style="grid-column:span 2;">
                <div style="font-size:10px; color:#a3a3a3; margin-bottom:2px;">Alamat Pengiriman</div>
                <div style="font-size:13px; color:#0f0f0f;">{{ $order->delivery_address }}</div>
            </div>
            @endif
        </div>
    </div>

    {{-- Item Table --}}
    <div style="padding:24px 32px; border-bottom:1px solid #e8e8e8;">
        <div style="font-size:10px; color:#737373; text-transform:uppercase; letter-spacing:1px; margin-bottom:12px;">
            Detail Pesanan
        </div>
        <table style="width:100%; border-collapse:collapse; font-size:12px;">
            <thead>
                <tr style="background:#0f0f0f; color:#fff;">
                    <th style="padding:8px 10px; text-align:left; font-size:10px; text-transform:uppercase;">Produk</th>
                    <th style="padding:8px 10px; text-align:center; font-size:10px; text-transform:uppercase;">Qty</th>
                    <th style="padding:8px 10px; text-align:right; font-size:10px; text-transform:uppercase;">Harga</th>
                    <th style="padding:8px 10px; text-align:right; font-size:10px; text-transform:uppercase;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr style="border-bottom:1px solid #f5f5f5;">
                    <td style="padding:10px; color:#0f0f0f;">
                        <div style="font-weight:600;">{{ $item->product_name }}</div>
                        @if($item->finishing && $item->finishing !== 'tanpa_laminasi')
                        <div style="font-size:10px; color:#737373;">{{ str_replace('_',' ', $item->finishing) }}</div>
                        @endif
                        @if($item->width && $item->height)
                        <div style="font-size:10px; color:#737373;">{{ $item->width }} x {{ $item->height }} cm</div>
                        @endif
                        @if($item->notes)
                        <div style="font-size:10px; color:#737373; font-style:italic;">{{ $item->notes }}</div>
                        @endif
                    </td>
                    <td style="padding:10px; text-align:center; color:#0f0f0f;">{{ $item->quantity }}</td>
                    <td style="padding:10px; text-align:right; color:#0f0f0f;">
                        Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                    </td>
                    <td style="padding:10px; text-align:right; font-weight:600; color:#0f0f0f;">
                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Total --}}
    <div style="padding:20px 32px; border-bottom:1px solid #e8e8e8;">
        <div style="display:flex; justify-content:space-between; align-items:center;
                    font-size:11px; color:#737373; margin-bottom:6px;">
            <span>Subtotal Produk</span>
            <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
        </div>
        @if($order->delivery_type === 'delivery')
        <div style="display:flex; justify-content:space-between; align-items:center;
                    font-size:11px; color:#737373; margin-bottom:6px;">
            <span>Ongkos Kirim</span>
            <span>Rp 4.000</span>
        </div>
        @endif
        <div style="display:flex; justify-content:space-between; align-items:center;
                    border-top:2px solid #0f0f0f; margin-top:10px; padding-top:10px;">
            <span style="font-size:14px; font-weight:700; color:#0f0f0f;">TOTAL</span>
            <span style="font-size:20px; font-weight:800; color:#f97316;">
                Rp {{ number_format($order->total_price + ($order->delivery_type === 'delivery' ? 4000 : 0), 0, ',', '.') }}
            </span>
        </div>
    </div>

    {{-- Status & Catatan --}}
    <div style="padding:20px 32px; border-bottom:1px solid #e8e8e8; display:flex; gap:24px;">
        <div style="flex:1;">
            <div style="font-size:10px; color:#a3a3a3; margin-bottom:4px;">Status Pesanan</div>
            <div style="display:inline-block; background:#fef9c3; color:#854d0e;
                        font-size:11px; font-weight:600; padding:3px 10px; border-radius:4px;">
                Menunggu Pembayaran
            </div>
        </div>
        @if($order->deadline)
        <div style="flex:1;">
            <div style="font-size:10px; color:#a3a3a3; margin-bottom:4px;">Target Selesai</div>
            <div style="font-size:12px; font-weight:600; color:#0f0f0f;">
                {{ $order->deadline->format('d M Y') }}
            </div>
        </div>
        @endif
        @if($order->notes)
        <div style="flex:2;">
            <div style="font-size:10px; color:#a3a3a3; margin-bottom:4px;">Catatan</div>
            <div style="font-size:11px; color:#404040; font-style:italic;">{{ $order->notes }}</div>
        </div>
        @endif
    </div>

    {{-- Footer --}}
    <div style="background:#f5f5f5; padding:16px 32px; display:flex; justify-content:space-between; align-items:center;">
        <div style="font-size:10px; color:#737373;">
            <div>{{ config('printing.shop_name', 'Digital Printing') }}</div>
            <div>WA: {{ config('printing.shop_phone', '') }}</div>
        </div>
        <div style="text-align:center;">
            <div style="font-size:9px; color:#a3a3a3;">Gunakan nomor ini untuk lacak pesanan</div>
            <div style="font-size:16px; font-weight:800; color:#f97316; letter-spacing:2px;">
                {{ $order->order_number }}
            </div>
        </div>
        <div style="text-align:right; font-size:10px; color:#737373;">
            <div>Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
            <div style="color:#a3a3a3;">Dokumen ini tidak memerlukan tanda tangan</div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
{{-- html2canvas untuk convert HTML ke gambar --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<script>
// ── Copy nomor pesanan ────────────────────────────────────────
function copyOrderNumber() {
    navigator.clipboard.writeText('{{ $order->order_number }}').then(() => {
        const btn = document.getElementById('copy-btn');
        btn.textContent = 'Tersalin!';
        btn.classList.add('text-green-400', 'border-green-600');
        setTimeout(() => {
            btn.textContent = 'Salin Nomor';
            btn.classList.remove('text-green-400', 'border-green-600');
        }, 2000);
    });
}

// ── Download Invoice sebagai gambar ───────────────────────────
async function downloadInvoice() {
    const btn      = document.getElementById('download-btn');
    const iconEl   = document.getElementById('download-icon');
    const textEl   = document.getElementById('download-text');
    const invoice  = document.getElementById('invoice-card');

    // Loading state
    btn.disabled   = true;
    iconEl.innerHTML = '<svg style="width:16px;height:16px;display:inline;animation:spin .8s linear infinite" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10" stroke-opacity=".25"/><path d="M12 2a10 10 0 0 1 10 10" /></svg>';
    textEl.textContent = 'Menyiapkan invoice...';

    try {
        // Pastikan invoice-card terlihat sementara untuk di-render
        invoice.style.left   = '-9999px';
        invoice.style.top    = '0';
        invoice.style.display = 'block';

        const canvas = await html2canvas(invoice, {
            scale:           2,          // retina quality
            useCORS:         true,
            backgroundColor: '#ffffff',
            logging:         false,
            width:           600,
            windowWidth:     600,
        });

        // Convert ke PNG dan trigger download
        const link      = document.createElement('a');
        link.download   = 'invoice-{{ $order->order_number }}.png';
        link.href       = canvas.toDataURL('image/png');
        link.click();

        // Reset tombol
        iconEl.innerHTML  = '&#8659;';
        textEl.textContent = 'Invoice Diunduh!';
        btn.classList.add('bg-green-700');
        btn.disabled = false;

        setTimeout(() => {
            iconEl.innerHTML   = '&#8659;';
            textEl.textContent = 'Download Invoice';
            btn.classList.remove('bg-green-700');
        }, 3000);

    } catch (err) {
        console.error('Invoice error:', err);
        iconEl.innerHTML   = '&#10005;';
        textEl.textContent = 'Gagal, coba lagi';
        btn.disabled = false;
        setTimeout(() => {
            iconEl.innerHTML   = '&#8659;';
            textEl.textContent = 'Download Invoice';
        }, 3000);
    }
}

// CSS spin animation untuk loading icon
const style = document.createElement('style');
style.textContent = '@keyframes spin { to { transform: rotate(360deg); } }';
document.head.appendChild(style);
</script>
@endpush
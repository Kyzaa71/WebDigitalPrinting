@extends('layouts.admin')
@section('title', 'Detail Pesanan ' . $order->order_number)
@section('page-title', $order->order_number)
@section('page-subtitle', 'Detail & manajemen pesanan')

@section('content')

<div class="grid lg:grid-cols-3 gap-4">

    {{-- ── Main: Info & Items ───────────────────────────────── --}}
    <div class="lg:col-span-2 space-y-4">

        {{-- Customer Info --}}
        <div class="bg-white border border-ink-100 p-5 fade-up">
            <h2 class="font-display font-600 text-sm text-ink-900 mb-4 pb-3 border-b border-ink-100">Informasi Customer</h2>
            <div class="grid sm:grid-cols-3 gap-4 text-sm">
                <div>
                    <div class="text-xs text-ink-400 uppercase tracking-wide mb-1">Nama</div>
                    <div class="font-medium text-ink-900">{{ $order->customer_name }}</div>
                </div>
                <div>
                    <div class="text-xs text-ink-400 uppercase tracking-wide mb-1">WhatsApp</div>
                    <div class="font-medium text-ink-900">
                        <a href="{{ $order->whatsappLink('Halo '.$order->customer_name.'!') }}"
                           target="_blank" class="text-green-600 hover:underline">
                            {{ $order->customer_phone }}
                        </a>
                    </div>
                </div>
                <div>
                    <div class="text-xs text-ink-400 uppercase tracking-wide mb-1">Pengiriman</div>
                    <div class="font-medium text-ink-900">
                        {{ $order->delivery_type === 'pickup' ? '🏪 Ambil di Toko' : '📦 Delivery' }}
                    </div>
                </div>
                @if($order->delivery_address)
                <div class="sm:col-span-3">
                    <div class="text-xs text-ink-400 uppercase tracking-wide mb-1">Alamat Pengiriman</div>
                    <div class="text-ink-700">{{ $order->delivery_address }}</div>
                </div>
                @endif
                @if($order->notes)
                <div class="sm:col-span-3">
                    <div class="text-xs text-ink-400 uppercase tracking-wide mb-1">Catatan Customer</div>
                    <div class="text-ink-700 bg-ink-50 px-3 py-2 text-sm italic">{{ $order->notes }}</div>
                </div>
                @endif
            </div>
        </div>

        {{-- Order Items --}}
        <div class="bg-white border border-ink-100 p-5 fade-up fade-up-1">
            <h2 class="font-display font-600 text-sm text-ink-900 mb-4 pb-3 border-b border-ink-100">Item Pesanan</h2>
            <div class="space-y-3">
                @foreach($order->items as $item)
                <div class="flex items-start justify-between gap-4 py-2 border-b border-ink-50 last:border-0">
                    <div class="flex-1">
                        <div class="font-medium text-ink-900 text-sm">{{ $item->product_name }}</div>
                        <div class="text-xs text-ink-400 mt-0.5">
                            {{ $item->quantity }}× @ Rp {{ number_format($item->unit_price,0,',','.') }}
                            @if($item->width && $item->height)
                                · Ukuran: {{ $item->width }}×{{ $item->height }} cm
                            @endif
                            @if($item->finishing !== 'tanpa_laminasi')
                                · {{ str_replace('_',' ', ucfirst($item->finishing)) }}
                            @endif
                        </div>
                        @if($item->notes)
                            <div class="text-xs text-ink-500 mt-1 italic">{{ $item->notes }}</div>
                        @endif
                    </div>
                    <div class="text-sm font-medium text-ink-900 shrink-0">
                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                    </div>
                </div>
                @endforeach
                <div class="flex justify-between pt-1">
                    <span class="font-display font-600 text-ink-900">Total</span>
                    <span class="font-display font-700 text-ink-900 text-lg">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Design Files --}}
        <div class="bg-white border border-ink-100 p-5 fade-up fade-up-2">
            <h2 class="font-display font-600 text-sm text-ink-900 mb-4 pb-3 border-b border-ink-100">File Desain</h2>
            @forelse($order->designFiles as $file)
            <div class="flex items-center justify-between py-3 border-b border-ink-50 last:border-0">
                <div class="flex items-center gap-3">
                    <span class="text-xl">📄</span>
                    <div>
                        <div class="text-sm font-medium text-ink-900">{{ $file->original_name }}</div>
                        <div class="text-xs text-ink-400">{{ $file->file_size_human }}</div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs px-2 py-0.5 font-medium
                        {{ match($file->status) {
                            'approved' => 'bg-green-100 text-green-700',
                            'revision' => 'bg-yellow-100 text-yellow-700',
                            'rejected' => 'bg-red-100 text-red-700',
                            default    => 'bg-blue-100 text-blue-700',
                        } }}">
                        {{ ucfirst($file->status) }}
                    </span>
                    <a href="{{ $file->file_url }}" target="_blank"
                       class="text-xs text-press hover:underline">Download</a>
                    {{-- Review form --}}
                    @if($file->status === 'uploaded')
                    <form action="{{ route('admin.files.review', $file) }}" method="POST" class="flex gap-1">
                        @csrf @method('PATCH')
                        <button name="status" value="approved" class="text-xs bg-green-600 text-white px-2 py-1 hover:bg-green-700">✓ Approve</button>
                        <button name="status" value="revision" class="text-xs bg-yellow-500 text-white px-2 py-1 hover:bg-yellow-600">Revisi</button>
                    </form>
                    @endif
                </div>
            </div>
            @if($file->reviewer_notes)
            <div class="ml-10 mt-1 text-xs text-ink-500 italic bg-ink-50 px-3 py-1.5">
                Catatan: {{ $file->reviewer_notes }}
            </div>
            @endif
            @empty
            <p class="text-sm text-ink-400 text-center py-4">Belum ada file desain yang di-upload.</p>
            @endforelse
        </div>

        {{-- Status History --}}
        <div class="bg-white border border-ink-100 p-5 fade-up fade-up-3">
            <h2 class="font-display font-600 text-sm text-ink-900 mb-4 pb-3 border-b border-ink-100">Riwayat Status</h2>
            <div class="space-y-3">
                @foreach($order->statusHistories->sortByDesc('created_at') as $history)
                <div class="flex gap-3 text-sm">
                    <div class="w-2 h-2 bg-ink-900 rounded-full mt-1.5 shrink-0"></div>
                    <div>
                        <span class="font-medium text-ink-900">{{ ucfirst($history->to_status) }}</span>
                        @if($history->from_status)
                            <span class="text-ink-400 text-xs"> ← {{ $history->from_status }}</span>
                        @endif
                        <div class="text-xs text-ink-400">
                            {{ $history->created_at->format('d M Y, H:i') }}
                            @if($history->changedBy) · oleh {{ $history->changedBy->name }} @endif
                        </div>
                        @if($history->notes)
                            <div class="text-xs text-ink-500 mt-0.5 italic">{{ $history->notes }}</div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ── Sidebar: Actions ──────────────────────────────────── --}}
    <div class="space-y-4">

        {{-- Current Status --}}
        <div class="bg-white border border-ink-100 p-5 fade-up">
            <div class="text-xs text-ink-400 uppercase tracking-wide mb-2">Status Saat Ini</div>
            <x-status-badge :status="$order->status" />
            <div class="text-xs text-ink-400 mt-2">Dibuat {{ $order->created_at->format('d M Y, H:i') }}</div>
            @if($order->deadline)
            <div class="text-xs mt-1 {{ $order->deadline->isPast() ? 'text-red-500' : 'text-ink-400' }}">
                Deadline: {{ $order->deadline->format('d M Y') }}
                @if($order->deadline->isPast()) <span>(Lewat!)</span> @endif
            </div>
            @endif
        </div>

        {{-- Update Status --}}
        @if(!in_array($order->status, ['completed', 'cancelled']))
        <div class="bg-white border border-ink-100 p-5 fade-up fade-up-1">
            <h3 class="font-display font-600 text-sm text-ink-900 mb-4">Update Status</h3>
            <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                @csrf @method('PATCH')
                <select name="status" class="w-full border border-ink-200 px-3 py-2 text-sm focus:outline-none focus:border-ink-900 bg-white mb-3">
                    @foreach(['pending','confirmed','processing','printed','shipped','completed','cancelled'] as $s)
                        <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>
                            {{ ucfirst($s) }}
                        </option>
                    @endforeach
                </select>
                <textarea name="notes" rows="2" placeholder="Catatan perubahan status (opsional)"
                          class="w-full border border-ink-200 px-3 py-2 text-sm focus:outline-none focus:border-ink-900 mb-3"></textarea>
                <button type="submit"
                        class="w-full bg-ink-900 text-white text-sm font-medium py-2 hover:bg-ink-800 transition-colors">
                    Simpan Status
                </button>
            </form>
        </div>
        @endif

        {{-- Assign Operator --}}
        @if(auth()->user()->isAdmin())
        <div class="bg-white border border-ink-100 p-5 fade-up fade-up-2">
            <h3 class="font-display font-600 text-sm text-ink-900 mb-3">Assign Operator</h3>
            <form action="{{ route('admin.orders.assignOperator', $order) }}" method="POST">
                @csrf @method('PATCH')
                <select name="operator_id" class="w-full border border-ink-200 px-3 py-2 text-sm focus:outline-none focus:border-ink-900 bg-white mb-3">
                    <option value="">-- Pilih Operator --</option>
                    @foreach($operators as $operator)
                        <option value="{{ $operator->id }}" {{ $order->operator_id === $operator->id ? 'selected' : '' }}>
                            {{ $operator->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="w-full border border-ink-200 text-sm py-2 hover:bg-ink-50 transition-colors">
                    Assign
                </button>
            </form>
        </div>
        @endif

        {{-- Send WhatsApp --}}
        <div class="bg-green-50 border border-green-200 p-5 fade-up fade-up-2">
            <h3 class="font-display font-600 text-sm text-green-900 mb-3">Kirim Notifikasi WA</h3>
            <p class="text-xs text-green-700 mb-3">Klik tombol di bawah untuk membuka WhatsApp Web dengan pesan otomatis ke customer.</p>
            <a href="{{ $order->whatsappLink($order->whatsappStatusMessage()) }}"
               target="_blank"
               class="block w-full bg-green-600 text-white text-center text-sm font-medium py-2 hover:bg-green-700 transition-colors">
                📱 Kirim WA ke Customer
            </a>
        </div>

        {{-- Payment --}}
        @if($order->payment)
        <div class="bg-white border border-ink-100 p-5 fade-up fade-up-3">
            <h3 class="font-display font-600 text-sm text-ink-900 mb-3">Pembayaran</h3>
            <div class="text-sm space-y-1.5">
                <div class="flex justify-between">
                    <span class="text-ink-400">Metode</span>
                    <span class="font-medium">{{ ucfirst(str_replace('_',' ',$order->payment->payment_method)) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-ink-400">Status</span>
                    <span class="font-medium {{ $order->payment->status === 'verified' ? 'text-green-600' : 'text-yellow-600' }}">
                        {{ ucfirst($order->payment->status) }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-ink-400">Jumlah</span>
                    <span class="font-medium">Rp {{ number_format($order->payment->amount,0,',','.') }}</span>
                </div>
            </div>
            @if($order->payment->status === 'pending')
            <div class="mt-3 pt-3 border-t border-ink-100 flex gap-2">
                <form action="{{ route('admin.payments.verify', $order->payment) }}" method="POST" class="flex-1">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="verified">
                    <button class="w-full bg-green-600 text-white text-xs py-1.5 hover:bg-green-700">✓ Verifikasi</button>
                </form>
                <form action="{{ route('admin.payments.verify', $order->payment) }}" method="POST" class="flex-1">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="failed">
                    <button class="w-full bg-red-600 text-white text-xs py-1.5 hover:bg-red-700">✕ Tolak</button>
                </form>
            </div>
            @endif
            @if($order->payment->proof_path)
            <a href="{{ Storage::url($order->payment->proof_path) }}" target="_blank"
               class="block mt-2 text-xs text-center text-press hover:underline">
                Lihat Bukti Transfer →
            </a>
            @endif
        </div>
        @endif

        {{-- Back --}}
        <a href="{{ route('admin.orders.index') }}" class="block text-center text-xs text-ink-400 hover:text-ink-700 py-2">
            ← Kembali ke Daftar Pesanan
        </a>
    </div>
</div>

@endsection
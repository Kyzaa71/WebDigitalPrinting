@extends('layouts.app')
@section('title', 'ALL Printing Tawangargo — Cetak Cepat & Berkualitas')

@section('content')

{{-- ── Hero ──────────────────────────────────────────────────── --}}
<section class="bg-ink-900 text-white overflow-hidden relative">
    {{-- Decorative grid --}}
    <div class="absolute inset-0 opacity-5"
         style="background-image: linear-gradient(#fff 1px,transparent 1px), linear-gradient(90deg,#fff 1px,transparent 1px); background-size: 48px 48px;">
    </div>
    {{-- Orange accent bar --}}
    <div class="absolute top-0 left-0 right-0 h-1 bg-press"></div>

    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 py-20 md:py-28 grid md:grid-cols-2 gap-12 items-center">
        <div>
            <div class="inline-block text-xs font-medium tracking-widest uppercase bg-press text-white px-3 py-1 mb-6 fade-up fade-up-1">
                ✦ Layanan ALL Printing Tawangargo
            </div>
            <h1 class="font-display text-5xl md:text-6xl font-800 leading-[1.05] mb-6 fade-up fade-up-2">
                Cetak<br>
                <span class="text-press">Cepat</span>,<br>
                Hasil Prima.
            </h1>
            <p class="text-ink-200 text-lg leading-relaxed mb-8 fade-up fade-up-3">
                Pesan online tanpa perlu datang. Upload desain, pilih produk, kami kerjakan — selesai tepat waktu.
            </p>
            <div class="flex flex-wrap gap-3 fade-up fade-up-3">
                <a href="{{ route('orders.create') }}"
                   class="btn-press bg-press text-white font-display font-600 px-6 py-3 text-sm shadow-[4px_4px_0px_#c2410c] hover:shadow-[2px_2px_0px_#c2410c] transition-all">
                    Pesan Sekarang →
                </a>
                <a href="{{ route('tracking.index') }}"
                   class="btn-press border border-ink-200 text-ink-200 font-medium px-6 py-3 text-sm hover:bg-ink-800 transition-all">
                    Lacak Pesanan
                </a>
            </div>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 gap-4">
            @foreach([
                ['500+', 'Pesanan\nSelesai'],
                ['48 Jam', 'Waktu\nPengerjaan'],
                ['15+', 'Jenis\nProduk'],
                ['4.9★', 'Rating\nCustomer'],
            ] as $stat)
            <div class="border border-ink-700 p-5 hover:border-press transition-colors">
                <div class="font-display text-3xl font-800 text-white mb-1">{{ $stat[0] }}</div>
                <div class="text-ink-400 text-xs leading-relaxed">{!! nl2br(e($stat[1])) !!}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── Products ─────────────────────────────────────────────── --}}
<section class="max-w-6xl mx-auto px-4 sm:px-6 py-16">
    <div class="flex items-end justify-between mb-8">
        <div>
            <div class="text-press text-xs font-medium uppercase tracking-widest mb-2">Katalog</div>
            <h2 class="font-display text-3xl font-700 text-ink-900">Produk Unggulan</h2>
        </div>
        <a href="{{ route('products.index') }}" class="text-sm text-ink-500 hover:text-ink-900 underline underline-offset-4">Lihat semua →</a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach($products as $product)
        <a href="{{ route('orders.create', ['product' => $product->id]) }}"
           class="group border border-ink-100 bg-white hover:border-press transition-all p-5">
            {{-- Category icon placeholder --}}
            <div class="w-10 h-10 bg-ink-50 flex items-center justify-center text-2xl mb-3 group-hover:bg-press group-hover:text-white transition-all">
                <div class="mb-3 overflow-hidden rounded">
                    <img src="{{ $product->image 
                        ? asset('storage/' . $product->image) 
                        : asset('images/no-image.png') }}"
                        alt="{{ $product->name }}"
                        class="w-50 h-50 object-containt group-hover:scale-105 transition duration-300">
                </div>
            </div>
            <div class="font-display font-600 text-ink-900 text-sm mb-1 group-hover:text-press transition-colors">
                {{ $product->name }}
            </div>
            <div class="text-xs text-ink-500 mb-2">
                Min. {{ number_format($product->min_order) }} {{ $product->unit }}
            </div>
            <div class="text-sm font-600 text-ink-900">
                Rp {{ number_format($product->price, 0, ',', '.') }}
                <span class="font-normal text-ink-400 text-xs">/ {{ $product->unit }}</span>
            </div>
        </a>
        @endforeach
    </div>
</section>

{{-- ── How it works ─────────────────────────────────────────── --}}
<section class="bg-white border-y border-ink-100 py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-12">
            <div class="text-press text-xs font-medium uppercase tracking-widest mb-2">Cara Pesan</div>
            <h2 class="font-display text-3xl font-700 text-ink-900">Mudah, Cepat, Praktis</h2>
        </div>
        <div class="grid md:grid-cols-4 gap-0">
            @foreach([
                ['01', 'Pilih Produk',     'Pilih jenis cetak yang kamu butuhkan dari katalog kami.'],
                ['02', 'Isi Data & Order', 'Masukkan nama, nomor WA, dan detail pesanan — tanpa perlu daftar akun.'],
                ['03', 'Upload Desain',    'Upload file desain (PDF/PNG/AI). Tim kami akan review sebelum cetak.'],
                ['04', 'Bayar & Tunggu',   'Konfirmasi pembayaran, kami proses & kirim atau siap diambil.'],
            ] as $step)
            <div class="relative border border-ink-100 p-6 {{ !$loop->last ? 'border-r-0' : '' }}">
                <div class="font-display text-5xl font-800 text-ink-100 mb-3 leading-none">{{ $step[0] }}</div>
                <h3 class="font-display font-700 text-ink-900 mb-2">{{ $step[1] }}</h3>
                <p class="text-ink-500 text-sm leading-relaxed">{{ $step[2] }}</p>
                @if(!$loop->last)
                    <div class="hidden md:block absolute top-1/2 -right-3 text-press text-xl z-10">→</div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── Tracking CTA ─────────────────────────────────────────── --}}
<section class="max-w-6xl mx-auto px-4 sm:px-6 py-16">
    <div class="bg-ink-900 text-white p-8 md:p-12 flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
            <h2 class="font-display text-2xl font-700 mb-2">Sudah Punya Nomor Pesanan?</h2>
            <p class="text-ink-300 text-sm">Lacak status cetak pesananmu secara real-time kapanpun, di manapun.</p>
        </div>
        <a href="{{ route('tracking.index') }}"
           class="btn-press shrink-0 bg-press text-white font-display font-600 px-6 py-3 text-sm shadow-[4px_4px_0px_#c2410c] hover:shadow-[2px_2px_0px_#c2410c] transition-all">
            Lacak Pesanan →
        </a>
    </div>
</section>

@endsection

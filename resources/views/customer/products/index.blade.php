@extends('layouts.app')
@section('title', 'Katalog Produk')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-10">

    {{-- Header --}}
    <div class="mb-8 fade-up">
        <div class="text-press text-xs font-medium uppercase tracking-widest mb-1">Katalog</div>
        <h1 class="font-display text-3xl font-700 text-ink-900">Semua Produk</h1>
        <p class="text-ink-500 text-sm mt-1">Pilih produk yang sesuai kebutuhan cetak Anda.</p>
    </div>

    {{-- Filter Kategori --}}
    <div class="flex flex-wrap gap-2 mb-8 fade-up fade-up-1">
        <a href="{{ route('products.index') }}"
           class="text-xs px-3 py-1.5 border {{ !request('category') ? 'bg-ink-900 text-white border-ink-900' : 'border-ink-200 text-ink-600 hover:border-ink-900' }} transition-colors">
            Semua
        </a>
        @foreach($categories as $cat)
        <a href="{{ route('products.index', ['category' => $cat]) }}"
           class="text-xs px-3 py-1.5 border {{ request('category') === $cat ? 'bg-ink-900 text-white border-ink-900' : 'border-ink-200 text-ink-600 hover:border-ink-900' }} transition-colors">
            {{ str_replace('_', ' ', ucfirst($cat)) }}
        </a>
        @endforeach
    </div>

    {{-- Grid Produk --}}
    @forelse($products as $category => $items)
    <div class="mb-10 fade-up fade-up-2">
        <h2 class="font-display font-600 text-ink-900 text-sm uppercase tracking-widest mb-4 pb-2 border-b border-ink-100">
            {{ str_replace('_', ' ', ucfirst($category)) }}
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($items as $product)
            <a href="{{ route('products.show', $product) }}"
               class="group border border-ink-100 bg-white hover:border-press transition-all p-5">
                <div class="mb-3 overflow-hidden rounded">
                    <img src="{{ $product->image 
                        ? asset('storage/' . $product->image) 
                        : asset('images/no-image.png') }}"
                        alt="{{ $product->name }}"
                        class="w-50 h-50 object-containt group-hover:scale-105 transition duration-300">
                </div>
                <div class="font-display font-600 text-sm text-ink-900 mb-1 group-hover:text-press transition-colors">
                    {{ $product->name }}
                </div>
                <div class="text-xs text-ink-500 mb-2">Min. {{ number_format($product->min_order) }} {{ $product->unit }}</div>
                <div class="text-sm font-600 text-ink-900">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                    <span class="font-normal text-ink-400 text-xs">/ {{ $product->unit }}</span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @empty
    <div class="text-center py-16 text-ink-400">
        <div class="text-4xl mb-3">🖨</div>
        <div class="font-medium">Tidak ada produk ditemukan.</div>
    </div>
    @endforelse

    {{-- CTA --}}
    <div class="mt-10 bg-ink-900 text-white p-8 text-center fade-up">
        <h2 class="font-display text-xl font-700 mb-2">Siap Memesan?</h2>
        <p class="text-ink-300 text-sm mb-4">Tidak perlu daftar akun. Isi data, upload desain, dan kami kerjakan.</p>
        <a href="{{ route('orders.create') }}"
           class="inline-block bg-press text-white font-display font-600 px-6 py-3 text-sm
                  shadow-[4px_4px_0px_#c2410c] hover:shadow-[2px_2px_0px_#c2410c] transition-all">
            Pesan Sekarang →
        </a>
    </div>
</div>
@endsection

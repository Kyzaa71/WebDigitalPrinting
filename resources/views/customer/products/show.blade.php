@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-10">

    {{-- Breadcrumb --}}
    <div class="text-xs text-ink-400 mb-6 fade-up">
        <a href="{{ route('products.index') }}" class="hover:text-ink-700">Produk</a>
        <span class="mx-2">/</span>
        <span>{{ $product->name }}</span>
    </div>

    <div class="grid md:grid-cols-2 gap-8">

        {{-- Kiri: Info Produk --}}
        <div class="fade-up">
            <div class="bg-ink-50 border border-ink-100 p-12 text-center mb-4">
                <div class="mb-3 overflow-hidden rounded">
                    <img src="{{ $product->image 
                        ? asset('storage/' . $product->image) 
                        : asset('images/no-image.png') }}"
                        alt="{{ $product->name }}"
                        class="w-full h-full object-containt group-hover:scale-105 transition duration-300">
                </div>
            </div>

            <div class="bg-white border border-ink-100 p-4 space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-ink-400">Kategori</span>
                    <span class="font-medium">{{ str_replace('_', ' ', ucfirst($product->category)) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-ink-400">Harga</span>
                    <span class="font-display font-700 text-ink-900">
                        Rp {{ number_format($product->price, 0, ',', '.') }} / {{ $product->unit }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-ink-400">Min. Order</span>
                    <span class="font-medium">{{ number_format($product->min_order) }} {{ $product->unit }}</span>
                </div>
                @if($product->notes)
                <div class="pt-2 border-t border-ink-50">
                    <div class="text-ink-400 text-xs mb-1">Catatan</div>
                    <div class="text-ink-600 text-xs">{{ $product->notes }}</div>
                </div>
                @endif
            </div>
        </div>

        {{-- Kanan: Detail & CTA --}}
        <div class="fade-up fade-up-1">
            <div class="text-press text-xs uppercase tracking-widest mb-1">
                {{ str_replace('_', ' ', ucfirst($product->category)) }}
            </div>
            <h1 class="font-display text-2xl font-700 text-ink-900 mb-3">{{ $product->name }}</h1>

            @if($product->description)
            <p class="text-ink-600 text-sm leading-relaxed mb-6">{{ $product->description }}</p>
            @endif

            <div class="bg-ink-900 text-white p-5 mb-4">
                <div class="text-ink-400 text-xs mb-1">Harga mulai dari</div>
                <div class="font-display text-2xl font-700 text-white">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </div>
                <div class="text-ink-400 text-xs">per {{ $product->unit }}, min. {{ number_format($product->min_order) }} {{ $product->unit }}</div>
            </div>

            <a href="{{ route('orders.create', ['product' => $product->id]) }}"
               class="btn-press block w-full text-center bg-press text-white font-display font-600 py-3.5 text-sm
                      shadow-[4px_4px_0px_#c2410c] hover:shadow-[2px_2px_0px_#c2410c] transition-all mb-3">
                Pesan Produk Ini →
            </a>

            <a href="{{ route('products.index') }}"
               class="block text-center text-xs text-ink-400 hover:text-ink-700 py-2">
                Lihat Produk Lainnya
            </a>
        </div>
    </div>
</div>
@endsection

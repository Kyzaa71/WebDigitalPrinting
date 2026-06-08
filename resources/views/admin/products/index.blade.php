@extends('layouts.admin')
@section('title', 'Produk')
@section('page-title', 'Produk')
@section('page-subtitle', 'Kelola katalog produk digital printing')

@section('content')

<div class="flex justify-end mb-4 fade-up">
    <a href="{{ route('admin.products.create') }}"
       class="bg-ink-900 text-white text-sm font-medium px-4 py-2 hover:bg-ink-800 transition-colors">
        + Tambah Produk
    </a>
</div>

<div class="bg-white border border-ink-100 fade-up fade-up-1">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-ink-100 bg-ink-50">
                    <th class="text-left text-xs font-medium text-ink-500 uppercase tracking-wide px-4 py-3">Produk</th>
                    <th class="text-left text-xs font-medium text-ink-500 uppercase tracking-wide px-4 py-3">Kategori</th>
                    <th class="text-left text-xs font-medium text-ink-500 uppercase tracking-wide px-4 py-3">Harga</th>
                    <th class="text-left text-xs font-medium text-ink-500 uppercase tracking-wide px-4 py-3">Min. Order</th>
                    <th class="text-left text-xs font-medium text-ink-500 uppercase tracking-wide px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ink-50">
                @forelse($products as $product)
                <tr class="hover:bg-ink-50 transition-colors {{ $product->deleted_at ? 'opacity-50' : '' }}">
                    <td class="px-4 py-3">
                        <div class="font-medium text-ink-900">{{ $product->name }}</div>
                        @if($product->notes)
                            <div class="text-xs text-ink-400 truncate max-w-xs">{{ $product->notes }}</div>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <span class="text-xs bg-ink-100 text-ink-700 px-2 py-0.5">
                            {{ str_replace('_', ' ', ucfirst($product->category)) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 font-medium text-ink-900">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                        <span class="text-xs font-normal text-ink-400">/ {{ $product->unit }}</span>
                    </td>
                    <td class="px-4 py-3 text-ink-600">
                        {{ number_format($product->min_order) }} {{ $product->unit }}
                    </td>
                    <td class="px-4 py-3">
                        @if($product->deleted_at)
                            <span class="text-xs bg-red-100 text-red-700 px-2 py-0.5">Dinonaktifkan</span>
                        @elseif($product->is_available)
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5">Tersedia</span>
                        @else
                            <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-0.5">Tidak Tersedia</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            @if($product->deleted_at)
                                <form action="{{ route('admin.products.restore', $product->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="text-xs text-green-600 hover:underline">Pulihkan</button>
                                </form>
                            @else
                                <a href="{{ route('admin.products.edit', $product) }}"
                                   class="text-xs text-press hover:underline">Edit</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                      onsubmit="return confirm('Nonaktifkan produk ini?')">
                                    @csrf @method('DELETE')
                                    <button class="text-xs text-red-500 hover:underline">Nonaktifkan</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-12 text-center text-ink-400 text-sm">Belum ada produk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
    <div class="px-4 py-3 border-t border-ink-100">{{ $products->links() }}</div>
    @endif
</div>

@endsection

@extends('layouts.admin')
@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')
@section('page-subtitle', $product->name)

@section('content')
<div class="max-w-2xl">
    @if($errors->any())
        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data"
          class="bg-white border border-ink-100 p-6 space-y-4 fade-up">
        @csrf @method('PUT')

        @include('admin.products.form')

        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-ink-900 text-white text-sm font-medium px-6 py-2 hover:bg-ink-800">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.products.index') }}"
               class="border border-ink-200 text-sm px-6 py-2 text-ink-600 hover:bg-ink-50">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection

@extends('layouts.admin')
@section('title', 'Edit Karyawan')
@section('page-title', 'Edit Karyawan')
@section('page-subtitle', $karyawan->name)

@section('content')
<div class="max-w-xl">

    @if($errors->any())
    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded">
        <div class="font-medium mb-1">Terdapat kesalahan:</div>
        <ul class="list-disc list-inside space-y-0.5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.karyawan.update', $karyawan) }}" method="POST"
          class="bg-white border border-gray-200 rounded p-6 space-y-4">
        @csrf @method('PUT')

        @include('admin.karyawan.form')

        <div class="flex gap-3 pt-2">
            <button type="submit"
                    class="bg-orange-500 text-white text-sm font-medium px-6 py-2.5 rounded hover:bg-orange-600 transition-colors">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.karyawan.show', $karyawan) }}"
               class="border border-gray-200 text-sm px-6 py-2.5 text-gray-600 rounded hover:bg-gray-50 transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
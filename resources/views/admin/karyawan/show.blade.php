@extends('layouts.admin')
@section('title', 'Detail Karyawan')
@section('page-title', $karyawan->name)
@section('page-subtitle', 'Detail data karyawan')

@section('content')
<div class="grid lg:grid-cols-3 gap-4">

    {{-- Kiri: Info Karyawan --}}
    <div class="lg:col-span-2 space-y-4">

        {{-- Profil --}}
        <div class="bg-white border border-gray-200 rounded p-5">
            <div class="flex items-start gap-4">
                <div class="w-16 h-16 rounded-full flex items-center justify-center text-white text-2xl font-bold shrink-0
                    {{ $karyawan->isAdmin() ? 'bg-gray-900' : 'bg-orange-500' }}">
                    {{ strtoupper(substr($karyawan->name, 0, 1)) }}
                </div>
                <div class="flex-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h2 class="font-bold text-gray-900 text-lg">{{ $karyawan->name }}</h2>
                        <span class="text-xs px-2 py-0.5 font-medium rounded
                            {{ $karyawan->isAdmin() ? 'bg-gray-900 text-white' : 'bg-orange-100 text-orange-700' }}">
                            {{ ucfirst($karyawan->role) }}
                        </span>
                        @if($karyawan->is_active)
                            <span class="text-xs px-2 py-0.5 bg-green-100 text-green-700 rounded font-medium">Aktif</span>
                        @else
                            <span class="text-xs px-2 py-0.5 bg-red-100 text-red-700 rounded font-medium">Nonaktif</span>
                        @endif
                    </div>
                    <div class="text-sm text-gray-500 mt-1">Bergabung {{ $karyawan->created_at->format('d M Y') }}</div>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4 mt-5 pt-5 border-t border-gray-100 text-sm">
                <div>
                    <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">Email</div>
                    <div class="font-medium text-gray-900">{{ $karyawan->email }}</div>
                </div>
                <div>
                    <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">No. HP / WhatsApp</div>
                    <div class="font-medium text-gray-900">{{ $karyawan->phone ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">Role</div>
                    <div class="font-medium text-gray-900">{{ ucfirst($karyawan->role) }}</div>
                </div>
                <div>
                    <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">ID Karyawan</div>
                    <div class="font-medium text-gray-900">#{{ $karyawan->id }}</div>
                </div>
                <div>
                    <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">Terakhir Diperbarui</div>
                    <div class="font-medium text-gray-900">{{ $karyawan->updated_at->format('d M Y, H:i') }}</div>
                </div>
            </div>
        </div>

        {{-- Statistik Aktivitas --}}
        <div class="bg-white border border-gray-200 rounded p-5">
            <h3 class="font-bold text-sm text-gray-900 mb-4 pb-3 border-b border-gray-100">Statistik Aktivitas</h3>
            <div class="grid grid-cols-3 gap-4">
                <div class="text-center p-4 bg-gray-50 rounded">
                    <div class="text-2xl font-bold text-gray-900">{{ $karyawan->handled_orders_count }}</div>
                    <div class="text-xs text-gray-500 mt-1">Pesanan Ditangani</div>
                </div>
                <div class="text-center p-4 bg-gray-50 rounded">
                    <div class="text-2xl font-bold text-gray-900">{{ $karyawan->reviewed_files_count }}</div>
                    <div class="text-xs text-gray-500 mt-1">File Direview</div>
                </div>
                <div class="text-center p-4 bg-gray-50 rounded">
                    <div class="text-2xl font-bold text-gray-900">{{ $karyawan->status_changes_count }}</div>
                    <div class="text-xs text-gray-500 mt-1">Update Status</div>
                </div>
            </div>
        </div>

        {{-- Pesanan Terbaru yang Ditangani --}}
        <div class="bg-white border border-gray-200 rounded p-5">
            <h3 class="font-bold text-sm text-gray-900 mb-4 pb-3 border-b border-gray-100">
                Pesanan Terbaru Ditangani
            </h3>
            @forelse($recentOrders as $order)
            <div class="flex items-center justify-between py-2.5 border-b border-gray-50 last:border-0">
                <div>
                    <div class="font-mono text-xs font-bold text-orange-500">{{ $order->order_number }}</div>
                    <div class="text-sm text-gray-700">{{ $order->customer_name }}</div>
                    <div class="text-xs text-gray-400">{{ $order->created_at->format('d M Y') }}</div>
                </div>
                <div class="text-right">
                    <div class="text-sm font-medium text-gray-900">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </div>
                    @php
                        $sc = match($order->status) {
                            'pending'    => 'bg-yellow-100 text-yellow-700',
                            'confirmed'  => 'bg-blue-100 text-blue-700',
                            'processing' => 'bg-indigo-100 text-indigo-700',
                            'printed'    => 'bg-purple-100 text-purple-700',
                            'shipped'    => 'bg-cyan-100 text-cyan-700',
                            'completed'  => 'bg-green-100 text-green-700',
                            'cancelled'  => 'bg-red-100 text-red-700',
                            default      => 'bg-gray-100 text-gray-700',
                        };
                        $sl = match($order->status) {
                            'pending'    => 'Menunggu',
                            'confirmed'  => 'Dikonfirmasi',
                            'processing' => 'Diproses',
                            'printed'    => 'Dicetak',
                            'shipped'    => 'Dikirim',
                            'completed'  => 'Selesai',
                            'cancelled'  => 'Dibatalkan',
                            default      => ucfirst($order->status),
                        };
                    @endphp
                    <span class="text-xs px-2 py-0.5 rounded font-medium {{ $sc }}">{{ $sl }}</span>
                </div>
            </div>
            @empty
            <p class="text-sm text-gray-400 text-center py-4">Belum ada pesanan yang ditangani.</p>
            @endforelse
        </div>
    </div>

    {{-- Kanan: Aksi --}}
    <div class="space-y-4">

        <div class="bg-white border border-gray-200 rounded p-5">
            <h3 class="font-bold text-sm text-gray-900 mb-4">Tindakan</h3>
            <div class="space-y-2">
                <a href="{{ route('admin.karyawan.edit', $karyawan) }}"
                   class="block w-full text-center bg-orange-500 text-white text-sm font-medium py-2.5 rounded hover:bg-orange-600 transition-colors">
                    Edit Data Karyawan
                </a>

                @if($karyawan->id !== auth()->id())
                <form action="{{ route('admin.karyawan.toggleActive', $karyawan) }}" method="POST">
                    @csrf @method('PATCH')
                    <button class="w-full text-sm font-medium py-2.5 rounded border transition-colors
                        {{ $karyawan->is_active
                            ? 'border-red-200 text-red-600 hover:bg-red-50'
                            : 'border-green-200 text-green-600 hover:bg-green-50' }}">
                        {{ $karyawan->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                    </button>
                </form>
                @endif
            </div>
        </div>

        {{-- Info akun --}}
        <div class="bg-gray-50 border border-gray-200 rounded p-4 text-xs text-gray-500 space-y-1.5">
            <div class="font-medium text-gray-700 mb-2">Info Akun</div>
            <div class="flex justify-between">
                <span>ID</span>
                <span class="font-medium text-gray-900">#{{ $karyawan->id }}</span>
            </div>
            <div class="flex justify-between">
                <span>Role</span>
                <span class="font-medium text-gray-900">{{ ucfirst($karyawan->role) }}</span>
            </div>
            <div class="flex justify-between">
                <span>Status</span>
                <span class="font-medium {{ $karyawan->is_active ? 'text-green-600' : 'text-red-600' }}">
                    {{ $karyawan->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
            <div class="flex justify-between">
                <span>Dibuat</span>
                <span class="font-medium text-gray-900">{{ $karyawan->created_at->format('d/m/Y') }}</span>
            </div>
        </div>

        <a href="{{ route('admin.karyawan.index') }}"
           class="block text-center text-xs text-gray-400 hover:text-gray-700 py-2">
            Kembali ke Daftar Karyawan
        </a>
    </div>
</div>
@endsection
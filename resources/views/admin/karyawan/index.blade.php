@extends('layouts.admin')
@section('title', 'Data Karyawan')
@section('page-title', 'Karyawan')
@section('page-subtitle', 'Kelola data admin dan operator')

@section('content')

{{-- Stat Cards --}}
<div class="grid grid-cols-3 gap-4 mb-5">
    <div class="bg-white border border-gray-200 p-4 rounded border-l-4 border-l-gray-900">
        <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">Total Admin</div>
        <div class="text-2xl font-bold text-gray-900">{{ $totalAdmin }}</div>
        <div class="text-xs text-gray-400 mt-0.5">Akses penuh</div>
    </div>
    <div class="bg-white border border-gray-200 p-4 rounded border-l-4 border-l-orange-500">
        <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">Total Operator</div>
        <div class="text-2xl font-bold text-orange-500">{{ $totalOperator }}</div>
        <div class="text-xs text-gray-400 mt-0.5">Proses pesanan</div>
    </div>
    <div class="bg-white border border-gray-200 p-4 rounded border-l-4 border-l-green-500">
        <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">Akun Aktif</div>
        <div class="text-2xl font-bold text-green-600">{{ $totalAktif }}</div>
        <div class="text-xs text-gray-400 mt-0.5">Dari {{ $totalAdmin + $totalOperator }} total</div>
    </div>
</div>

{{-- Filter + Tambah --}}
<form method="GET" action="{{ route('admin.karyawan.index') }}"
      class="bg-white border border-gray-200 p-4 mb-4 flex flex-wrap gap-3 items-end rounded">

    <div class="flex-1 min-w-40">
        <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Cari</label>
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Nama, email, no HP..."
               class="w-full border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:border-gray-900 rounded">
    </div>

    <div>
        <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Role</label>
        <select name="role" class="border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:border-gray-900 bg-white rounded">
            <option value="">Semua Role</option>
            <option value="admin"    {{ request('role') === 'admin'    ? 'selected' : '' }}>Admin</option>
            <option value="operator" {{ request('role') === 'operator' ? 'selected' : '' }}>Operator</option>
        </select>
    </div>

    <div>
        <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Status</label>
        <select name="status" class="border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:border-gray-900 bg-white rounded">
            <option value="">Semua</option>
            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Nonaktif</option>
        </select>
    </div>

    <div class="flex gap-2">
        <button type="submit"
                class="bg-gray-900 text-white px-4 py-2 text-sm font-medium hover:bg-gray-700 transition-colors rounded">
            Filter
        </button>
        <a href="{{ route('admin.karyawan.index') }}"
           class="border border-gray-200 px-4 py-2 text-sm text-gray-600 hover:bg-gray-50 transition-colors rounded">
            Reset
        </a>
    </div>

    <div class="ml-auto">
        <a href="{{ route('admin.karyawan.create') }}"
           class="flex items-center gap-2 bg-orange-500 text-white px-4 py-2 text-sm font-medium hover:bg-orange-600 transition-colors rounded">
            + Tambah Karyawan
        </a>
    </div>
</form>

{{-- Tabel --}}
<div class="bg-white border border-gray-200 rounded overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100 bg-gray-50">
                    <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wide px-4 py-3">Karyawan</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wide px-4 py-3">Email</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wide px-4 py-3">No. HP</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wide px-4 py-3">Role</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wide px-4 py-3">Status</th>
                    <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wide px-4 py-3">Bergabung</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($karyawan as $user)
                <tr class="hover:bg-gray-50 transition-colors {{ !$user->is_active ? 'opacity-60' : '' }}">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            {{-- Avatar inisial --}}
                            <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-sm font-bold shrink-0
                                {{ $user->isAdmin() ? 'bg-gray-900' : 'bg-orange-500' }}">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">
                                    {{ $user->name }}
                                    @if($user->id === auth()->id())
                                        <span class="ml-1 text-xs text-gray-400">(Anda)</span>
                                    @endif
                                </div>
                                <div class="text-xs text-gray-400">ID #{{ $user->id }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-gray-600">{{ $user->email }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $user->phone ?? '-' }}</td>
                    <td class="px-4 py-3">
                        <span class="text-xs px-2 py-1 font-medium rounded
                            {{ $user->isAdmin() ? 'bg-gray-900 text-white' : 'bg-orange-100 text-orange-700' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        @if($user->is_active)
                            <span class="flex items-center gap-1.5 text-xs text-green-700">
                                <span class="w-2 h-2 rounded-full bg-green-500 inline-block"></span> Aktif
                            </span>
                        @else
                            <span class="flex items-center gap-1.5 text-xs text-red-600">
                                <span class="w-2 h-2 rounded-full bg-red-400 inline-block"></span> Nonaktif
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-400">
                        {{ $user->created_at->format('d M Y') }}
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('admin.karyawan.show', $user) }}"
                               class="text-xs text-blue-600 hover:underline font-medium">Detail</a>
                            <a href="{{ route('admin.karyawan.edit', $user) }}"
                               class="text-xs text-orange-500 hover:underline font-medium">Edit</a>
                            @if($user->id !== auth()->id())
                            <form action="{{ route('admin.karyawan.toggleActive', $user) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="text-xs font-medium {{ $user->is_active ? 'text-red-500 hover:underline' : 'text-green-600 hover:underline' }}">
                                    {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-12 text-center text-gray-400 text-sm">
                        Tidak ada data karyawan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($karyawan->hasPages())
    <div class="px-4 py-3 border-t border-gray-100 flex items-center justify-between">
        <div class="text-xs text-gray-400">
            Menampilkan {{ $karyawan->firstItem() }}-{{ $karyawan->lastItem() }} dari {{ $karyawan->total() }} karyawan
        </div>
        {{ $karyawan->withQueryString()->links() }}
    </div>
    @endif
</div>

@endsection
{{-- Partial form karyawan -- dipakai oleh create.blade.php dan edit.blade.php --}}
@php $karyawan = $karyawan ?? null; @endphp

{{-- Nama --}}
<div>
    <label class="block text-xs font-medium text-gray-600 uppercase tracking-wide mb-1.5">
        Nama Lengkap <span class="text-red-500">*</span>
    </label>
    <input type="text" name="name" value="{{ old('name', $karyawan?->name) }}"
           placeholder="Masukkan nama lengkap"
           class="w-full border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:border-gray-900 rounded
                  @error('name') border-red-400 @enderror"
           required>
    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>

{{-- Email --}}
<div>
    <label class="block text-xs font-medium text-gray-600 uppercase tracking-wide mb-1.5">
        Email <span class="text-red-500">*</span>
    </label>
    <input type="email" name="email" value="{{ old('email', $karyawan?->email) }}"
           placeholder="contoh@email.com"
           class="w-full border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:border-gray-900 rounded
                  @error('email') border-red-400 @enderror"
           required>
    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>

{{-- No HP --}}
<div>
    <label class="block text-xs font-medium text-gray-600 uppercase tracking-wide mb-1.5">
        No. HP / WhatsApp
    </label>
    <input type="text" name="phone" value="{{ old('phone', $karyawan?->phone) }}"
           placeholder="08xxxxxxxxxx"
           class="w-full border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:border-gray-900 rounded
                  @error('phone') border-red-400 @enderror">
    @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>

{{-- Role --}}
<div>
    <label class="block text-xs font-medium text-gray-600 uppercase tracking-wide mb-1.5">
        Role <span class="text-red-500">*</span>
    </label>
    <select name="role"
            class="w-full border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:border-gray-900 bg-white rounded
                   @error('role') border-red-400 @enderror"
            required>
        <option value="">-- Pilih Role --</option>
        <option value="admin"    {{ old('role', $karyawan?->role) === 'admin'    ? 'selected' : '' }}>
            Admin (Akses penuh)
        </option>
        <option value="operator" {{ old('role', $karyawan?->role) === 'operator' ? 'selected' : '' }}>
            Operator (Proses pesanan)
        </option>
    </select>
    @error('role') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    <p class="text-xs text-gray-400 mt-1">
        Admin: kelola semua data, verifikasi, laporan. Operator: proses pesanan dan update status.
    </p>
</div>

{{-- Password --}}
<div class="border-t border-gray-100 pt-4">
    <label class="block text-xs font-medium text-gray-600 uppercase tracking-wide mb-1.5">
        Password
        @if($karyawan) <span class="normal-case font-normal text-gray-400">(kosongkan jika tidak ingin mengubah)</span> @else <span class="text-red-500">*</span> @endif
    </label>
    <input type="password" name="password"
           placeholder="{{ $karyawan ? 'Kosongkan jika tidak diganti' : 'Minimal 6 karakter' }}"
           class="w-full border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:border-gray-900 rounded
                  @error('password') border-red-400 @enderror"
           {{ $karyawan ? '' : 'required' }}>
    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>

{{-- Konfirmasi Password --}}
<div>
    <label class="block text-xs font-medium text-gray-600 uppercase tracking-wide mb-1.5">
        Konfirmasi Password
    </label>
    <input type="password" name="password_confirmation"
           placeholder="Ulangi password"
           class="w-full border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:border-gray-900 rounded">
</div>

{{-- Status Aktif --}}
<div class="border-t border-gray-100 pt-4">
    <label class="flex items-center gap-3 cursor-pointer">
        <input type="checkbox" name="is_active" value="1"
               {{ old('is_active', $karyawan?->is_active ?? true) ? 'checked' : '' }}
               class="w-4 h-4 accent-orange-500">
        <div>
            <div class="text-sm font-medium text-gray-700">Akun Aktif</div>
            <div class="text-xs text-gray-400">Karyawan bisa login ke panel admin jika dicentang</div>
        </div>
    </label>
</div>
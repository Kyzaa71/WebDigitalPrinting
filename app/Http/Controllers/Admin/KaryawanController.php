<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class KaryawanController extends Controller
{
    public function index(Request $request)
    {
        $karyawan = User::query()
            ->when($request->search, function ($q, $search) {
                $q->where('name',  'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            })
            ->when($request->role, fn($q, $role) => $q->where('role', $role))
            ->when($request->status !== null && $request->status !== '',
                fn($q) => $q->where('is_active', $request->status)
            )
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $totalAdmin    = User::where('role', 'admin')->count();
        $totalOperator = User::where('role', 'operator')->count();
        $totalAktif    = User::where('is_active', true)->count();

        return view('admin.karyawan.index', compact(
            'karyawan', 'totalAdmin', 'totalOperator', 'totalAktif'
        ));
    }

    public function show(User $karyawan)
    {
        $karyawan->loadCount([
            'handledOrders',
            'reviewedFiles',
            'statusChanges',
        ]);

        $recentOrders = $karyawan->handledOrders()
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.karyawan.show', compact('karyawan', 'recentOrders'));
    }

    public function create()
    {
        return view('admin.karyawan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role'     => 'required|in:admin,operator',
            'phone'    => 'nullable|string|max:20',
            'is_active'=> 'boolean',
        ], [
            'name.required'     => 'Nama wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.unique'      => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
            'password.confirmed'=> 'Konfirmasi password tidak cocok.',
            'role.required'     => 'Role wajib dipilih.',
        ]);

        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => $request->role,
            'phone'     => $request->phone,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.karyawan.index')
            ->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function edit(User $karyawan)
    {
        return view('admin.karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, User $karyawan)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', Rule::unique('users', 'email')->ignore($karyawan->id)],
            'password' => 'nullable|string|min:6|confirmed',
            'role'     => 'required|in:admin,operator',
            'phone'    => 'nullable|string|max:20',
            'is_active'=> 'boolean',
        ], [
            'name.required'     => 'Nama wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.unique'      => 'Email sudah digunakan.',
            'password.min'      => 'Password minimal 6 karakter.',
            'password.confirmed'=> 'Konfirmasi password tidak cocok.',
            'role.required'     => 'Role wajib dipilih.',
        ]);

        // Cegah admin mengubah role dirinya sendiri
        if ($karyawan->id === auth()->id() && $request->role !== auth()->user()->role) {
            return back()->with('error', 'Anda tidak bisa mengubah role akun sendiri.');
        }

        $data = [
            'name'      => $request->name,
            'email'     => $request->email,
            'role'      => $request->role,
            'phone'     => $request->phone,
            'is_active' => $request->boolean('is_active'),
        ];

        // Hanya update password jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $karyawan->update($data);

        return redirect()
            ->route('admin.karyawan.index')
            ->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function toggleActive(User $karyawan)
    {
        // Cegah admin menonaktifkan dirinya sendiri
        if ($karyawan->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menonaktifkan akun sendiri.');
        }

        $karyawan->update(['is_active' => !$karyawan->is_active]);

        $status = $karyawan->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Akun {$karyawan->name} berhasil {$status}.");
    }
}
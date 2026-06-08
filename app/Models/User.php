<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Tabel ini HANYA untuk internal pengelola toko:
     *  - admin    : akses penuh — kelola produk, verifikasi pembayaran, laporan
     *  - operator : proses pesanan, review file desain, update status
     *
     * Customer TIDAK disimpan di sini.
     * Data customer (nama & telepon) disimpan langsung di tabel orders.
     */

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',         // admin | operator
        'phone',
        'avatar',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'is_active'         => 'boolean',
    ];

    // ─── Role Helpers ────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isOperator(): bool
    {
        return $this->role === 'operator';
    }

    // ─── Relationships ───────────────────────────────────────────

    /** Pesanan yang dikerjakan oleh operator ini */
    public function handledOrders()
    {
        return $this->hasMany(Order::class, 'operator_id');
    }

    /** Pembayaran yang diverifikasi oleh admin ini */
    public function verifiedPayments()
    {
        return $this->hasMany(Payment::class, 'verified_by');
    }

    /** File desain yang direview oleh operator/admin ini */
    public function reviewedFiles()
    {
        return $this->hasMany(DesignFile::class, 'reviewer_id');
    }

    /** Riwayat status yang diubah oleh user ini */
    public function statusChanges()
    {
        return $this->hasMany(OrderStatusHistory::class, 'changed_by');
    }
}
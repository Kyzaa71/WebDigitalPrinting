<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Payment extends Model
{
    use HasFactory;

    /**
     * Metode pembayaran:
     *  bank_transfer → transfer manual ke rekening toko
     *  cash          → bayar tunai saat pickup
     *  midtrans      → via payment gateway (bisa dikembangkan)
     *
     * Status pembayaran:
     *  unpaid    → belum bayar
     *  pending   → sudah upload bukti, menunggu verifikasi admin
     *  verified  → admin sudah konfirmasi, lunas
     *  failed    → bukti tidak valid / ditolak
     *  refunded  → dana dikembalikan (pesanan dibatalkan)
     */

    protected $fillable = [
        'order_id',
        'payment_method',       // bank_transfer | cash | midtrans
        'bank_name',            // BCA | BNI | BRI | Mandiri — jika transfer
        'account_number',       // nomor rekening tujuan
        'account_name',         // nama pemilik rekening tujuan
        'amount',               // jumlah yang harus dibayar
        'amount_paid',          // jumlah yang dibayarkan customer (bisa lebih)
        'proof_path',           // path bukti transfer (gambar)
        'status',               // unpaid | pending | verified | failed | refunded
        'verified_by',          // user id admin yang verifikasi
        'verified_at',
        'notes',                // catatan admin (alasan ditolak, dll)
        'midtrans_token',       // snap token jika pakai Midtrans
        'midtrans_order_id',
    ];

    protected $casts = [
        'amount'      => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'verified_at' => 'datetime',
    ];

    // ─── Accessors ───────────────────────────────────────────────

    /** URL bukti transfer */
    public function getProofUrlAttribute(): ?string
    {
        return $this->proof_path
            ? Storage::url($this->proof_path)
            : null;
    }

    /** Label status dalam Bahasa Indonesia */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'unpaid'   => 'Belum Dibayar',
            'pending'  => 'Menunggu Verifikasi',
            'verified' => 'Lunas',
            'failed'   => 'Ditolak',
            'refunded' => 'Dikembalikan',
            default    => ucfirst($this->status),
        };
    }

    // ─── Scopes ──────────────────────────────────────────────────

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeVerified($query)
    {
        return $query->where('status', 'verified');
    }

    // ─── Relationships ───────────────────────────────────────────

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
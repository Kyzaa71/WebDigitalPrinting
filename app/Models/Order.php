<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Status alur pesanan:
     *  pending     → pesanan masuk, menunggu konfirmasi pembayaran
     *  confirmed   → pembayaran terverifikasi, siap diproses
     *  processing  → sedang dikerjakan oleh operator
     *  printed     → selesai cetak, menunggu pengiriman / pickup
     *  shipped     → sudah dikirim (jika delivery)
     *  completed   → diterima customer, pesanan selesai
     *  cancelled   → dibatalkan (oleh admin/operator)
     *
     * Customer TIDAK perlu login.
     * Identitas customer disimpan langsung di kolom customer_name & customer_phone.
     * Tracking dilakukan cukup dengan order_number (tanpa verifikasi tambahan).
     */

    const STATUS_PENDING    = 'pending';
    const STATUS_CONFIRMED  = 'confirmed';
    const STATUS_PROCESSING = 'processing';
    const STATUS_PRINTED    = 'printed';
    const STATUS_SHIPPED    = 'shipped';
    const STATUS_COMPLETED  = 'completed';
    const STATUS_CANCELLED  = 'cancelled';

    protected $fillable = [
        'order_number',         // kode unik pesanan, e.g. DP-20250001
        // ─── Data Customer (tanpa akun) ──────────────────────────
        'customer_name',        // nama lengkap customer
        'customer_phone',       // nomor WhatsApp customer
        // ─── Data Pesanan ─────────────────────────────────────────
        'status',
        'total_price',
        'delivery_type',        // pickup | delivery
        'delivery_address',     // wajib diisi jika delivery
        'deadline',             // tanggal target selesai
        'notes',                // catatan tambahan dari customer
        'cancelled_reason',
        // ─── Data Internal ────────────────────────────────────────
        'operator_id',          // operator yang mengerjakan (FK ke users)
        'whatsapp_notified_at', // terakhir kali notif WA dikirim ke customer
    ];

    protected $casts = [
        'total_price'          => 'decimal:2',
        'deadline'             => 'date',
        'whatsapp_notified_at' => 'datetime',
    ];

    // ─── Accessors ───────────────────────────────────────────────

    /** Label status dalam Bahasa Indonesia untuk tampilan */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING    => 'Menunggu Pembayaran',
            self::STATUS_CONFIRMED  => 'Pembayaran Dikonfirmasi',
            self::STATUS_PROCESSING => 'Sedang Diproses',
            self::STATUS_PRINTED    => 'Selesai Dicetak',
            self::STATUS_SHIPPED    => 'Dalam Pengiriman',
            self::STATUS_COMPLETED  => 'Selesai',
            self::STATUS_CANCELLED  => 'Dibatalkan',
            default                 => ucfirst($this->status),
        };
    }

    /** Warna badge Tailwind CSS sesuai status */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING    => 'yellow',
            self::STATUS_CONFIRMED  => 'blue',
            self::STATUS_PROCESSING => 'indigo',
            self::STATUS_PRINTED    => 'purple',
            self::STATUS_SHIPPED    => 'cyan',
            self::STATUS_COMPLETED  => 'green',
            self::STATUS_CANCELLED  => 'red',
            default                 => 'gray',
        };
    }

    // ─── Scopes ──────────────────────────────────────────────────

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeActive($query)
    {
        return $query->whereNotIn('status', [
            self::STATUS_COMPLETED,
            self::STATUS_CANCELLED,
        ]);
    }

    /** Cari pesanan berdasarkan nomor pesanan (untuk halaman tracking) */
    public function scopeFindByOrderNumber($query, string $orderNumber)
    {
        return $query->where('order_number', $orderNumber);
    }

    /** Cari semua pesanan milik satu nomor telepon */
    public function scopeByPhone($query, string $phone)
    {
        return $query->where('customer_phone', $phone);
    }

    // ─── Relationships ───────────────────────────────────────────

    /** Operator yang mengerjakan pesanan ini */
    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    /** Detail item pesanan */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /** File desain yang di-upload customer */
    public function designFiles()
    {
        return $this->hasMany(DesignFile::class);
    }

    /** Data pembayaran pesanan ini */
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    /** Riwayat perubahan status */
    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    // ─── Helpers ─────────────────────────────────────────────────

    /** Generate nomor pesanan unik: DP-YYYY-XXXX */
    public static function generateOrderNumber(): string
    {
        $year  = now()->format('Y');
        $count = self::whereYear('created_at', $year)->count() + 1;
        return 'DP-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Buat link WhatsApp untuk notifikasi manual ke customer.
     * Bisa digunakan admin/operator dari panel untuk kirim update status.
     */
    public function whatsappLink(string $message): string
    {
        $phone   = preg_replace('/[^0-9]/', '', $this->customer_phone);
        // Ganti awalan 0 dengan 62 (Indonesia)
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }
        return 'https://wa.me/' . $phone . '?text=' . urlencode($message);
    }

    /**
     * Template pesan WhatsApp untuk update status ke customer.
     */
    public function whatsappStatusMessage(): string
    {
        return implode("\n", [
            '✅ *Update Pesanan Digital Printing*',
            '',
            "Halo, *{$this->customer_name}*!",
            "Pesanan Anda dengan nomor *{$this->order_number}* telah diperbarui.",
            '',
            "📦 Status: *{$this->status_label}*",
            '',
            'Cek detail pesanan Anda di:',
            url('/tracking/' . $this->order_number),
            '',
            '_Terima kasih telah memesan!_ 🙏',
        ]);
    }
}
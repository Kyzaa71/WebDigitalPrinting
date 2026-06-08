<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsappLog extends Model
{
    use HasFactory;

    /**
     * Mencatat setiap kali admin/operator mengirim notifikasi WhatsApp ke customer.
     *
     * Alur pengiriman WA di sistem ini:
     *  1. Admin/operator klik tombol "Kirim Notif WA" di panel
     *  2. Sistem generate link wa.me dengan pesan otomatis
     *  3. Link dibuka di tab baru → admin/operator kirim manual via WhatsApp Web
     *  4. Log disimpan ke tabel ini untuk riwayat
     *
     * Jika ke depan ingin otomatis, tinggal integrasikan
     * WhatsApp Business API / Fonnte / WA Gateway di sini.
     */

    protected $fillable = [
        'order_id',
        'sent_by',              // user id (admin/operator) yang mengirim
        'customer_phone',       // nomor tujuan (snapshot)
        'message',              // isi pesan yang dikirim
        'trigger',              // status_change | manual | payment_confirmed
        'status',               // sent | failed (untuk integrasi API nanti)
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ─── Relationships ───────────────────────────────────────────

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function sentBy()
    {
        return $this->belongsTo(User::class, 'sent_by');
    }
}
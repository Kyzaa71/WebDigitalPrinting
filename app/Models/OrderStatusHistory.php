<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderStatusHistory extends Model
{
    use HasFactory;

    /**
     * Menyimpan riwayat setiap perubahan status pesanan.
     * Digunakan untuk fitur tracking pelanggan dan audit admin.
     */

    protected $fillable = [
        'order_id',
        'from_status',      // status sebelumnya (null jika pertama kali)
        'to_status',        // status baru
        'changed_by',       // user id yang mengubah (admin/operator/sistem)
        'notes',            // keterangan perubahan status
    ];

    // ─── Relationships ───────────────────────────────────────────

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
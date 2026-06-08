<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',     // snapshot nama produk saat pesan (antisipasi produk dihapus)
        'quantity',
        'unit_price',       // harga satuan saat pesan (snapshot)
        'subtotal',
        'width',            // ukuran custom (cm) — opsional untuk banner/spanduk
        'height',
        'finishing',        // laminasi_doff | laminasi_glossy | tanpa_laminasi | dll
        'notes',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'subtotal'   => 'decimal:2',
        'quantity'   => 'integer',
        'width'      => 'decimal:2',
        'height'     => 'decimal:2',
    ];

    // ─── Relationships ───────────────────────────────────────────

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    // ─── Helpers ─────────────────────────────────────────────────

    /** Hitung subtotal dari qty × unit_price */
    public function calculateSubtotal(): float
    {
        return $this->quantity * $this->unit_price;
    }
}
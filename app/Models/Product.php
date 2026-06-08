<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Contoh kategori produk digital printing:
     * banner, spanduk, brosur, kartu_nama, sticker,
     * undangan, kalender, polo_shirt, dll.
     */

    protected $fillable = [
        'name',
        'category',
        'description',
        'price',            // harga dasar per unit (Rupiah)
        'min_order',        // minimal pemesanan (lembar/pcs)
        'unit',             // lembar | pcs | meter | roll
        'is_available',
        'image',
        'notes',            // catatan khusus untuk customer
    ];

    protected $casts = [
        'price'        => 'decimal:2',
        'is_available' => 'boolean',
        'min_order'    => 'integer',
    ];

    // ─── Scopes ──────────────────────────────────────────────────

    /** Hanya tampilkan produk yang tersedia */
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    /** Filter berdasarkan kategori */
    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    // ─── Relationships ───────────────────────────────────────────

    /** Item pesanan yang menggunakan produk ini */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
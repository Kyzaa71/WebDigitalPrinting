<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class DesignFile extends Model
{
    use HasFactory;

    /**
     * Status review file desain oleh operator:
     *  uploaded  → file baru di-upload, belum direview
     *  approved  → desain disetujui, siap cetak
     *  revision  → perlu revisi oleh customer
     *  rejected  → file tidak sesuai / tidak bisa diproses
     */

    protected $fillable = [
        'order_id',
        'order_item_id',        // opsional: file spesifik untuk 1 item
        'original_name',        // nama file asli dari customer
        'file_path',            // path di storage/app/public/designs
        'file_type',            // mime type: application/pdf, image/png, dll
        'file_size',            // ukuran dalam bytes
        'status',               // uploaded | approved | revision | rejected
        'reviewer_id',          // user (operator/admin) yang mereview
        'reviewer_notes',       // catatan dari reviewer ke customer
        'reviewed_at',
    ];

    protected $casts = [
        'file_size'   => 'integer',
        'reviewed_at' => 'datetime',
    ];

    // ─── Accessors ───────────────────────────────────────────────

    /** URL publik untuk preview/download file */
    public function getFileUrlAttribute(): string
    {
        return Storage::url($this->file_path);
    }

    /** Ukuran file dalam format manusiawi (KB / MB) */
    public function getFileSizeHumanAttribute(): string
    {
        $kb = $this->file_size / 1024;
        return $kb >= 1024
            ? number_format($kb / 1024, 2) . ' MB'
            : number_format($kb, 2) . ' KB';
    }

    // ─── Scopes ──────────────────────────────────────────────────

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeNeedReview($query)
    {
        return $query->where('status', 'uploaded');
    }

    // ─── Relationships ───────────────────────────────────────────

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}
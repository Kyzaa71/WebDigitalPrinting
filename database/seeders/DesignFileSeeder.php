<?php

namespace Database\Seeders;

use App\Models\DesignFile;
use Illuminate\Database\Seeder;

class DesignFileSeeder extends Seeder
{
    public function run(): void
    {
        $files = [
            // Order 1 - Andi: file desain banner (belum direview, status pending)
            [
                'order_id'       => 1,
                'order_item_id'  => 1,
                'original_name'  => 'banner_toko_andi.pdf',
                'file_path'      => 'designs/2025/01/banner_toko_andi_1.pdf',
                'file_type'      => 'application/pdf',
                'file_size'      => 2048000,    // ~2 MB
                'status'         => 'uploaded',
                'reviewer_id'    => null,
                'reviewer_notes' => null,
                'reviewed_at'    => null,
            ],

            // Order 2 - Dewi: brosur (approved)
            [
                'order_id'       => 2,
                'order_item_id'  => 2,
                'original_name'  => 'brosur_dewi_final.pdf',
                'file_path'      => 'designs/2025/01/brosur_dewi_final_2.pdf',
                'file_type'      => 'application/pdf',
                'file_size'      => 3500000,
                'status'         => 'approved',
                'reviewer_id'    => 2,
                'reviewer_notes' => 'File sudah sesuai, resolusi 300dpi. Siap cetak.',
                'reviewed_at'    => now()->subHours(5),
            ],
            // Order 2 - Dewi: kartu nama (approved)
            [
                'order_id'       => 2,
                'order_item_id'  => 3,
                'original_name'  => 'kartu_nama_dewi.png',
                'file_path'      => 'designs/2025/01/kartu_nama_dewi_3.png',
                'file_type'      => 'image/png',
                'file_size'      => 1200000,
                'status'         => 'approved',
                'reviewer_id'    => 2,
                'reviewer_notes' => 'OK, warna sudah sesuai CMYK.',
                'reviewed_at'    => now()->subHours(4),
            ],

            // Order 3 - Hendra: sticker (revision dibutuhkan)
            [
                'order_id'       => 3,
                'order_item_id'  => 4,
                'original_name'  => 'desain_sticker_v1.jpg',
                'file_path'      => 'designs/2025/01/desain_sticker_v1_4.jpg',
                'file_type'      => 'image/jpeg',
                'file_size'      => 800000,
                'status'         => 'revision',
                'reviewer_id'    => 3,
                'reviewer_notes' => 'Resolusi terlalu rendah (72dpi). Harap kirim ulang minimal 300dpi.',
                'reviewed_at'    => now()->subHours(2),
            ],

            // Order 4 - Sari: undangan (approved)
            [
                'order_id'       => 4,
                'order_item_id'  => 5,
                'original_name'  => 'undangan_sari_wawan.pdf',
                'file_path'      => 'designs/2025/01/undangan_sari_wawan_5.pdf',
                'file_type'      => 'application/pdf',
                'file_size'      => 5120000,
                'status'         => 'approved',
                'reviewer_id'    => 2,
                'reviewer_notes' => 'Desain bagus, siap cetak.',
                'reviewed_at'    => now()->subDays(1),
            ],

            // Order 5 - Rizky: x-banner (approved, sudah selesai)
            [
                'order_id'       => 5,
                'order_item_id'  => 7,
                'original_name'  => 'xbanner_usaha_rizky.pdf',
                'file_path'      => 'designs/2025/01/xbanner_usaha_rizky_7.pdf',
                'file_type'      => 'application/pdf',
                'file_size'      => 4200000,
                'status'         => 'approved',
                'reviewer_id'    => 3,
                'reviewer_notes' => null,
                'reviewed_at'    => now()->subDays(3),
            ],

            // Order 7 - Tono: brosur (approved, sedang dikirim)
            [
                'order_id'       => 7,
                'order_item_id'  => 9,
                'original_name'  => 'brosur_tono_final_v2.pdf',
                'file_path'      => 'designs/2025/01/brosur_tono_final_v2_9.pdf',
                'file_type'      => 'application/pdf',
                'file_size'      => 2900000,
                'status'         => 'approved',
                'reviewer_id'    => 2,
                'reviewer_notes' => 'Sudah OK.',
                'reviewed_at'    => now()->subHours(6),
            ],
        ];

        foreach ($files as $file) {
            DesignFile::create($file);
        }
    }
}
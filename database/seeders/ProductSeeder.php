<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Banner & Spanduk
            [
                'name'         => 'Banner Flexi Indoor',
                'category'     => 'banner',
                'description'  => 'Cetak banner flexi indoor resolusi tinggi, cocok untuk display dalam ruangan.',
                'price'        => 25000,
                'min_order'    => 1,
                'unit'         => 'meter',
                'is_available' => true,
                'notes'        => 'Harga per meter persegi. Ukuran custom tersedia.',
            ],
            [
                'name'         => 'Banner Flexi Outdoor',
                'category'     => 'banner',
                'description'  => 'Cetak banner flexi outdoor tahan cuaca, UV proof.',
                'price'        => 30000,
                'min_order'    => 1,
                'unit'         => 'meter',
                'is_available' => true,
                'notes'        => 'Harga per meter persegi. Tersedia dengan eyelet.',
            ],
            [
                'name'         => 'Spanduk MMT',
                'category'     => 'spanduk',
                'description'  => 'Cetak spanduk MMT tebal, tahan angin dan hujan.',
                'price'        => 22000,
                'min_order'    => 1,
                'unit'         => 'meter',
                'is_available' => true,
                'notes'        => 'Harga per meter persegi. Minimum ukuran 1x1 m.',
            ],

            // Brosur & Flyer
            [
                'name'         => 'Brosur A4 Art Paper 150gr',
                'category'     => 'brosur',
                'description'  => 'Cetak brosur A4 dua sisi, kertas art paper 150gr.',
                'price'        => 1500,
                'min_order'    => 100,
                'unit'         => 'lembar',
                'is_available' => true,
                'notes'        => 'Harga per lembar, minimal 100 lembar.',
            ],
            [
                'name'         => 'Brosur A5 Art Paper 120gr',
                'category'     => 'brosur',
                'description'  => 'Cetak brosur A5 dua sisi, kertas art paper 120gr.',
                'price'        => 1000,
                'min_order'    => 100,
                'unit'         => 'lembar',
                'is_available' => true,
                'notes'        => 'Harga per lembar, minimal 100 lembar.',
            ],

            // Kartu Nama
            [
                'name'         => 'Kartu Nama Art Carton 260gr',
                'category'     => 'kartu_nama',
                'description'  => 'Cetak kartu nama standar 9x5,5cm, kertas art carton 260gr, dua sisi.',
                'price'        => 500,
                'min_order'    => 100,
                'unit'         => 'pcs',
                'is_available' => true,
                'notes'        => 'Harga per pcs, minimal 100 pcs.',
            ],
            [
                'name'         => 'Kartu Nama Laminasi Doff',
                'category'     => 'kartu_nama',
                'description'  => 'Kartu nama premium dengan finishing laminasi doff anti-sidik jari.',
                'price'        => 750,
                'min_order'    => 100,
                'unit'         => 'pcs',
                'is_available' => true,
                'notes'        => 'Harga per pcs, minimal 100 pcs. Include laminasi doff.',
            ],

            // Sticker
            [
                'name'         => 'Sticker Vinyl Outdoor',
                'category'     => 'sticker',
                'description'  => 'Cetak sticker vinyl outdoor tahan air dan sinar UV.',
                'price'        => 35000,
                'min_order'    => 1,
                'unit'         => 'meter',
                'is_available' => true,
                'notes'        => 'Harga per meter persegi, ukuran custom.',
            ],
            [
                'name'         => 'Sticker Cutting',
                'category'     => 'sticker',
                'description'  => 'Sticker cutting sesuai bentuk desain, material vinyl premium.',
                'price'        => 15000,
                'min_order'    => 10,
                'unit'         => 'pcs',
                'is_available' => true,
                'notes'        => 'Harga per pcs, minimal 10 pcs. Ukuran maksimal 20x20cm.',
            ],

            // Undangan
            [
                'name'         => 'Undangan Pernikahan Exclusive',
                'category'     => 'undangan',
                'description'  => 'Cetak undangan pernikahan hard cover, kertas jasmine, full color.',
                'price'        => 8000,
                'min_order'    => 50,
                'unit'         => 'pcs',
                'is_available' => true,
                'notes'        => 'Harga per pcs, minimal 50 pcs. Include amplop.',
            ],
            [
                'name'         => 'Undangan Khitanan / Syukuran',
                'category'     => 'undangan',
                'description'  => 'Cetak undangan khitanan / syukuran, ukuran A5, full color.',
                'price'        => 3000,
                'min_order'    => 100,
                'unit'         => 'pcs',
                'is_available' => true,
                'notes'        => 'Harga per pcs, minimal 100 pcs.',
            ],

            // X-Banner & Roll Up
            [
                'name'         => 'X-Banner 60x160cm',
                'category'     => 'x_banner',
                'description'  => 'Cetak X-Banner ukuran 60x160cm include stand X-Banner.',
                'price'        => 85000,
                'min_order'    => 1,
                'unit'         => 'pcs',
                'is_available' => true,
                'notes'        => 'Sudah include stand X-Banner besi.',
            ],
            [
                'name'         => 'Roll Up Banner 85x200cm',
                'category'     => 'roll_up',
                'description'  => 'Cetak roll up banner premium 85x200cm include stand aluminium.',
                'price'        => 350000,
                'min_order'    => 1,
                'unit'         => 'pcs',
                'is_available' => true,
                'notes'        => 'Sudah include stand roll up aluminium dan tas.',
            ],

            // Nota & Kop Surat
            [
                'name'         => 'Nota 2 Rangkap',
                'category'     => 'nota',
                'description'  => 'Cetak nota 2 rangkap NCR, ukuran 1/4 folio, per buku 50 lembar.',
                'price'        => 35000,
                'min_order'    => 5,
                'unit'         => 'set',
                'is_available' => true,
                'notes'        => 'Harga per buku (50 lembar). Minimal order 5 buku.',
            ],

            // Kalender
            [
                'name'         => 'Kalender Dinding 2026',
                'category'     => 'kalender',
                'description'  => 'Cetak kalender dinding 12 lembar, ukuran A3, full color.',
                'price'        => 25000,
                'min_order'    => 50,
                'unit'         => 'pcs',
                'is_available' => false,  // stok desain belum siap
                'notes'        => 'Tersedia mulai Oktober. Minimal 50 pcs.',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
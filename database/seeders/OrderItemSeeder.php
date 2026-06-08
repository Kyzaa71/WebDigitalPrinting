<?php

namespace Database\Seeders;

use App\Models\OrderItem;
use Illuminate\Database\Seeder;

class OrderItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Order 1 - Andi: Banner Flexi Indoor 3x2m
            [
                'order_id'     => 1,
                'product_id'   => 1,
                'product_name' => 'Banner Flexi Indoor',
                'unit_price'   => 25000,
                'quantity'     => 6,
                'subtotal'     => 150000,
                'width'        => 300,
                'height'       => 200,
                'finishing'    => 'tanpa_laminasi',
                'notes'        => 'Ukuran 3x2 meter, pasang eyelet di pojok.',
            ],
            // Order 2 - Dewi: Brosur A4
            [
                'order_id'     => 2,
                'product_id'   => 4,
                'product_name' => 'Brosur A4 Art Paper 150gr',
                'unit_price'   => 1500,
                'quantity'     => 100,
                'subtotal'     => 150000,
                'width'        => null,
                'height'       => null,
                'finishing'    => 'laminasi_glossy',
                'notes'        => '2 sisi, full color.',
            ],
            // Order 2 - Dewi: Kartu Nama
            [
                'order_id'     => 2,
                'product_id'   => 6,
                'product_name' => 'Kartu Nama Art Carton 260gr',
                'unit_price'   => 500,
                'quantity'     => 200,
                'subtotal'     => 100000,
                'width'        => null,
                'height'       => null,
                'finishing'    => 'laminasi_doff',
                'notes'        => 'Desain 1 muka depan saja.',
            ],
            // Order 2 - Dewi: Spanduk MMT
            [
                'order_id'     => 2,
                'product_id'   => 3,
                'product_name' => 'Spanduk MMT',
                'unit_price'   => 22000,
                'quantity'     => 2,
                'subtotal'     => 44000,
                'width'        => 200,
                'height'       => 100,
                'finishing'    => 'tanpa_laminasi',
                'notes'        => 'Ukuran 2x1m, 2 lembar.',
            ],
            // Order 3 - Hendra: Sticker Cutting
            [
                'order_id'     => 3,
                'product_id'   => 9,
                'product_name' => 'Sticker Cutting',
                'unit_price'   => 15000,
                'quantity'     => 5,
                'subtotal'     => 75000,
                'width'        => null,
                'height'       => null,
                'finishing'    => 'tanpa_laminasi',
                'notes'        => 'Ukuran 10x10cm, bentuk bulat.',
            ],
            // Order 4 - Sari: Undangan Pernikahan
            [
                'order_id'     => 4,
                'product_id'   => 10,
                'product_name' => 'Undangan Pernikahan Exclusive',
                'unit_price'   => 8000,
                'quantity'     => 50,
                'subtotal'     => 400000,
                'width'        => null,
                'height'       => null,
                'finishing'    => 'laminasi_doff',
                'notes'        => '50 pcs, desain sudah dikirim via WA.',
            ],
            // Order 4 - Sari: Sticker Vinyl
            [
                'order_id'     => 4,
                'product_id'   => 8,
                'product_name' => 'Sticker Vinyl Outdoor',
                'unit_price'   => 35000,
                'quantity'     => 1,
                'subtotal'     => 35000,
                'width'        => 50,
                'height'       => 20,
                'finishing'    => 'tanpa_laminasi',
                'notes'        => 'Sticker backdrop ukuran 50x20cm.',
            ],
            // Order 5 - Rizky: X-Banner
            [
                'order_id'     => 5,
                'product_id'   => 12,
                'product_name' => 'X-Banner 60x160cm',
                'unit_price'   => 85000,
                'quantity'     => 2,
                'subtotal'     => 170000,
                'width'        => null,
                'height'       => null,
                'finishing'    => 'tanpa_laminasi',
                'notes'        => '2 desain berbeda.',
            ],
            // Order 6 - Maya (cancelled): Nota
            [
                'order_id'     => 6,
                'product_id'   => 14,
                'product_name' => 'Nota 2 Rangkap',
                'unit_price'   => 35000,
                'quantity'     => 3,
                'subtotal'     => 105000,
                'width'        => null,
                'height'       => null,
                'finishing'    => 'tanpa_laminasi',
                'notes'        => null,
            ],
            // Order 7 - Tono: Brosur A5
            [
                'order_id'     => 7,
                'product_id'   => 5,
                'product_name' => 'Brosur A5 Art Paper 120gr',
                'unit_price'   => 1000,
                'quantity'     => 200,
                'subtotal'     => 200000,
                'width'        => null,
                'height'       => null,
                'finishing'    => 'laminasi_glossy',
                'notes'        => 'Full color dua sisi.',
            ],
            // Order 7 - Tono: Kartu Nama
            [
                'order_id'     => 7,
                'product_id'   => 6,
                'product_name' => 'Kartu Nama Art Carton 260gr',
                'unit_price'   => 500,
                'quantity'     => 100,
                'subtotal'     => 50000,
                'width'        => null,
                'height'       => null,
                'finishing'    => 'tanpa_laminasi',
                'notes'        => null,
            ],
        ];

        foreach ($items as $item) {
            OrderItem::create($item);
        }
    }
}
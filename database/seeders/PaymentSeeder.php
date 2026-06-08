<?php

namespace Database\Seeders;

use App\Models\Payment;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $payments = [
            // Order 1 - Andi: belum bayar (unpaid)
            [
                'order_id'       => 1,
                'payment_method' => 'bank_transfer',
                'bank_name'      => 'BCA',
                'account_number' => '1234567890',
                'account_name'   => 'Digital Printing Malang',
                'amount'         => 150000,
                'amount_paid'    => null,
                'proof_path'     => null,
                'status'         => 'unpaid',
                'verified_by'    => null,
                'verified_at'    => null,
                'notes'          => null,
                'midtrans_token' => null,
            ],

            // Order 2 - Dewi: sudah upload bukti, menunggu verifikasi (pending)
            [
                'order_id'       => 2,
                'payment_method' => 'bank_transfer',
                'bank_name'      => 'BNI',
                'account_number' => '9876543210',
                'account_name'   => 'Digital Printing Malang',
                'amount'         => 300000,
                'amount_paid'    => 300000,
                'proof_path'     => 'payments/2025/01/bukti_dewi_order2.jpg',
                'status'         => 'verified',
                'verified_by'    => 1,   // admin
                'verified_at'    => now()->subHours(6),
                'notes'          => null,
                'midtrans_token' => null,
            ],

            // Order 3 - Hendra: lunas (verified)
            [
                'order_id'       => 3,
                'payment_method' => 'cash',
                'bank_name'      => null,
                'account_number' => null,
                'account_name'   => null,
                'amount'         => 75000,
                'amount_paid'    => 75000,
                'proof_path'     => null,
                'status'         => 'verified',
                'verified_by'    => 1,
                'verified_at'    => now()->subHours(3),
                'notes'          => 'Bayar tunai langsung di toko.',
                'midtrans_token' => null,
            ],

            // Order 4 - Sari: lunas (verified)
            [
                'order_id'       => 4,
                'payment_method' => 'bank_transfer',
                'bank_name'      => 'BRI',
                'account_number' => '1122334455',
                'account_name'   => 'Digital Printing Malang',
                'amount'         => 500000,
                'amount_paid'    => 500000,
                'proof_path'     => 'payments/2025/01/bukti_sari_order4.jpg',
                'status'         => 'verified',
                'verified_by'    => 1,
                'verified_at'    => now()->subDays(1),
                'notes'          => null,
                'midtrans_token' => null,
            ],

            // Order 5 - Rizky: lunas (completed)
            [
                'order_id'       => 5,
                'payment_method' => 'bank_transfer',
                'bank_name'      => 'Mandiri',
                'account_number' => '5566778899',
                'account_name'   => 'Digital Printing Malang',
                'amount'         => 180000,
                'amount_paid'    => 180000,
                'proof_path'     => 'payments/2025/01/bukti_rizky_order5.jpg',
                'status'         => 'verified',
                'verified_by'    => 1,
                'verified_at'    => now()->subDays(3),
                'notes'          => null,
                'midtrans_token' => null,
            ],

            // Order 6 - Maya (cancelled): refunded
            [
                'order_id'       => 6,
                'payment_method' => 'bank_transfer',
                'bank_name'      => 'BCA',
                'account_number' => '1234567890',
                'account_name'   => 'Digital Printing Malang',
                'amount'         => 90000,
                'amount_paid'    => null,
                'proof_path'     => null,
                'status'         => 'unpaid',
                'verified_by'    => null,
                'verified_at'    => null,
                'notes'          => 'Pesanan dibatalkan sebelum bayar.',
                'midtrans_token' => null,
            ],

            // Order 7 - Tono: lunas (shipped)
            [
                'order_id'       => 7,
                'payment_method' => 'bank_transfer',
                'bank_name'      => 'BCA',
                'account_number' => '1234567890',
                'account_name'   => 'Digital Printing Malang',
                'amount'         => 250000,
                'amount_paid'    => 250000,
                'proof_path'     => 'payments/2025/01/bukti_tono_order7.jpg',
                'status'         => 'verified',
                'verified_by'    => 1,
                'verified_at'    => now()->subHours(8),
                'notes'          => null,
                'midtrans_token' => null,
            ],
        ];

        foreach ($payments as $payment) {
            Payment::create($payment);
        }
    }
}
<?php

namespace Database\Seeders;

use App\Models\Order;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $orders = [
            // Pesanan 1 - pending (belum bayar)
            [
                'order_number'   => 'DP-2025-0001',
                'customer_name'  => 'Andi Wijaya',
                'customer_phone' => '081234567800',
                'customer_email' => 'andi@email.com',
                'operator_id'    => null,
                'status'         => 'pending',
                'total_price'    => 150000,
                'delivery_type'  => 'pickup',
                'delivery_address' => null,
                'deadline'       => now()->addDays(3)->toDateString(),
                'notes'          => 'Tolong kertasnya yang tebal ya.',
                'cancelled_reason' => null,
                'whatsapp_notified_at' => null,
            ],
            // Pesanan 2 - confirmed (sudah bayar, belum proses)
            [
                'order_number'   => 'DP-2025-0002',
                'customer_name'  => 'Dewi Lestari',
                'customer_phone' => '082233445566',
                'customer_email' => null,
                'operator_id'    => 2, // Budi Santoso
                'status'         => 'confirmed',
                'total_price'    => 300000,
                'delivery_type'  => 'delivery',
                'delivery_address' => 'Jl. Mawar No. 12, Malang, Jawa Timur 65141',
                'deadline'       => now()->addDays(2)->toDateString(),
                'notes'          => 'Mohon dikirim sebelum jam 3 sore.',
                'cancelled_reason' => null,
                'whatsapp_notified_at' => now()->subHours(2),
            ],
            // Pesanan 3 - processing (sedang dikerjakan)
            [
                'order_number'   => 'DP-2025-0003',
                'customer_name'  => 'Hendra Kurniawan',
                'customer_phone' => '085678901234',
                'customer_email' => 'hendra.kur@gmail.com',
                'operator_id'    => 3, // Siti Rahayu
                'status'         => 'processing',
                'total_price'    => 75000,
                'delivery_type'  => 'pickup',
                'delivery_address' => null,
                'deadline'       => now()->addDay()->toDateString(),
                'notes'          => null,
                'cancelled_reason' => null,
                'whatsapp_notified_at' => now()->subHour(),
            ],
            // Pesanan 4 - printed (selesai cetak)
            [
                'order_number'   => 'DP-2025-0004',
                'customer_name'  => 'Sari Puspita',
                'customer_phone' => '087890123456',
                'customer_email' => null,
                'operator_id'    => 2,
                'status'         => 'printed',
                'total_price'    => 500000,
                'delivery_type'  => 'delivery',
                'delivery_address' => 'Jl. Melati No. 5, Batu, Jawa Timur',
                'deadline'       => now()->toDateString(),
                'notes'          => 'Undangan buat pernikahan, hati-hati jangan lecek.',
                'cancelled_reason' => null,
                'whatsapp_notified_at' => now()->subMinutes(30),
            ],
            // Pesanan 5 - completed
            [
                'order_number'   => 'DP-2025-0005',
                'customer_name'  => 'Rizky Pratama',
                'customer_phone' => '089012345678',
                'customer_email' => 'rizky@usaha.com',
                'operator_id'    => 3,
                'status'         => 'completed',
                'total_price'    => 180000,
                'delivery_type'  => 'pickup',
                'delivery_address' => null,
                'deadline'       => now()->subDays(2)->toDateString(),
                'notes'          => null,
                'cancelled_reason' => null,
                'whatsapp_notified_at' => now()->subDays(2),
            ],
            // Pesanan 6 - cancelled
            [
                'order_number'   => 'DP-2025-0006',
                'customer_name'  => 'Maya Indah',
                'customer_phone' => '081122334455',
                'customer_email' => null,
                'operator_id'    => null,
                'status'         => 'cancelled',
                'total_price'    => 90000,
                'delivery_type'  => 'pickup',
                'delivery_address' => null,
                'deadline'       => now()->subDay()->toDateString(),
                'notes'          => null,
                'cancelled_reason' => 'Customer tidak jadi memesan karena perubahan desain.',
                'whatsapp_notified_at' => now()->subDays(1),
            ],
            // Pesanan 7 - shipped
            [
                'order_number'   => 'DP-2025-0007',
                'customer_name'  => 'Tono Saputra',
                'customer_phone' => '082211223344',
                'customer_email' => 'tono@toko.id',
                'operator_id'    => 2,
                'status'         => 'shipped',
                'total_price'    => 250000,
                'delivery_type'  => 'delivery',
                'delivery_address' => 'Jl. Diponegoro No. 88, Malang',
                'deadline'       => now()->addDay()->toDateString(),
                'notes'          => 'Tolong kirim via JNT.',
                'cancelled_reason' => null,
                'whatsapp_notified_at' => now()->subHours(3),
            ],
        ];

        foreach ($orders as $order) {
            Order::create($order);
        }
    }
}
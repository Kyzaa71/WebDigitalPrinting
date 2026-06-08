<?php

namespace Database\Seeders;

use App\Models\OrderStatusHistory;
use Illuminate\Database\Seeder;

class OrderStatusHistorySeeder extends Seeder
{
    public function run(): void
    {
        $histories = [
            // Order 1 - Andi (pending)
            ['order_id'=>1,'from_status'=>null,      'to_status'=>'pending',   'changed_by'=>null,'notes'=>'Pesanan baru dibuat.'],
            // Order 2 - Dewi (confirmed)
            ['order_id'=>2,'from_status'=>null,      'to_status'=>'pending',   'changed_by'=>null,'notes'=>'Pesanan baru dibuat.'],
            ['order_id'=>2,'from_status'=>'pending', 'to_status'=>'confirmed', 'changed_by'=>1,   'notes'=>'Pembayaran BNI terverifikasi.'],
            // Order 3 - Hendra (processing)
            ['order_id'=>3,'from_status'=>null,       'to_status'=>'pending',    'changed_by'=>null,'notes'=>'Pesanan baru dibuat.'],
            ['order_id'=>3,'from_status'=>'pending',  'to_status'=>'confirmed',  'changed_by'=>1,  'notes'=>'Pembayaran cash diterima.'],
            ['order_id'=>3,'from_status'=>'confirmed','to_status'=>'processing', 'changed_by'=>3,  'notes'=>'Mulai proses cetak.'],
            // Order 4 - Sari (printed)
            ['order_id'=>4,'from_status'=>null,        'to_status'=>'pending',    'changed_by'=>null,'notes'=>'Pesanan baru dibuat.'],
            ['order_id'=>4,'from_status'=>'pending',   'to_status'=>'confirmed',  'changed_by'=>1,  'notes'=>'Pembayaran BRI terverifikasi.'],
            ['order_id'=>4,'from_status'=>'confirmed', 'to_status'=>'processing', 'changed_by'=>2,  'notes'=>'Mulai cetak undangan.'],
            ['order_id'=>4,'from_status'=>'processing','to_status'=>'printed',    'changed_by'=>2,  'notes'=>'Selesai cetak 50 pcs.'],
            // Order 5 - Rizky (completed)
            ['order_id'=>5,'from_status'=>null,        'to_status'=>'pending',    'changed_by'=>null,'notes'=>'Pesanan baru dibuat.'],
            ['order_id'=>5,'from_status'=>'pending',   'to_status'=>'confirmed',  'changed_by'=>1,  'notes'=>'Pembayaran Mandiri terverifikasi.'],
            ['order_id'=>5,'from_status'=>'confirmed', 'to_status'=>'processing', 'changed_by'=>3,  'notes'=>'Mulai cetak X-Banner.'],
            ['order_id'=>5,'from_status'=>'processing','to_status'=>'printed',    'changed_by'=>3,  'notes'=>'Selesai cetak.'],
            ['order_id'=>5,'from_status'=>'printed',   'to_status'=>'completed',  'changed_by'=>2,  'notes'=>'Diambil oleh customer.'],
            // Order 6 - Maya (cancelled)
            ['order_id'=>6,'from_status'=>null,      'to_status'=>'pending',    'changed_by'=>null,'notes'=>'Pesanan baru dibuat.'],
            ['order_id'=>6,'from_status'=>'pending', 'to_status'=>'cancelled',  'changed_by'=>1,  'notes'=>'Customer tidak jadi memesan.'],
            // Order 7 - Tono (shipped)
            ['order_id'=>7,'from_status'=>null,        'to_status'=>'pending',    'changed_by'=>null,'notes'=>'Pesanan baru dibuat.'],
            ['order_id'=>7,'from_status'=>'pending',   'to_status'=>'confirmed',  'changed_by'=>1,  'notes'=>'Pembayaran BCA terverifikasi.'],
            ['order_id'=>7,'from_status'=>'confirmed', 'to_status'=>'processing', 'changed_by'=>2,  'notes'=>'Mulai cetak brosur dan kartu nama.'],
            ['order_id'=>7,'from_status'=>'processing','to_status'=>'printed',    'changed_by'=>2,  'notes'=>'Selesai cetak, packing.'],
            ['order_id'=>7,'from_status'=>'printed',   'to_status'=>'shipped',    'changed_by'=>2,  'notes'=>'Dikirim via JNT. No resi: JNT123456789.'],
        ];

        foreach ($histories as $history) {
            OrderStatusHistory::create($history);
        }
    }
}
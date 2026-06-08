<?php

namespace Database\Seeders;

use App\Models\WhatsappLog;
use Illuminate\Database\Seeder;

class WhatsappLogSeeder extends Seeder
{
    public function run(): void
    {
        $logs = [
            [
                'order_id'       => 2,
                'sent_by'        => 1,
                'customer_phone' => '082233445566',
                'message'        => 'Update Pesanan DP-2025-0002: Pembayaran Dikonfirmasi. Terima kasih!',
                'trigger'        => 'payment_confirmed',
                'status'         => 'sent',
            ],
            [
                'order_id'       => 3,
                'sent_by'        => 3,
                'customer_phone' => '085678901234',
                'message'        => 'Update Pesanan DP-2025-0003: Sedang Diproses. File desain perlu revisi, mohon kirim ulang 300dpi.',
                'trigger'        => 'status_change',
                'status'         => 'sent',
            ],
            [
                'order_id'       => 4,
                'sent_by'        => 2,
                'customer_phone' => '087890123456',
                'message'        => 'Update Pesanan DP-2025-0004: Selesai Dicetak. Undangan siap dikirim.',
                'trigger'        => 'status_change',
                'status'         => 'sent',
            ],
            [
                'order_id'       => 5,
                'sent_by'        => 2,
                'customer_phone' => '089012345678',
                'message'        => 'Update Pesanan DP-2025-0005: Selesai. Terima kasih sudah memesan!',
                'trigger'        => 'status_change',
                'status'         => 'sent',
            ],
            [
                'order_id'       => 6,
                'sent_by'        => 1,
                'customer_phone' => '081122334455',
                'message'        => 'Update Pesanan DP-2025-0006: Dibatalkan. Alasan: Customer tidak jadi memesan.',
                'trigger'        => 'status_change',
                'status'         => 'sent',
            ],
            [
                'order_id'       => 7,
                'sent_by'        => 2,
                'customer_phone' => '082211223344',
                'message'        => 'Update Pesanan DP-2025-0007: Dalam Pengiriman. No Resi JNT: JNT123456789.',
                'trigger'        => 'status_change',
                'status'         => 'sent',
            ],
        ];

        foreach ($logs as $log) {
            WhatsappLog::create($log);
        }
    }
}
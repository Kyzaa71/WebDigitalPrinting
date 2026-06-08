<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('whatsapp_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                  ->constrained('orders')
                  ->cascadeOnDelete();

            // Admin/operator yang menekan tombol kirim notif
            $table->foreignId('sent_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->string('customer_phone', 20);   // snapshot nomor tujuan
            $table->text('message');                // isi pesan lengkap

            // Pemicu pengiriman notifikasi
            $table->enum('trigger', [
                'status_change',        // otomatis saat status pesanan berubah
                'payment_confirmed',    // saat pembayaran dikonfirmasi
                'manual',               // dikirim manual oleh admin/operator
            ])->default('manual');

            // Status pengiriman (untuk integrasi API WA ke depannya)
            $table->enum('status', ['sent', 'failed'])->default('sent');

            $table->timestamps();

            $table->index('order_id');
            $table->index('customer_phone');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('whatsapp_logs');
    }
};
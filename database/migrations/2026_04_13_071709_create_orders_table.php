<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Nomor pesanan unik (e.g. DP-2025-0001)
            $table->string('order_number', 20)->unique();

            // Identitas Customer (tanpa akun / login)
            $table->string('customer_name');
            $table->string('customer_phone', 20);
            $table->string('customer_email')->nullable();

            // Operator internal yang mengerjakan
            $table->foreignId('operator_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Status Pesanan
            $table->enum('status', [
                'pending',
                'confirmed',
                'processing',
                'printed',
                'shipped',
                'completed',
                'cancelled',
            ])->default('pending');

            $table->decimal('total_price', 14, 2)->default(0);

            // Pengiriman
            $table->enum('delivery_type', ['pickup', 'delivery'])->default('pickup');
            $table->text('delivery_address')->nullable();

            $table->date('deadline')->nullable();
            $table->text('notes')->nullable();
            $table->text('cancelled_reason')->nullable();

            // Notifikasi WhatsApp
            $table->timestamp('whatsapp_notified_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('customer_phone');
            $table->index('delivery_type');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
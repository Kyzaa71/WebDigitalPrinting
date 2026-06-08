<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                  ->unique()                            // 1 order = 1 payment record
                  ->constrained('orders')
                  ->cascadeOnDelete();

            // Metode pembayaran
            $table->enum('payment_method', [
                'bank_transfer',
                'cash',
                'midtrans',
            ])->default('bank_transfer');

            // Info rekening tujuan (untuk bank transfer)
            $table->string('bank_name', 50)->nullable();
            $table->string('account_number', 30)->nullable();
            $table->string('account_name')->nullable();

            // Jumlah
            $table->decimal('amount', 14, 2);           // total yang harus dibayar
            $table->decimal('amount_paid', 14, 2)->nullable(); // yang dibayarkan

            // Bukti pembayaran (upload gambar)
            $table->string('proof_path')->nullable();

            // Status
            $table->enum('status', [
                'unpaid',
                'pending',
                'verified',
                'failed',
                'refunded',
            ])->default('unpaid');

            // Verifikasi oleh admin
            $table->foreignId('verified_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('notes')->nullable();

            // Midtrans (opsional, untuk integrasi payment gateway)
            $table->string('midtrans_token')->nullable();
            $table->string('midtrans_order_id')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('payment_method');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
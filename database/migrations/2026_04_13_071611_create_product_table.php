<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');

            // Kategori produk cetak
            $table->enum('category', [
                'banner',
                'spanduk',
                'brosur',
                'kartu_nama',
                'sticker',
                'undangan',
                'kalender',
                'polo_shirt',
                'x_banner',
                'roll_up',
                'nota',
                'lainnya',
            ])->default('lainnya');

            $table->text('description')->nullable();
            $table->decimal('price', 12, 2);            // harga satuan (Rupiah)
            $table->unsignedInteger('min_order')->default(1); // minimal qty pesan

            // Satuan produk
            $table->enum('unit', ['lembar', 'pcs', 'meter', 'roll', 'set'])
                  ->default('pcs');

            $table->string('image')->nullable();        // path gambar produk
            $table->text('notes')->nullable();          // catatan khusus untuk customer
            $table->boolean('is_available')->default(true);

            $table->timestamps();
            $table->softDeletes();

            // Index untuk filter & pencarian
            $table->index('category');
            $table->index('is_available');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
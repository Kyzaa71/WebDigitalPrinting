<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                  ->constrained('orders')
                  ->cascadeOnDelete();

            // Nullable agar produk yang dihapus tidak merusak data historis
            $table->foreignId('product_id')
                  ->nullable()
                  ->constrained('products')
                  ->nullOnDelete();

            // Snapshot data produk saat pesanan dibuat
            $table->string('product_name');             // nama produk saat dipesan
            $table->decimal('unit_price', 12, 2);       // harga satuan saat dipesan
            $table->unsignedInteger('quantity');
            $table->decimal('subtotal', 14, 2);

            // Dimensi custom (untuk produk seperti banner/spanduk)
            $table->decimal('width', 8, 2)->nullable();   // lebar (cm)
            $table->decimal('height', 8, 2)->nullable();  // tinggi (cm)

            // Pilihan finishing
            $table->enum('finishing', [
                'tanpa_laminasi',
                'laminasi_glossy',
                'laminasi_doff',
                'uv_glossy',
                'lainnya',
            ])->default('tanpa_laminasi');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
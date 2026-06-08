<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('design_files', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                  ->constrained('orders')
                  ->cascadeOnDelete();

            // File bisa dikaitkan ke item tertentu (opsional)
            $table->foreignId('order_item_id')
                  ->nullable()
                  ->constrained('order_items')
                  ->nullOnDelete();

            $table->string('original_name');            // nama asli dari customer
            $table->string('file_path');                // storage/app/public/designs/...
            $table->string('file_type', 100);           // MIME type
            $table->unsignedBigInteger('file_size');    // ukuran dalam bytes

            // Status review file oleh operator/admin
            $table->enum('status', [
                'uploaded',     // baru di-upload
                'approved',     // disetujui, siap cetak
                'revision',     // perlu revisi dari customer
                'rejected',     // file tidak bisa diproses
            ])->default('uploaded');

            // Reviewer (operator/admin yang mereview)
            $table->foreignId('reviewer_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->text('reviewer_notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();

            $table->index('order_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('design_files');
    }
};
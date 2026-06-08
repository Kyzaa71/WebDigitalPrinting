<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Urutan seeder mengikuti urutan foreign key:
     * 1. users
     * 2. products
     * 3. orders
     * 4. order_items
     * 5. design_files
     * 6. payments
     * 7. order_status_histories
     * 8. whatsapp_logs
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ProductSeeder::class,
            OrderSeeder::class,
            OrderItemSeeder::class,
            DesignFileSeeder::class,
            PaymentSeeder::class,
            OrderStatusHistorySeeder::class,
            WhatsappLogSeeder::class,
        ]);
    }
}
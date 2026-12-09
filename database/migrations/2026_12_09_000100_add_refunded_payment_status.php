<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// customer_order.payment_status gets "refunded" and "partially_refunded", so an order whose money
// went back no longer says "paid". Orders refunded before this (through customer_refunds) are
// marked too; refunds of declined or cancelled orders were not recorded, so they stay "paid".
return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE customer_order MODIFY payment_status
            ENUM('pending', 'paid', 'failed', 'refunded', 'partially_refunded') NOT NULL DEFAULT 'pending'");

        DB::statement("UPDATE customer_order o JOIN customer_refunds r ON r.order_id = o.id AND r.status = 'refunded'
            SET o.payment_status = IF(r.refund_type = 'full', 'refunded', 'partially_refunded')
            WHERE o.payment_status = 'paid'");
    }

    public function down(): void
    {
        DB::statement("UPDATE customer_order SET payment_status = 'paid' WHERE payment_status IN ('refunded', 'partially_refunded')");

        DB::statement("ALTER TABLE customer_order MODIFY payment_status
            ENUM('pending', 'paid', 'failed') NOT NULL DEFAULT 'pending'");
    }
};

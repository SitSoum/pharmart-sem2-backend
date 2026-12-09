<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// stock_movements is the stock history of each package: one row per change, with its reason.
// owner_package.stock_quantity stays the current count; every change to it writes a row here.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('owner_id');

            $table->foreignId('owner_package_id');

            // signed: +100 received, -2 sold
            $table->integer('change');

            // the package's stock right after this change
            $table->bigInteger('stock_after');

            // opening, received, returned, damaged, expired, correction, order, order_cancelled
            $table->string('reason', 30);

            $table->string('note')->nullable();

            // the order that caused it (order, order_cancelled)
            $table->foreignId('order_id')->nullable();

            // registers.id of who made it
            $table->foreignId('created_by')->nullable();

            $table->timestamps();

            $table->index(['owner_package_id', 'id']);
            $table->index(['owner_id', 'id']);
        });

        // Packages that already hold stock start their history with one "opening" row.
        DB::statement("INSERT INTO stock_movements (owner_id, owner_package_id, `change`, stock_after, reason, created_at, updated_at)
            SELECT p.owner_id, pk.id, pk.stock_quantity, pk.stock_quantity, 'opening', NOW(), NOW()
            FROM owner_package pk JOIN owner_product p ON p.id = pk.owner_product_id
            WHERE pk.stock_quantity <> 0");
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};

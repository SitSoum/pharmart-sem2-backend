<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// The delivery map pin: checkout copies it from the chosen saved address, and each order keeps it,
// so the customer and the pharmacy can see the route between the pharmacy and the drop-off point.
// Same precision as customer_delivery_address.latitude / longitude.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customer_checkout_sessions', function (Blueprint $table) {
            $table->decimal('delivery_latitude', 10, 8)->nullable()->after('delivery_address');
            $table->decimal('delivery_longitude', 11, 8)->nullable()->after('delivery_latitude');
        });

        Schema::table('customer_order', function (Blueprint $table) {
            $table->decimal('delivery_latitude', 10, 8)->nullable()->after('delivery_address');
            $table->decimal('delivery_longitude', 11, 8)->nullable()->after('delivery_latitude');
        });
    }

    public function down(): void
    {
        Schema::table('customer_checkout_sessions', function (Blueprint $table) {
            $table->dropColumn(['delivery_latitude', 'delivery_longitude']);
        });

        Schema::table('customer_order', function (Blueprint $table) {
            $table->dropColumn(['delivery_latitude', 'delivery_longitude']);
        });
    }
};

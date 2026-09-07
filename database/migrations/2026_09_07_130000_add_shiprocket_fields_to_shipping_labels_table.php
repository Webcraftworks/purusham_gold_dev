<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipping_labels', function (Blueprint $table) {
            $table->string('shiprocket_order_id')->nullable()->after('order_id');
            $table->string('shipment_id')->nullable()->after('shiprocket_order_id');
            $table->string('awb_code')->nullable()->after('tracking_number');
            $table->unsignedBigInteger('courier_id')->nullable()->after('courier_name');
            $table->string('label_url')->nullable()->after('status');
            $table->string('tracking_url')->nullable()->after('label_url');
            $table->string('pickup_status')->nullable()->after('tracking_url');
            $table->string('rto_status')->nullable()->after('pickup_status');
            $table->timestamp('last_synced_at')->nullable()->after('generated_at');
        });
    }

    public function down(): void
    {
        Schema::table('shipping_labels', function (Blueprint $table) {
            $table->dropColumn([
                'shiprocket_order_id',
                'shipment_id',
                'awb_code',
                'courier_id',
                'label_url',
                'tracking_url',
                'pickup_status',
                'rto_status',
                'last_synced_at',
            ]);
        });
    }
};

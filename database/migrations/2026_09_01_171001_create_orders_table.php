<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {

    $table->id();

    $table->foreignId('user_id')
        ->nullable()
        ->constrained()
        ->nullOnDelete();

    $table->string('order_number')
        ->unique();

    /*
    |--------------------------------------------------------------------------
    | Customer Snapshot
    |--------------------------------------------------------------------------
    */

    $table->string('customer_name');

    $table->string('customer_email')
        ->nullable();

    $table->string('customer_mobile', 20);

    /*
    |--------------------------------------------------------------------------
    | Shipping Snapshot
    |--------------------------------------------------------------------------
    */

    $table->text('shipping_address');

    $table->string('shipping_landmark')
        ->nullable();

    $table->string('shipping_city');

    $table->string('shipping_state');

    $table->string('shipping_pincode', 10);

    $table->string('shipping_country')
        ->default('India');

    /*
    |--------------------------------------------------------------------------
    | Amounts
    |--------------------------------------------------------------------------
    */

    $table->decimal('subtotal', 10, 2);

    $table->decimal('shipping_amount', 10, 2)
        ->default(0);

    $table->decimal('discount_amount', 10, 2)
        ->default(0);

    $table->decimal('total_amount', 10, 2);

    $table->decimal('advance_amount', 10, 2)
        ->default(0);

    $table->decimal('cod_amount', 10, 2)
        ->default(0);

    /*
    |--------------------------------------------------------------------------
    | Payment
    |--------------------------------------------------------------------------
    */

    $table->string('payment_method');

    $table->string('payment_status')
        ->default('pending');

    /*
    |--------------------------------------------------------------------------
    | Order
    |--------------------------------------------------------------------------
    */

    $table->string('status')
        ->default('pending');

    $table->text('admin_note')
        ->nullable();

    $table->timestamp('dispatched_at')
        ->nullable();

    $table->timestamp('delivered_at')
        ->nullable();

    $table->timestamps();

    $table->index('status');

    $table->index('payment_status');

});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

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
        Schema::create('shipping_labels', function (Blueprint $table) {

    $table->id();

    $table->foreignId('order_id')
        ->unique()
        ->constrained()
        ->cascadeOnDelete();

    $table->string('label_number')
        ->unique();

    $table->string('courier_name')
        ->nullable();

    $table->string('tracking_number')
        ->nullable();

    $table->string('status')
        ->default('generated');

    $table->timestamp('generated_at')
        ->nullable();

    $table->timestamps();

});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipping_labels');
    }
};

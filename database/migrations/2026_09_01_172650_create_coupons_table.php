<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {

            $table->id();

            $table->string('code')
                ->unique();

            $table->enum('discount_type', [
                'percentage',
                'fixed',
            ]);

            $table->decimal('discount_value', 10, 2);

            $table->decimal('minimum_order_amount', 10, 2)
                ->default(0);

            $table->decimal('maximum_discount', 10, 2)
                ->nullable();

            $table->unsignedInteger('usage_limit')
                ->nullable();

            $table->unsignedInteger('used_count')
                ->default(0);

            $table->unsignedInteger('per_user_limit')
                ->nullable();

            $table->boolean('first_order_only')
                ->default(false);

            $table->timestamp('start_date')
                ->nullable();

            $table->timestamp('expiry_date')
                ->nullable();

            $table->boolean('is_active')
                ->default(true);

            $table->timestamps();

            $table->index('is_active');
            $table->index('expiry_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
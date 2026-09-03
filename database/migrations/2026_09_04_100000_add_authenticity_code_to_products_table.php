<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('authenticity_code', 32)->nullable()->unique()->after('status');
        });

        DB::table('products')
            ->whereNull('authenticity_code')
            ->orderBy('id')
            ->eachById(function ($product): void {
                do {
                    $code = strtoupper(bin2hex(random_bytes(4)));
                } while (DB::table('products')->where('authenticity_code', $code)->exists());

                DB::table('products')
                    ->where('id', $product->id)
                    ->update(['authenticity_code' => $code]);
            });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['authenticity_code']);
            $table->dropColumn('authenticity_code');
        });
    }
};

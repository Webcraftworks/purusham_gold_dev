<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('products')->orderBy('id')->each(function ($product): void {
            $sku = $product->sku;

            if (! $sku) {
                $sku = DB::table('product_variants')
                    ->where('product_id', $product->id)
                    ->value('sku');
            }

            if (! $sku) {
                do {
                    $sku = 'PG-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
                } while (DB::table('products')->where('sku', $sku)->exists());
            }

            DB::table('products')
                ->where('id', $product->id)
                ->update(['sku' => $sku]);

            DB::table('product_variants')
                ->where('product_id', $product->id)
                ->update(['sku' => $sku]);

            DB::table('order_items')
                ->where('product_id', $product->id)
                ->update(['sku' => $sku]);
        });
    }

    public function down(): void
    {
        // SKU values are intentionally retained when rolling back this data sync.
    }
};

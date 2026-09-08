<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $reviewCounts = [500, 600, 499, 800];
        $reviewTemplates = [
            'Very good quality and exactly as shown. I am happy with the purchase.',
            'The product arrived safely and the finish looks premium. Recommended.',
            'Good value for money. The quality and packaging were both impressive.',
            'I liked the product and the delivery was quick. Would order again.',
            'Beautiful product with excellent finishing. Satisfied with my purchase.',
        ];

        $products = Product::query()
            ->orderBy('id')
            ->get(['id']);

        DB::table('reviews')
            ->where('source', 'admin')
            ->where('email', 'like', 'seeded-review-%@purushamgold.test')
            ->delete();

        $rows = [];
        $totalReviews = 0;

        foreach ($products as $productIndex => $product) {
            $reviewCount = $reviewCounts[$productIndex % count($reviewCounts)];

            for ($reviewIndex = 1; $reviewIndex <= $reviewCount; $reviewIndex++) {
                $rating = $reviewIndex % 10 === 0 ? 4 : 5;
                $reviewNumber = $reviewIndex + 1;

                $rows[] = [
                    'product_id' => $product->id,
                    'user_id' => null,
                    'name' => sprintf('Verified Customer %04d', $reviewNumber),
                    'email' => sprintf(
                        'seeded-review-%d-%d@purushamgold.test',
                        $product->id,
                        $reviewIndex
                    ),
                    'image' => null,
                    'media_type' => null,
                    'rating' => $rating,
                    'review' => $reviewTemplates[$reviewIndex % count($reviewTemplates)],
                    'source' => 'admin',
                    'is_approved' => true,
                    'created_at' => now()->subDays($reviewIndex % 180),
                    'updated_at' => now()->subDays($reviewIndex % 180),
                ];

                $totalReviews++;

                if (count($rows) >= 500) {
                    DB::table('reviews')->insert($rows);
                    $rows = [];
                }
            }
        }

        if ($rows !== []) {
            DB::table('reviews')->insert($rows);
        }

        $this->command?->info("{$totalReviews} approved product reviews seeded.");
    }
}
